<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServiceOrder extends Model
{
    use SoftDeletes;

    private ?string $paymentResetReason = null;

    protected $fillable = [
        'receipt_code',
        'customer_id',
        'device_id',
        'service_advisor_id',
        'technician_id',
        'service_type',
        'service_location',
        'complaint',
        'accessories_snapshot',
        'initial_condition_snapshot',
        'status',
        'approval_status',
        'estimated_cost',
        'service_fee',
        'sparepart_cost',
        'total_cost',
        'payment_status',
        'payment_method',
        'amount_paid',
        'paid_at',
        'diagnosis_notes',
        'work_notes',
        'customer_confirmation_notes',
        'internal_notes',
        'received_at',
        'approved_at',
        'completed_at',
        'picked_up_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_cost' => 'decimal:2',
            'service_fee' => 'decimal:2',
            'sparepart_cost' => 'decimal:2',
            'total_cost' => 'decimal:2',
            'amount_paid' => 'decimal:2',
            'paid_at' => 'datetime',
            'received_at' => 'datetime',
            'approved_at' => 'datetime',
            'completed_at' => 'datetime',
            'picked_up_at' => 'datetime',
        ];
    }

    /**
     * Daftar status internal layanan Masagi.
     */
    public const STATUS_PEMERIKSAAN = 'pemeriksaan';
    public const STATUS_MENUNGGU_PERSETUJUAN = 'menunggu_persetujuan';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_PERBAIKAN_SERVIS = 'perbaikan_servis';
    public const STATUS_SIAP_DIAMBIL = 'siap_diambil';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_BATAL = 'batal';
    public const STATUS_TIDAK_DAPAT_DIPERBAIKI = 'tidak_dapat_diperbaiki';

    /**
     * Daftar status persetujuan customer.
     */
    public const APPROVAL_BELUM_PERLU = 'belum_perlu';
    public const APPROVAL_MENUNGGU = 'menunggu';
    public const APPROVAL_DISETUJUI = 'disetujui';
    public const APPROVAL_DITOLAK = 'ditolak';

    /**
     * Daftar status pembayaran layanan.
     */
    public const PAYMENT_BELUM_BAYAR = 'belum_bayar';
    public const PAYMENT_LUNAS = 'lunas';

    protected static function booted(): void
    {
        static::creating(function (ServiceOrder $serviceOrder): void {
            $serviceOrder->synchronizeApprovalStatus();
        });

        static::updating(function (ServiceOrder $serviceOrder): void {
            $serviceOrder->synchronizeApprovalStatus();

            if ($serviceOrder->getOriginal('payment_status') !== self::PAYMENT_LUNAS) {
                return;
            }

            if (! $serviceOrder->isDirty('total_cost')) {
                return;
            }

            $oldTotalCost = (float) $serviceOrder->getOriginal('total_cost');
            $newTotalCost = (float) $serviceOrder->total_cost;
            $amountPaid = (float) $serviceOrder->getOriginal('amount_paid');

            if ((int) round($amountPaid * 100) === (int) round($newTotalCost * 100)) {
                return;
            }

            $serviceOrder->payment_status = self::PAYMENT_BELUM_BAYAR;
            $serviceOrder->payment_method = null;
            $serviceOrder->amount_paid = 0;
            $serviceOrder->paid_at = null;

            $serviceOrder->paymentResetReason =
                'Total biaya berubah dari Rp'.number_format($oldTotalCost, 0, ',', '.')
                .' menjadi Rp'.number_format($newTotalCost, 0, ',', '.')
                .', sedangkan pembayaran Lunas sebelumnya sebesar Rp'
                .number_format($amountPaid, 0, ',', '.')
                .'. Status pembayaran dikembalikan ke Belum Bayar.';
        });

        static::updated(function (ServiceOrder $serviceOrder): void {
            if ($serviceOrder->paymentResetReason === null) {
                return;
            }

            $serviceOrder->logs()->create([
                'user_id' => auth()->id(),
                'actor_type' => 'internal',
                'old_status' => $serviceOrder->status,
                'new_status' => $serviceOrder->status,
                'title' => 'Pembayaran dikembalikan ke Belum Bayar',
                'description' => $serviceOrder->paymentResetReason,
                'is_customer_visible' => false,
            ]);

            $serviceOrder->paymentResetReason = null;
        });
    }

    /**
     * Menyelaraskan status persetujuan customer dengan status layanan.
     *
     * Status persetujuan tidak dipilih bebas oleh petugas. Nilai yang
     * bertentangan dengan alur layanan diperbaiki otomatis di model agar
     * aturan ini berlaku dari halaman internal, teknisi, maupun tracking.
     * Keputusan customer yang sudah tercatat, misalnya Ditolak lalu layanan
     * Batal atau Siap Diambil, tetap dipertahankan sebagai riwayat.
     */
    public function synchronizeApprovalStatus(): void
    {
        switch ($this->status) {
            case self::STATUS_PEMERIKSAAN:
                $this->approval_status = self::APPROVAL_BELUM_PERLU;
                $this->approved_at = null;
                break;

            case self::STATUS_MENUNGGU_PERSETUJUAN:
                $this->approval_status = self::APPROVAL_MENUNGGU;
                $this->approved_at = null;
                break;

            case self::STATUS_DISETUJUI:
            case self::STATUS_PERBAIKAN_SERVIS:
                $this->approval_status = self::APPROVAL_DISETUJUI;
                $this->approved_at = $this->approved_at ?? now();
                break;

            case self::STATUS_SIAP_DIAMBIL:
            case self::STATUS_SELESAI:
            case self::STATUS_BATAL:
                if (! in_array($this->approval_status, [
                    self::APPROVAL_BELUM_PERLU,
                    self::APPROVAL_DISETUJUI,
                    self::APPROVAL_DITOLAK,
                ], true)) {
                    $this->approval_status = self::APPROVAL_BELUM_PERLU;
                }
                break;

            case self::STATUS_TIDAK_DAPAT_DIPERBAIKI:
                if (! in_array($this->approval_status, [
                    self::APPROVAL_BELUM_PERLU,
                    self::APPROVAL_DISETUJUI,
                ], true)) {
                    $this->approval_status = self::APPROVAL_BELUM_PERLU;
                }
                break;
        }
    }

    /**
     * Service order dimiliki oleh satu customer.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Service order berhubungan dengan satu perangkat.
     */
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }

    /**
     * Service advisor yang menerima layanan.
     */
    public function serviceAdvisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'service_advisor_id');
    }

    /**
     * Teknisi yang ditugaskan.
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    /**
     * Riwayat status layanan.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(ServiceLog::class);
    }

    /**
     * Nominal yang diminta untuk disetujui customer.
     *
     * Total biaya dipakai bila sudah terisi. Bila total masih 0,
     * gunakan estimasi biaya agar nominal persetujuan tidak tampil Rp0.
     */
    public function approvalAmount(): float
    {
        $totalCost = (float) ($this->total_cost ?? 0);

        if ($totalCost > 0) {
            return $totalCost;
        }

        return (float) ($this->estimated_cost ?? 0);
    }

    /**
     * Membuat tautan WhatsApp dengan template pesan sesuai status layanan.
     */
    public function whatsappUrl(): ?string
    {
        $phone = preg_replace('/\D+/', '', (string) ($this->customer?->phone ?? ''));

        if ($phone === '') {
            return null;
        }

        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        $nama = $this->customer?->name ?? 'Bapak/Ibu';
        $perangkat = $this->device?->displayName() ?: 'perangkat';
        $trackingUrl = route('tracking.index');

        $pesan = match ($this->status) {
            self::STATUS_MENUNGGU_PERSETUJUAN => "Halo {$nama}, kami dari Masagi Computer. Perangkat {$perangkat} dengan kode resi {$this->receipt_code} sudah selesai diperiksa. Estimasi biaya perbaikan sebesar Rp".number_format($this->approvalAmount(), 0, ',', '.').". Mohon konfirmasi persetujuan melalui tautan berikut: {$trackingUrl}",
            self::STATUS_SIAP_DIAMBIL => "Halo {$nama}, kami dari Masagi Computer. Perangkat {$perangkat} dengan kode resi {$this->receipt_code} sudah selesai diperbaiki dan siap diambil. Total biaya sebesar Rp".number_format((float) $this->total_cost, 0, ',', '.').". Terima kasih.",
            default => "Halo {$nama}, kami dari Masagi Computer. Berikut perkembangan perbaikan perangkat {$perangkat} dengan kode resi {$this->receipt_code}. Status saat ini dapat dicek melalui tautan berikut: {$trackingUrl}",
        };

        return 'https://wa.me/'.$phone.'?text='.urlencode($pesan);
    }

    /**
     * Aturan perpindahan status layanan yang diperbolehkan.
     */
    public function allowedTransitions(): array
    {
        return match ($this->status) {
            self::STATUS_PEMERIKSAAN => [
                self::STATUS_MENUNGGU_PERSETUJUAN,
                self::STATUS_BATAL,
                self::STATUS_TIDAK_DAPAT_DIPERBAIKI,
            ],
            self::STATUS_MENUNGGU_PERSETUJUAN => [
                self::STATUS_DISETUJUI,
                self::STATUS_PEMERIKSAAN,
                self::STATUS_BATAL,
            ],
            self::STATUS_DISETUJUI => [
                self::STATUS_PERBAIKAN_SERVIS,
                self::STATUS_BATAL,
            ],
            self::STATUS_PERBAIKAN_SERVIS => [
                self::STATUS_MENUNGGU_PERSETUJUAN,
                self::STATUS_SIAP_DIAMBIL,
                self::STATUS_TIDAK_DAPAT_DIPERBAIKI,
                self::STATUS_BATAL,
            ],
            self::STATUS_SIAP_DIAMBIL => [
                self::STATUS_SELESAI,
            ],
            self::STATUS_BATAL,
            self::STATUS_TIDAK_DAPAT_DIPERBAIKI => [
                self::STATUS_SIAP_DIAMBIL,
            ],
            default => [],
        };
    }

    /**
     * Mengecek apakah status boleh berpindah ke status tujuan.
     */
    public function canTransitionTo(string $newStatus): bool
    {
        return $newStatus === $this->status
            || in_array($newStatus, $this->allowedTransitions(), true);
    }

    /**
     * Mengecek apakah layanan sedang menunggu persetujuan customer.
     */
    public function isWaitingApproval(): bool
    {
        return $this->status === self::STATUS_MENUNGGU_PERSETUJUAN;
    }

    /**
     * Mengecek apakah layanan sudah selesai.
     */
    public function isClosed(): bool
    {
        return in_array($this->status, [
            self::STATUS_SELESAI,
            self::STATUS_BATAL,
            self::STATUS_TIDAK_DAPAT_DIPERBAIKI,
        ], true);
    }

    /**
     * Label status pembayaran untuk ditampilkan.
     */
    public function paymentStatusLabel(): string
    {
        return $this->payment_status === self::PAYMENT_LUNAS ? 'Lunas' : 'Belum Bayar';
    }

    /**
     * Label metode pembayaran untuk ditampilkan.
     */
    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'tunai' => 'Tunai',
            'transfer' => 'Transfer',
            default => '-',
        };
    }
}