<?php

namespace App\Http\Requests\Admin;

class StoreProductRequest extends ProductFormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return array_merge($this->baseRules(), [
            'thumbnail' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
