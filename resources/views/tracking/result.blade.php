<x-guest-layout wide="true">
    @php
        $customer = $serviceOrder->customer;
        $device = $serviceOrder->device;
        $statusLabel = $statusOptions[$serviceOrder->status] ?? $serviceOrder->status;

        $statusColor = match ($serviceOrder->status) {
            'selesai' => '#16a34a',
            'siap_diambil' => '#2563eb',
            'batal', 'tidak_dapat_diperbaiki' => '#dc2626',
            'menunggu_persetujuan' => '#d97706',
            'disetujui' => '#16a34a',
            default => '#4f46e5',
        };

        $approvalAmount = $serviceOrder->total_cost ?? $serviceOrder->estimated_cost ?? 0;
    @endphp

    <div class="space-y-6">
        <div class="rounded-2xl p-6 text-white"
             style="background: linear-gradient(135deg, #111827, #2563eb);">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <img src="{{ asset(config('masagi.logo_icon')) }}"
                         alt="{{ config('masagi.name') }}"
                         class="h-16 w-16 rounded-full bg-white object-contain p-1">

                    <div>
                        <p class="text-sm opacity-80">Hasil Tracking</p>
                        <h1 class="text-2xl md:text-3xl font-bold">
                            Status Layanan Perbaikan
                        </h1>
                        <p class="mt-2 text-sm text-blue-50">
                            Informasi progress layanan berdasarkan kode resi customer.
                        </p>
                    </div>
                </div>

                <div class="rounded-xl bg-white/10 border border-white/20 p-4 min-w-[220px]">
                    <p class="text-xs text-blue-50">Kode Resi</p>
                    <p class="text-lg font-bold">
                        {{ $serviceOrder->receipt_code }}
                    </p>

                    <div class="mt-3 inline-flex rounded-full px-4 py-2 text-sm font-bold"
                         style="background-color: {{ $statusColor }}; color: white;">
                        {{ $statusLabel }}
                    </div>
                </div>
            </div>
        </div>

        @if (! empty($successMessage))
            <div class="rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                {{ $successMessage }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Kolom utama --}}
            <div class="lg:col-span-2 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="rounded-xl border border-gray-200 p-4 bg-white">
                        <h2 class="font-bold text-gray-900 mb-3">
                            Data Customer
                        </h2>

                        <div class="text-sm text-gray-700 space-y-1">
                            <p><strong>Nama:</strong> {{ $customer->name ?? '-' }}</p>
                            <p><strong>No. HP:</strong> {{ $customer->phone ?? '-' }}</p>
                            <p><strong>Jenis Customer:</strong> {{ $customer?->customer_type === 'instansi' ? 'Instansi' : 'Customer Biasa' }}</p>

                            @if ($customer?->customer_type === 'instansi')
                                <p><strong>Instansi:</strong> {{ $customer->institution_name ?? '-' }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-200 p-4 bg-white">
                        <h2 class="font-bold text-gray-900 mb-3">
                            Data Perangkat
                        </h2>

                        <div class="text-sm text-gray-700 space-y-1">
                            <p><strong>Jenis:</strong> {{ ucfirst($device->device_type ?? '-') }}</p>
                            <p><strong>Brand:</strong> {{ $device->brand ?? '-' }}</p>
                            <p><strong>Model:</strong> {{ $device->model ?? '-' }}</p>
                            <p><strong>Teknisi:</strong> {{ $serviceOrder->technician?->name ?? 'Belum ditugaskan' }}</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 p-4 bg-white">
                    <h2 class="font-bold text-gray-900 mb-3">
                        Keluhan Customer
                    </h2>

                    <p class="text-sm text-gray-700">
                        {{ $serviceOrder->complaint ?: '-' }}
                    </p>
                </div>

                <div class="rounded-xl border border-gray-200 p-4 bg-white">
                    <h2 class="font-bold text-gray-900 mb-3">
                        Riwayat Progress
                    </h2>

                    @forelse ($serviceOrder->logs as $log)
                        <div class="border-l-4 border-indigo-600 pl-3 pb-4 last:pb-0">
                            <p class="text-sm font-bold text-gray-900">
                                {{ $log->title }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $log->created_at->format('d/m/Y H:i') }}
                            </p>
                            @if ($log->description)
                                <p class="mt-1 text-sm text-gray-700">
                                    {{ $log->description }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">
                            Belum ada riwayat progress yang dapat ditampilkan kepada customer.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- Kolom kanan --}}
            <div class="space-y-4">
                <div class="rounded-xl border border-gray-200 p-4 bg-white">
                    <h2 class="font-bold text-gray-900 mb-3">
                        Informasi Biaya
                    </h2>

                    <div class="text-sm text-gray-700 space-y-2">
                        <div class="rounded-md bg-gray-50 border border-gray-200 p-3">
                            <p class="text-xs text-gray-500">Estimasi Biaya</p>
                            <p class="font-bold text-gray-900">
                                Rp {{ number_format($serviceOrder->estimated_cost ?? 0, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="rounded-md bg-gray-50 border border-gray-200 p-3">
                            <p class="text-xs text-gray-500">Total Sementara</p>
                            <p class="font-bold text-gray-900">
                                Rp {{ number_format($serviceOrder->total_cost ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    <p class="mt-3 text-xs text-gray-500">
                        Biaya akhir dapat berubah sesuai hasil pemeriksaan dan persetujuan customer.
                    </p>
                </div>

                @if ($serviceOrder->status === 'menunggu_persetujuan')
                    <div class="rounded-xl border border-orange-200 bg-orange-50 p-4">
                        <h2 class="font-bold text-gray-900">
                            Persetujuan Customer
                        </h2>

                        <p class="mt-2 text-sm text-gray-700">
                            Layanan membutuhkan persetujuan customer sebelum proses perbaikan dilanjutkan.
                        </p>

                        <div class="mt-3 rounded-md bg-white border border-orange-200 p-3 text-sm text-gray-700">
                            <p class="text-xs text-gray-500">Estimasi biaya perbaikan</p>
                            <p class="font-bold text-gray-900">
                                Rp {{ number_format($approvalAmount, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-2">
                            <form method="POST" action="{{ route('tracking.approve', $serviceOrder) }}">
                                @csrf
                                <input type="hidden" name="receipt_code" value="{{ $serviceOrder->receipt_code }}">
                                <input type="hidden" name="phone" value="{{ $trackingPhone ?? $customer?->phone }}">

                                <button type="submit"
                                        onclick="return confirm('Setujui estimasi biaya dan lanjutkan proses perbaikan?')"
                                        class="w-full px-4 py-2 rounded-md text-sm font-bold"
                                        style="background-color: #16a34a; color: white;">
                                    Setujui Perbaikan
                                </button>
                            </form>

                            <form method="POST" action="{{ route('tracking.reject', $serviceOrder) }}">
                                @csrf
                                <input type="hidden" name="receipt_code" value="{{ $serviceOrder->receipt_code }}">
                                <input type="hidden" name="phone" value="{{ $trackingPhone ?? $customer?->phone }}">

                                <button type="submit"
                                        onclick="return confirm('Yakin tidak melanjutkan proses perbaikan?')"
                                        class="w-full px-4 py-2 rounded-md text-sm font-bold"
                                        style="background-color: #dc2626; color: white;">
                                    Tidak Dilanjutkan
                                </button>
                            </form>
                        </div>

                        <p class="mt-3 text-xs text-gray-500">
                            Tombol ini hanya muncul saat status layanan menunggu persetujuan customer.
                        </p>
                    </div>
                @endif

                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <h2 class="font-bold text-gray-900">
                        Informasi Pengambilan
                    </h2>

                    <p class="mt-2 text-sm text-gray-600">
                        Jika status layanan sudah <strong>Siap Diambil</strong> atau <strong>Selesai</strong>,
                        customer dapat menghubungi Masagi Computer atau datang ke outlet.
                    </p>

                    <div class="mt-4 text-sm text-gray-700 space-y-1">
                        <p><strong>Telp:</strong> {{ config('masagi.phone') }}</p>
                        <p><strong>HP:</strong> {{ config('masagi.mobile') }}</p>
                        <p><strong>Jam:</strong> {{ config('masagi.operational_hours') }}</p>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-200 bg-white p-4">
                    <h2 class="font-bold text-gray-900">
                        Lokasi Outlet
                    </h2>

                    <p class="mt-2 text-sm text-gray-600">
                        {{ config('masagi.address') }}
                    </p>

                    <a href="{{ config('masagi.maps_url') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       style="background-color: #2563eb; color: white;"
                       class="mt-4 inline-block w-full text-center px-4 py-2 rounded-md text-sm font-semibold">
                        Buka Google Maps
                    </a>
                </div>

                <a href="{{ route('tracking.index') }}"
                   style="background-color: #111827; color: white;"
                   class="block w-full text-center px-4 py-3 rounded-md text-sm font-bold">
                    Cek Resi Lain
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>