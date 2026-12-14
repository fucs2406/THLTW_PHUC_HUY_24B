<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
        $userId = $this->user()?->id;

        return [
            'name'    => ['sometimes', 'required', 'string', 'max:100'],
            'email'   => ['sometimes', 'required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($userId)],
            'phone'   => ['sometimes', 'nullable', 'string', 'max:20'],
            'address' => ['sometimes', 'nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Họ tên là bắt buộc.',
            'name.max'       => 'Họ tên không được vượt quá :max ký tự.',
            'email.required' => 'Email là bắt buộc.',
            'email.email'    => 'Email không đúng định dạng.',
            'email.max'      => 'Email không được vượt quá :max ký tự.',
            'email.unique'   => 'Email đã được sử dụng.',
            'phone.max'      => 'Số điện thoại không được vượt quá :max ký tự.',
            'address.max'    => 'Địa chỉ không được vượt quá :max ký tự.',
        ];
    }
}
