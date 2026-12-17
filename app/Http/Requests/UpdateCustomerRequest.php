<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    /**
     * Semua user internal yang login boleh memperbarui customer.
     */
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->is_active;
    }

    /**
     * Validasi data customer ketika diedit.
     */
    public function rules(): array
    {
        return [
            'customer_type' => ['required', Rule::in(['biasa', 'instansi'])],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],

            'institution_name' => ['nullable', 'string', 'max:255'],
            'institution_contact_person' => ['nullable', 'string', 'max:255'],
            'institution_phone' => ['nullable', 'string', 'max:30'],

            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi agar lebih mudah dipahami.
     */
    public function messages(): array
    {
        return [
            'customer_type.required' => 'Jenis customer wajib dipilih.',
            'customer_type.in' => 'Jenis customer tidak valid.',
            'name.required' => 'Nama customer wajib diisi.',
            'phone.required' => 'Nomor HP customer wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ];
    }
}