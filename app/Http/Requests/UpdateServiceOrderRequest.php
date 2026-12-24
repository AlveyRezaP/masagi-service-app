<?php

namespace App\Http\Requests;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceOrderRequest extends FormRequest
{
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

    public function rules(): array
    {
        $technicianRoleId = Role::where('name', 'teknisi')->value('id');

        return [
            'expected_updated_at' => ['nullable', 'integer'],
            'customer_id' => ['required', 'exists:customers,id'],
            'device_id' => ['required', 'exists:devices,id'],

            'technician_id' => [
                'nullable',
                Rule::exists('users', 'id')->where(function ($query) use ($technicianRoleId) {
                    $query->where('role_id', $technicianRoleId)
                        ->where('is_active', true);
                }),
            ],

            'service_type' => ['required', 'string', Rule::in(['pemeriksaan', 'service', 'perbaikan', 'instalasi'])],
            'service_location' => ['required', 'string', Rule::in(['toko', 'onsite'])],
            'complaint' => ['required', 'string', 'max:2000'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'service_fee' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'sparepart_cost' => ['nullable', 'numeric', 'min:0', 'max:999999999.99'],
            'diagnosis_notes' => ['nullable', 'string', 'max:2000'],
            'work_notes' => ['nullable', 'string', 'max:2000'],
            'customer_confirmation_notes' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.required' => 'Pelanggan wajib dipilih.',
            'customer_id.exists' => 'Pelanggan tidak ditemukan.',

            'device_id.required' => 'Perangkat wajib dipilih.',
            'device_id.exists' => 'Perangkat tidak ditemukan.',

            'technician_id.exists' => 'Teknisi tidak valid atau tidak aktif.',

            'service_type.required' => 'Jenis layanan wajib dipilih.',
            'service_type.in' => 'Jenis layanan tidak valid.',

            'service_location.required' => 'Lokasi layanan wajib dipilih.',
            'service_location.in' => 'Lokasi layanan tidak valid.',

            'complaint.required' => 'Keluhan pelanggan wajib diisi.',
            'complaint.max' => 'Keluhan pelanggan terlalu panjang.',

            'estimated_cost.numeric' => 'Estimasi biaya harus berupa angka.',
            'estimated_cost.min' => 'Estimasi biaya tidak boleh kurang dari 0.',
            'estimated_cost.max' => 'Estimasi biaya maksimal Rp999.999.999,99.',

            'service_fee.numeric' => 'Biaya jasa harus berupa angka.',
            'service_fee.min' => 'Biaya jasa tidak boleh kurang dari 0.',
            'service_fee.max' => 'Biaya jasa maksimal Rp999.999.999,99.',

            'sparepart_cost.numeric' => 'Biaya sparepart harus berupa angka.',
            'sparepart_cost.min' => 'Biaya sparepart tidak boleh kurang dari 0.',
            'sparepart_cost.max' => 'Biaya suku cadang maksimal Rp999.999.999,99.',
        ];
    }
}