<?php

namespace App\Exceptions;

use App\Models\Category;
use RuntimeException;

class CategoryHasProductsException extends RuntimeException
{
    public function __construct(
        public readonly Category $category,
        public readonly int $productsCount,
    ) {
        parent::__construct(
            "Danh mục \"{$category->name}\" đang có {$productsCount} sản phẩm. Vui lòng chuyển hoặc xóa các sản phẩm trước khi xóa danh mục."
        );
    }
}
