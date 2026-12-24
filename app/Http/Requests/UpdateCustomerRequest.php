<?php

namespace App\Http\Requests;

use App\Models\Customer;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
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
     * Validasi data pelanggan ketika diedit.
     */
    protected function prepareForValidation(): void
    {
        $normalize = function ($value) {
            $digits = preg_replace('/\D+/', '', (string) $value);
            if (str_starts_with($digits, '62')) {
                $digits = '0'.substr($digits, 2);
            }
            return $digits !== '' ? $digits : trim((string) $value);
        };

        if ($this->input('customer_type') !== 'instansi') {
            $this->merge([
                'institution_name' => null,
                'institution_contact_person' => null,
                'institution_phone' => null,
            ]);
        }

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
            'email' => ['nullable', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($this->route('customer')?->id)],
            'address' => ['nullable', 'string', 'max:1000'],

            'institution_name' => ['nullable', 'required_if:customer_type,instansi', 'string', 'max:255'],
            'institution_contact_person' => ['nullable', 'required_if:customer_type,instansi', 'string', 'max:255'],
            'institution_phone' => ['nullable', 'string', 'regex:/^08[0-9]{8,11}$/'],

            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Pesan validasi agar lebih mudah dipahami.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $duplicate = Customer::query()
                ->whereRaw('LOWER(name) = ?', [strtolower(trim((string) $this->input('name')))])
                ->where('phone', $this->input('phone'))
                ->when($this->route('customer'), fn ($query, $customer) => $query->whereKeyNot($customer->id))
                ->exists();

            if ($duplicate) {
                $validator->errors()->add('phone', 'Pelanggan dengan nama dan nomor HP yang sama sudah terdaftar.');
            }
        });
    }
    public function messages(): array
    {
        return [
            'customer_type.required' => 'Jenis pelanggan wajib dipilih.',
            'customer_type.in' => 'Jenis pelanggan tidak valid.',
            'name.required' => 'Nama pelanggan wajib diisi.',
            'phone.required' => 'Nomor HP pelanggan wajib diisi.',
            'phone.regex' => 'Nomor HP harus diawali 08 dan berisi 10 sampai 13 digit.',
            'institution_phone.regex' => 'Nomor HP instansi harus diawali 08 dan berisi 10 sampai 13 digit.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email pelanggan sudah digunakan.',
            'institution_name.required_if' => 'Nama instansi wajib diisi untuk pelanggan instansi.',
            'institution_contact_person.required_if' => 'Penanggung jawab instansi wajib diisi untuk pelanggan instansi.',
        ];
    }
}