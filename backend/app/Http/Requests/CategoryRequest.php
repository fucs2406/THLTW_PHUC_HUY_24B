<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
        $routeParam = $this->route('category') ?? $this->route('id');
        $id = is_object($routeParam) ? $routeParam->id : $routeParam;

        $parentRules = ['nullable', 'integer', 'exists:categories,id'];
        if ($id !== null) {
            $parentRules[] = Rule::notIn([$id]);
        }

        return [
            'parent_id'   => $parentRules,
            'name'        => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:120'],
            'slug'        => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:150', Rule::unique('categories', 'slug')->ignore($id)],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'string', 'max:255'],
            'sort_order'  => ['sometimes', 'integer', 'min:0'],
            'is_featured' => ['sometimes', 'boolean'],
            'status'      => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'parent_id.integer'   => 'ID danh mục cha phải là số nguyên.',
            'parent_id.exists'    => 'Danh mục cha không tồn tại.',
            'parent_id.not_in'    => 'Danh mục cha không thể là chính nó.',
            'name.required'       => 'Tên danh mục là bắt buộc.',
            'name.max'            => 'Tên danh mục không được vượt quá :max ký tự.',
            'slug.required'       => 'Slug là bắt buộc.',
            'slug.max'            => 'Slug không được vượt quá :max ký tự.',
            'slug.unique'         => 'Slug đã tồn tại. Vui lòng chọn một slug khác.',
            'sort_order.integer'  => 'Thứ tự sắp xếp phải là số nguyên.',
            'sort_order.min'      => 'Thứ tự sắp xếp không được nhỏ hơn 0.',
            'is_featured.boolean' => 'Nổi bật phải là true/false hoặc 1/0.',
            'status.boolean'      => 'Trạng thái phải là true/false hoặc 1/0.',
        ];
    }
}
