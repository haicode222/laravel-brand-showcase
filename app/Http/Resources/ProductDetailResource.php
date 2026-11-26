<?php

namespace App\Http\Resources;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Product
 */
class ProductDetailResource extends JsonResource
{
    /**
     * Transform a product into a detailed JSON payload including gallery and category-ordered specs.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...(new ProductListResource($this->resource))->toArray($request),
            'summary' => $this->summary,
            'description' => $this->description,
            'images' => $this->whenLoaded('images', fn (): array => $this->images->map(
                fn (ProductImage $image): array => [
                    'id' => $image->id,
                    'url' => url($image->imageUrl()),
                    'display_order' => $image->display_order,
                ]
            )->values()->all()),
            'specifications' => $this->orderedSpecifications(),
        ];
    }
}
