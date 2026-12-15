<?php

namespace App\Http\Requests;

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
        if (! $user) {
            return;
        }

        $this->merge([
            'customer_name'    => $this->input('customer_name') ?: $user->name,
            'customer_phone'   => $this->input('customer_phone') ?: $user->phone,
            'customer_email'   => $this->input('customer_email') ?: $user->email,
            'shipping_address' => $this->input('shipping_address') ?: $user->address,
        ]);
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
            'payment_method'     => ['sometimes', Rule::in(['cod', 'bank_transfer', 'vnpay', 'momo'])],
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
            'payment_method.in'           => 'Phương thức thanh toán chỉ hỗ trợ cod, bank_transfer, vnpay hoặc momo.',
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
