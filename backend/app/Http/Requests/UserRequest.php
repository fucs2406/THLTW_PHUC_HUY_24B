<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $routeParam = $this->route('user') ?? $this->route('id');
        $id = is_object($routeParam) ? $routeParam->id : $routeParam;

        return [
            'name'     => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:100'],
            'email'    => [$isUpdate ? 'sometimes' : 'required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($id)],
            'phone'    => ['sometimes', 'nullable', 'string', 'max:20'],
            'address'  => ['sometimes', 'nullable', 'string', 'max:255'],
            'password' => $isUpdate ? ['sometimes', 'nullable', 'string', 'min:6'] : ['required', 'string', 'min:6'],
            'role'     => ['sometimes', Rule::in(['customer', 'admin'])],
            'status'   => ['sometimes', Rule::in(['active', 'locked'])],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'     => 'Họ tên là bắt buộc.',
            'name.max'          => 'Họ tên không được vượt quá :max ký tự.',
            'email.required'    => 'Email là bắt buộc.',
            'email.email'       => 'Email không đúng định dạng.',
            'email.max'         => 'Email không được vượt quá :max ký tự.',
            'email.unique'      => 'Email đã được sử dụng.',
            'phone.max'         => 'Số điện thoại không được vượt quá :max ký tự.',
            'address.max'       => 'Địa chỉ không được vượt quá :max ký tự.',
            'password.required' => 'Mật khẩu là bắt buộc.',
            'password.min'      => 'Mật khẩu phải có ít nhất :min ký tự.',
            'role.in'           => 'Vai trò chỉ nhận giá trị customer hoặc admin.',
            'status.in'         => 'Trạng thái chỉ nhận giá trị active hoặc locked.',
        ];
    }
}
