<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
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
            'current_password' => ['required', 'string', 'current_password'],
            'password'         => ['required', 'string', 'min:6', 'confirmed', 'different:current_password'],
        ];
    }

    public function messages(): array
    {
        return [
            'current_password.required'         => 'Mật khẩu hiện tại là bắt buộc.',
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
            'password.required'                 => 'Mật khẩu mới là bắt buộc.',
            'password.min'                      => 'Mật khẩu mới phải có ít nhất :min ký tự.',
            'password.confirmed'                => 'Xác nhận mật khẩu mới (password_confirmation) không khớp.',
            'password.different'                => 'Mật khẩu mới phải khác mật khẩu hiện tại.',
        ];
    }
}
