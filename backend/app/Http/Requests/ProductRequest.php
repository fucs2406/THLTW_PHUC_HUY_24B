<?php

namespace App\Http\Requests;

use App\Models\Product;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
        $routeParam = $this->route('product') ?? $this->route('id');
        $id = is_object($routeParam) ? $routeParam->id : $routeParam;

        return [
            'category_id' => [$isUpdate ? 'sometimes' : 'required', 'integer', 'exists:categories,id'],
            'brand_id'    => [$isUpdate ? 'sometimes' : 'required', 'integer', 'exists:brands,id'],
            'name'        => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:200'],
            'slug'        => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:220', Rule::unique('products', 'slug')->ignore($id)],
            'sku'         => [$isUpdate ? 'sometimes' : 'required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($id)],
            'price'       => [$isUpdate ? 'sometimes' : 'required', 'numeric', 'min:0'],
            'sale_price'  => [
                'nullable',
                'numeric',
                'min:0',
                function (string $attribute, mixed $value, Closure $fail) use ($id): void {
                    if ($value === null) {
                        return;
                    }

                    $price = $this->input('price') ?? ($id ? Product::whereKey($id)->value('price') : null);

                    if ($price !== null && (float) $value > (float) $price) {
                        $fail('Giá khuyến mãi không được lớn hơn giá gốc.');
                    }
                },
            ],
            'stock'       => ['sometimes', 'integer', 'min:0'],
            'image'       => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'is_featured' => ['sometimes', 'boolean'],
            'sold_count'  => ['sometimes', 'integer', 'min:0'],
            'status'      => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Danh mục sản phẩm là bắt buộc.',
            'category_id.integer'  => 'ID danh mục phải là số nguyên.',
            'category_id.exists'   => 'Danh mục không tồn tại.',
            'brand_id.required'    => 'Thương hiệu sản phẩm là bắt buộc.',
            'brand_id.integer'     => 'ID thương hiệu phải là số nguyên.',
            'brand_id.exists'      => 'Thương hiệu không tồn tại.',
            'name.required'        => 'Tên sản phẩm là bắt buộc.',
            'name.max'             => 'Tên sản phẩm không được vượt quá :max ký tự.',
            'slug.required'        => 'Slug là bắt buộc.',
            'slug.max'             => 'Slug không được vượt quá :max ký tự.',
            'slug.unique'          => 'Slug sản phẩm đã tồn tại. Vui lòng chọn slug khác.',
            'sku.required'         => 'Mã SKU là bắt buộc.',
            'sku.max'              => 'Mã SKU không được vượt quá :max ký tự.',
            'sku.unique'           => 'Mã SKU đã tồn tại. Vui lòng chọn mã khác.',
            'price.required'       => 'Giá sản phẩm là bắt buộc.',
            'price.numeric'        => 'Giá sản phẩm phải là số.',
            'price.min'            => 'Giá sản phẩm không được nhỏ hơn 0.',
            'sale_price.numeric'   => 'Giá khuyến mãi phải là số.',
            'sale_price.min'       => 'Giá khuyến mãi không được nhỏ hơn 0.',
            'stock.integer'        => 'Số lượng tồn kho phải là số nguyên.',
            'stock.min'            => 'Số lượng tồn kho không được nhỏ hơn 0.',
            'is_featured.boolean'  => 'Nổi bật phải là true/false hoặc 1/0.',
            'sold_count.integer'   => 'Số lượng đã bán phải là số nguyên.',
            'sold_count.min'       => 'Số lượng đã bán không được nhỏ hơn 0.',
            'status.boolean'       => 'Trạng thái phải là true/false hoặc 1/0.',
        ];
    }
}
