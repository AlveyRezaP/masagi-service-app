<?php

namespace App\Http\Requests;

use App\Models\ServiceOrder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceOrderStatusRequest extends FormRequest
{
    /**
     * User internal yang aktif boleh memperbarui status layanan.
     */
    protected function prepareForValidation(): void
    {
        $values = [];
        foreach (['estimated_cost', 'service_fee', 'sparepart_cost', 'amount_paid'] as $field) {
            if ($this->has($field) && is_string($this->$field)) {
                $values[$field] = str_replace(['.', ' '], '', $this->$field);
            }
        }
        $this->merge($values);
    }
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->is_active;
    }

    /**
     * Validasi saat memperbarui status layanan perbaikan.
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                'string',
                Rule::in([
                    ServiceOrder::STATUS_PEMERIKSAAN,
                    ServiceOrder::STATUS_MENUNGGU_PERSETUJUAN,
                    ServiceOrder::STATUS_DISETUJUI,
                    ServiceOrder::STATUS_PERBAIKAN_SERVIS,
                    ServiceOrder::STATUS_SIAP_DIAMBIL,
                    ServiceOrder::STATUS_SELESAI,
                    ServiceOrder::STATUS_BATAL,
                    ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI,
                ]),
            ],

            'estimated_cost' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'service_fee' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'sparepart_cost' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],

            'diagnosis_notes' => ['nullable', 'string', 'max:2000'],
            'work_notes' => ['nullable', 'string', 'max:2000'],
            'customer_confirmation_notes' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],

            'log_title' => ['required', 'string', 'max:255'],
            'log_description' => ['nullable', 'string', 'max:2000'],
            'is_customer_visible' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Pesan validasi agar lebih mudah dipahami.
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status layanan wajib dipilih.',
            'status.in' => 'Status layanan tidak valid.',


            'estimated_cost.numeric' => 'Estimasi biaya harus berupa angka.',
            'estimated_cost.min' => 'Estimasi biaya tidak boleh kurang dari 0.',
            'estimated_cost.max' => 'Estimasi biaya maksimal Rp999.999.999,99.',

            'service_fee.numeric' => 'Biaya jasa harus berupa angka.',
            'service_fee.min' => 'Biaya jasa tidak boleh kurang dari 0.',
            'service_fee.max' => 'Biaya jasa maksimal Rp999.999.999,99.',

            'sparepart_cost.numeric' => 'Biaya sparepart harus berupa angka.',
            'sparepart_cost.min' => 'Biaya sparepart tidak boleh kurang dari 0.',
            'sparepart_cost.max' => 'Biaya suku cadang maksimal Rp999.999.999,99.',

            'log_title.required' => 'Judul riwayat status wajib diisi.',
            'log_title.max' => 'Judul riwayat status terlalu panjang.',
            'log_description.max' => 'Keterangan riwayat status terlalu panjang.',
        ];
    }
}