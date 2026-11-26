<?php

namespace App\Http\Requests\Admin;

use App\Support\PriceParser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class ProductFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Shared validation rules for creating and updating products.
     *
     * @return array<string, array<int, mixed>>
     */
    protected function baseRules(?int $ignoreProductId = null, bool $partial = false): array
    {
        $presence = $partial ? 'sometimes' : 'required';

        return [
            'category_id' => [$presence, 'integer', 'exists:categories,id'],
            'name' => [$presence, 'string', 'max:200'],
            'slug' => [
                'nullable',
                'string',
                'max:220',
                Rule::unique('products', 'slug')->ignore($ignoreProductId),
            ],
            'reference_code' => [
                $presence,
                'string',
                'max:50',
                Rule::unique('products', 'reference_code')->ignore($ignoreProductId),
            ],
            'price' => [$presence, 'numeric', 'gt:0', 'max:999999999999'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'is_featured' => ['sometimes', 'boolean'],
            'gallery_images' => ['nullable', 'array', 'max:12'],
            'gallery_images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'specifications' => ['nullable', 'array'],
            'specifications.*.spec_key' => ['nullable', 'string', 'max:100'],
            'specifications.*.spec_value' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Vui lòng chọn danh mục sản phẩm.',
            'category_id.exists' => 'Danh mục được chọn không tồn tại.',
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'name.max' => 'Tên sản phẩm không được vượt quá 200 ký tự.',
            'slug.unique' => 'Đường dẫn (slug) sản phẩm này đã tồn tại.',
            'reference_code.required' => 'Vui lòng nhập mã tham chiếu sản phẩm.',
            'reference_code.unique' => 'Mã tham chiếu này đã tồn tại trên sản phẩm khác.',
            'price.required' => 'Vui lòng nhập giá bán sản phẩm.',
            'price.numeric' => 'Giá bán phải là một giá trị số hợp lệ.',
            'price.gt' => 'Giá bán sản phẩm phải lớn hơn 0.',
            'thumbnail.required' => 'Vui lòng tải lên ảnh đại diện cho sản phẩm.',
            'thumbnail.image' => 'Ảnh đại diện phải là tệp hình ảnh hợp lệ.',
            'thumbnail.mimes' => 'Ảnh đại diện chỉ hỗ trợ định dạng JPG, JPEG, PNG hoặc WEBP.',
            'thumbnail.max' => 'Dung lượng ảnh đại diện không được vượt quá 4MB.',
            'gallery_images.max' => 'Album tối đa 12 ảnh phụ trong một lần tải lên.',
            'gallery_images.*.image' => 'Tệp trong album phải là hình ảnh hợp lệ.',
            'gallery_images.*.mimes' => 'Ảnh trong album chỉ hỗ trợ định dạng JPG, JPEG, PNG hoặc WEBP.',
            'gallery_images.*.max' => 'Dung lượng mỗi ảnh album không được vượt quá 4MB.',
            'summary.max' => 'Tóm tắt ngắn không được vượt quá 500 ký tự.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $isApiPatch = $this->is('api/*') && $this->isMethod('patch');
        $payload = [];

        if (! $isApiPatch || $this->has('name')) {
            $payload['name'] = trim((string) $this->input('name'));
        }

        if (! $isApiPatch || $this->has('slug')) {
            $rawSlug = trim((string) $this->input('slug'));
            $payload['slug'] = $rawSlug !== '' ? Str::slug($rawSlug) : null;
        }

        if (! $isApiPatch || $this->has('reference_code')) {
            $rawReference = trim((string) $this->input('reference_code'));
            $payload['reference_code'] = $rawReference !== '' ? strtoupper($rawReference) : '';
        }

        if (! $isApiPatch || $this->has('price')) {
            $payload['price'] = PriceParser::parse($this->input('price')) ?? '';
        }

        if (! $isApiPatch || $this->has('is_featured')) {
            $payload['is_featured'] = $this->boolean('is_featured');
        }

        if ($payload !== []) {
            $this->merge($payload);
        }
    }
}
