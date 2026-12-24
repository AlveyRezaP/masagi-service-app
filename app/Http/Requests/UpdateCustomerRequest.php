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
    protected function prepareForValidation(): void
    {
        $normalize = function ($value) {
            $digits = preg_replace('/\D+/', '', (string) $value);
            if (str_starts_with($digits, '62')) {
                $digits = '0'.substr($digits, 2);
            }
            return $digits;
        };

        $this->merge([
            'phone' => $normalize($this->input('phone')),
            'institution_phone' => $this->filled('institution_phone')
                ? $normalize($this->input('institution_phone'))
                : null,
        ]);
    }
    public function rules(): array
    {
        return [
            'customer_type' => ['required', Rule::in(['biasa', 'instansi'])],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^08[0-9]{8,11}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],

            'institution_name' => ['nullable', 'string', 'max:255'],
            'institution_contact_person' => ['nullable', 'string', 'max:255'],
            'institution_phone' => ['nullable', 'string', 'regex:/^08[0-9]{8,11}$/'],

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
            'phone.regex' => 'Nomor HP harus diawali 08 dan berisi 10 sampai 13 digit.',
            'institution_phone.regex' => 'Nomor HP instansi harus diawali 08 dan berisi 10 sampai 13 digit.',
            'email.email' => 'Format email tidak valid.',
        ];
    }
}