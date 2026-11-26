<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;

class UpdateProductRequest extends ProductFormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Product|int|string|null $productParam */
        $productParam = $this->route('product');
        $productId = $productParam instanceof Product ? $productParam->id : (is_numeric($productParam) ? (int) $productParam : null);

        $isApiPatch = $this->is('api/*') && $this->isMethod('patch');

        return array_merge($this->baseRules($productId, $isApiPatch), [
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sync_gallery' => ['sometimes', 'boolean'],
            'sync_specifications' => ['sometimes', 'boolean'],
            'existing_image_ids' => ['nullable', 'array'],
            'existing_image_ids.*' => ['integer'],
            'deleted_image_ids' => ['nullable', 'array'],
            'deleted_image_ids.*' => ['integer'],
        ]);
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge([
            'sync_gallery' => $this->boolean('sync_gallery'),
            'sync_specifications' => $this->boolean('sync_specifications'),
        ]);
    }
}
