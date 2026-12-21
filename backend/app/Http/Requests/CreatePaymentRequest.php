<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('payment_method')) {
            $this->merge([
                'payment_method' => strtolower(trim((string) $this->input('payment_method'))),
            ]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_id'       => ['required', 'integer', 'exists:orders,id'],
            'payment_method' => ['sometimes', Rule::in(Order::PAYMENT_METHODS)],
            'return_url'     => ['nullable', 'url', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'order_id.required' => 'Mã đơn hàng (order_id) là bắt buộc.',
            'order_id.integer'  => 'Mã đơn hàng phải là số nguyên.',
            'order_id.exists'   => 'Đơn hàng không tồn tại.',
            'payment_method.in' => 'Hệ thống chỉ hỗ trợ thanh toán qua MoMo (momo).',
            'return_url.url'    => 'return_url phải là URL hợp lệ.',
        ];
    }
}
