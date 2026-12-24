<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDeviceRequest extends FormRequest
{
    /**
     * User internal yang aktif boleh memperbarui data perangkat.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->is_active;
    }

    /**
     * Validasi data perangkat saat diedit.
     */
    protected function prepareForValidation(): void
    {
        $serial = trim((string) $this->input('serial_number'));
        $this->merge(['serial_number' => $serial === '' ? null : strtoupper($serial)]);
    }
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'exists:customers,id'],

            'device_type' => [
                'required',
                'string',
                Rule::in(['laptop', 'pc', 'printer', 'lainnya']),
            ],

            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255', Rule::unique('devices', 'serial_number')->ignore($this->route('device')?->id)],

            'accessories' => ['nullable', 'string', 'max:1000'],
            'initial_condition' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi agar lebih mudah dipahami.
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'Customer wajib dipilih.',
            'customer_id.exists' => 'Customer tidak ditemukan.',

            'device_type.required' => 'Jenis perangkat wajib dipilih.',
            'device_type.in' => 'Jenis perangkat tidak valid.',

            'brand.max' => 'Brand perangkat terlalu panjang.',
            'model.max' => 'Model perangkat terlalu panjang.',
            'serial_number.max' => 'Serial number terlalu panjang.',
            'serial_number.unique' => 'Perangkat dengan nomor seri tersebut sudah terdaftar.',

            'accessories.max' => 'Kelengkapan perangkat terlalu panjang.',
            'initial_condition.max' => 'Kondisi awal perangkat terlalu panjang.',
            'notes.max' => 'Catatan perangkat terlalu panjang.',
        ];
    }
}