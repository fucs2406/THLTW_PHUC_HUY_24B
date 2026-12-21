<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();
        $merged = [];

        if ($this->has('payment_method')) {
            $merged['payment_method'] = strtolower(trim((string) $this->input('payment_method')));
        }

        if ($user) {
            $merged['customer_name'] = $this->input('customer_name') ?: $user->name;
            $merged['customer_phone'] = $this->input('customer_phone') ?: $user->phone;
            $merged['customer_email'] = $this->input('customer_email') ?: $user->email;
            $merged['shipping_address'] = $this->input('shipping_address') ?: $user->address;
        }

        if ($merged !== []) {
            $this->merge($merged);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'customer_name'      => ['required', 'string', 'max:100'],
            'customer_phone'     => ['required', 'string', 'max:20'],
            'customer_email'     => ['nullable', 'email', 'max:150'],
            'shipping_address'   => ['required', 'string', 'max:255'],
            'payment_method'     => ['sometimes', Rule::in(Order::PAYMENT_METHODS)],
            'return_url'         => ['nullable', 'url', 'max:500'],
            'promotion_code'     => ['nullable', 'string', 'max:50'],
            'note'               => ['nullable', 'string'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required'      => 'Tên người nhận là bắt buộc.',
            'customer_phone.required'     => 'Số điện thoại nhận hàng là bắt buộc.',
            'customer_email.email'        => 'Email người nhận không đúng định dạng.',
            'shipping_address.required'   => 'Địa chỉ giao hàng là bắt buộc.',
            'payment_method.in'           => 'Hệ thống chỉ hỗ trợ thanh toán qua MoMo (momo).',
            'return_url.url'              => 'return_url phải là URL hợp lệ.',
            'items.required'              => 'Danh sách sản phẩm đặt hàng là bắt buộc.',
            'items.array'                 => 'Danh sách sản phẩm không hợp lệ.',
            'items.min'                   => 'Đơn hàng phải có ít nhất 1 sản phẩm.',
            'items.*.product_id.required' => 'Mã sản phẩm là bắt buộc.',
            'items.*.product_id.integer'  => 'Mã sản phẩm phải là số nguyên.',
            'items.*.product_id.exists'   => 'Sản phẩm không tồn tại.',
            'items.*.quantity.required'   => 'Số lượng sản phẩm là bắt buộc.',
            'items.*.quantity.integer'    => 'Số lượng sản phẩm phải là số nguyên.',
            'items.*.quantity.min'        => 'Số lượng sản phẩm phải từ :min trở lên.',
        ];
    }
}
