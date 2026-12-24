<?php

namespace App\Http\Requests;

use App\Models\ServiceOrder;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateServiceOrderPaymentRequest extends FormRequest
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
        return $this->user() !== null && (bool) $this->user()->is_active;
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
                'gt:0',
                'max:999999999.99',
            ],
            'paid_at' => [
                'nullable',
                'date',
                'before_or_equal:now',
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($this->input('payment_status') !== 'lunas') {
                return;
            }

            $serviceOrder = $this->route('serviceOrder');

            if (! $serviceOrder instanceof ServiceOrder) {
                $validator->errors()->add(
                    'payment_status',
                    'Data layanan tidak ditemukan.'
                );

                return;
            }

            if (in_array($serviceOrder->status, [
                ServiceOrder::STATUS_PEMERIKSAAN,
                ServiceOrder::STATUS_BATAL,
                ServiceOrder::STATUS_TIDAK_DAPAT_DIPERBAIKI,
            ], true)) {
                $validator->errors()->add(
                    'payment_status',
                    'Pembayaran Lunas tidak dapat dicatat pada status layanan ini.'
                );
            }

            $totalCost = (float) $serviceOrder->total_cost;

            if ($totalCost <= 0) {
                $validator->errors()->add(
                    'amount_paid',
                    'Total biaya harus lebih dari Rp0 sebelum pembayaran dicatat Lunas.'
                );

                return;
            }

            $amountPaid = $this->input('amount_paid');

            if (is_numeric($amountPaid)
                && (int) round(((float) $amountPaid) * 100) !== (int) round($totalCost * 100)) {
                $validator->errors()->add(
                    'amount_paid',
                    'Jumlah dibayar harus sama dengan total biaya sebesar Rp'
                        .number_format($totalCost, 0, ',', '.').'.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'payment_method.required_if' => 'Metode pembayaran wajib dipilih bila statusnya Lunas.',
            'amount_paid.required_if' => 'Jumlah dibayar wajib diisi bila statusnya Lunas.',
            'amount_paid.gt' => 'Jumlah dibayar harus lebih dari Rp0.',
            'amount_paid.max' => 'Jumlah dibayar maksimal Rp999.999.999,99.',
            'paid_at.before_or_equal' => 'Waktu pembayaran tidak boleh melebihi waktu sekarang.',
        ];
    }
}