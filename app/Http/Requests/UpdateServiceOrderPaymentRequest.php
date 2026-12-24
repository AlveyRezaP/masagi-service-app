<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceOrderPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'payment_status' => [
                'required',
                Rule::in(['belum_bayar', 'lunas']),
            ],
            'payment_method' => [
                'nullable',
                'required_if:payment_status,lunas',
                Rule::in(['tunai', 'transfer']),
            ],
            'amount_paid' => [
                'nullable',
                'required_if:payment_status,lunas',
                'numeric',
                'min:0',
            ],
            'paid_at' => [
                'nullable',
                'date',
            ],
        ];
    }
}