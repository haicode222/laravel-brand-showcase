<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Category|int|string|null $categoryParam */
        $categoryParam = $this->route('category');
        $categoryId = $categoryParam instanceof Category ? $categoryParam->id : $categoryParam;

        $isApiPatch = $this->is('api/*') && $this->isMethod('patch');

        return [
            'name' => [$isApiPatch ? 'sometimes' : 'required', 'string', 'max:100'],
            'slug' => [
                'nullable',
                'string',
                'max:120',
                Rule::unique('categories', 'slug')->ignore($categoryId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_visible' => ['sometimes', 'boolean'],
            'spec_templates' => ['nullable', 'array'],
            'spec_templates.*' => ['string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'name.max' => 'Tên danh mục không được vượt quá 100 ký tự.',
            'slug.unique' => 'Slug danh mục này đã tồn tại trong hệ thống.',
            'slug.max' => 'Slug danh mục không được vượt quá 120 ký tự.',
            'spec_templates.*.max' => 'Tên thông số mẫu không được vượt quá 100 ký tự.',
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

        if (! $isApiPatch || $this->has('is_visible')) {
            $payload['is_visible'] = $this->boolean('is_visible');
        }

        if (! $isApiPatch || $this->has('spec_templates')) {
            $rawTemplates = $this->input('spec_templates');
            $parsed = is_string($rawTemplates)
                ? (preg_split('/[\r\n,]+/', $rawTemplates) ?: [])
                : (is_array($rawTemplates) ? $rawTemplates : []);

            $payload['spec_templates'] = collect($parsed)
                ->map(fn (mixed $item): string => trim((string) $item))
                ->filter(fn (string $item): bool => $item !== '')
                ->unique()
                ->values()
                ->all();
        }

        if ($payload !== []) {
            $this->merge($payload);
        }
    }
}
