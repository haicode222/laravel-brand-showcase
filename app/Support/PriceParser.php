<?php

namespace App\Support;

class PriceParser
{
    /**
     * Normalize Vietnamese-formatted numeric strings (e.g. "28.900.000") into plain numeric values.
     */
    public static function parse(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $trimmed = trim(str_replace(['₫', 'VND', 'vnd', ' '], '', $value));

        if ($trimmed === '') {
            return null;
        }

        // Handle thousand separators such as "28.900.000" or "28,900,000".
        if (preg_match('/^\d{1,3}(\.\d{3})+$/', $trimmed) === 1) {
            return str_replace('.', '', $trimmed);
        }

        if (preg_match('/^\d{1,3}(,\d{3})+$/', $trimmed) === 1) {
            return str_replace(',', '', $trimmed);
        }

        return $trimmed;
    }
}
