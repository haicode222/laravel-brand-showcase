<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SlugGenerator
{
    /**
     * Generate a unique URL-friendly slug for an Eloquent model table.
     *
     * @param  class-string<Model>  $modelClass
     */
    public static function uniqueFor(
        string $modelClass,
        string $source,
        string $fallback = 'item',
        ?int $ignoreId = null,
    ): string {
        $base = Str::slug($source);

        if ($base === '') {
            $base = $fallback;
        }

        $candidate = $base;
        $suffix = 2;

        while (self::slugExists($modelClass, $candidate, $ignoreId)) {
            $candidate = "{$base}-{$suffix}";
            $suffix++;
        }

        return $candidate;
    }

    /**
     * Determine whether a slug already exists on the model, excluding an optional ID.
     *
     * @param  class-string<Model>  $modelClass
     */
    private static function slugExists(string $modelClass, string $slug, ?int $ignoreId): bool
    {
        return $modelClass::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists();
    }
}
