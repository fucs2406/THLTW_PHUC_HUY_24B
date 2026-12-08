<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20'],
            'address'  => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Họ tên là bắt buộc.',
            'name.max'           => 'Họ tên không được vượt quá :max ký tự.',
            'email.required'     => 'Email là bắt buộc.',
            'email.email'        => 'Email không đúng định dạng.',
            'email.max'          => 'Email không được vượt quá :max ký tự.',
            'email.unique'       => 'Email đã được sử dụng.',
            'phone.max'          => 'Số điện thoại không được vượt quá :max ký tự.',
            'address.max'        => 'Địa chỉ không được vượt quá :max ký tự.',
            'password.required'  => 'Mật khẩu là bắt buộc.',
            'password.min'       => 'Mật khẩu phải có ít nhất :min ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu (password_confirmation) không khớp.',
        ];
    }
}
