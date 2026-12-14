<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordWithOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (! $this->filled('email') && $user = $this->user('sanctum')) {
            $this->merge(['email' => $user->email]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email'    => ['required', 'string', 'email', 'exists:users,email'],
            'otp'      => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'     => 'Email là bắt buộc.',
            'email.email'        => 'Email không đúng định dạng.',
            'email.exists'       => 'Email không tồn tại trong hệ thống.',
            'otp.required'       => 'Mã OTP là bắt buộc.',
            'otp.digits'         => 'Mã OTP phải gồm đúng 6 chữ số.',
            'password.required'  => 'Mật khẩu mới là bắt buộc.',
            'password.min'       => 'Mật khẩu mới phải có ít nhất :min ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới (password_confirmation) không khớp.',
        ];
    }
}
