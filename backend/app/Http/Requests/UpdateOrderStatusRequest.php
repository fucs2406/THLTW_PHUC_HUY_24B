<?php

namespace App\Http\Requests;

use App\Models\Order;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $raw = mb_strtolower(trim((string) $this->input('status')));

        $aliases = [
            'chưa xác nhận' => Order::STATUS_PENDING,
            'chua xac nhan' => Order::STATUS_PENDING,
            'đã xác nhận'   => Order::STATUS_CONFIRMED,
            'da xac nhan'   => Order::STATUS_CONFIRMED,
            'đang giao'     => Order::STATUS_SHIPPING,
            'dang giao'     => Order::STATUS_SHIPPING,
            'đã thanh toán' => Order::STATUS_COMPLETED,
            'da thanh toan' => Order::STATUS_COMPLETED,
            'hủy'           => Order::STATUS_CANCELLED,
            'huy'           => Order::STATUS_CANCELLED,
            'đã hủy'        => Order::STATUS_CANCELLED,
            'da huy'        => Order::STATUS_CANCELLED,
        ];

        if (isset($aliases[$raw])) {
            $this->merge(['status' => $aliases[$raw]]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    Order::STATUS_PENDING,
                    Order::STATUS_CONFIRMED,
                    Order::STATUS_SHIPPING,
                    Order::STATUS_COMPLETED,
                    Order::STATUS_CANCELLED,
                ]),
            ],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Trạng thái đơn hàng là bắt buộc.',
            'status.in'       => 'Trạng thái không hợp lệ. Chỉ chấp nhận: pending (chưa xác nhận), confirmed (đã xác nhận), shipping (đang giao), completed (đã thanh toán), cancelled (hủy).',
            'note.max'        => 'Ghi chú không được vượt quá :max ký tự.',
        ];
    }
}
