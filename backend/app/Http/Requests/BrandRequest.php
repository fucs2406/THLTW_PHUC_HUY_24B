<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        if (! $isUpdate || $this->has('slug') || $this->has('name')) {
            $this->merge([
                'slug' => Str::slug($this->input('slug') ?: (string) $this->input('name')),
            ]);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $routeParam = $this->route('brand') ?? $this->route('id');
        $id = is_object($routeParam) ? $routeParam->id : $routeParam;

        return [
            'name'        => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:120'],
            'slug'        => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:150', Rule::unique('brands', 'slug')->ignore($id)],
            'logo'        => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status'      => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Tên thương hiệu là bắt buộc.',
            'name.max'       => 'Tên thương hiệu không được vượt quá :max ký tự.',
            'slug.required'  => 'Slug là bắt buộc.',
            'slug.max'       => 'Slug không được vượt quá :max ký tự.',
            'slug.unique'    => 'Slug thương hiệu đã tồn tại. Vui lòng chọn slug khác.',
            'logo.max'       => 'Đường dẫn logo không được vượt quá :max ký tự.',
            'status.boolean' => 'Trạng thái phải là true/false hoặc 1/0.',
        ];
    }
}
