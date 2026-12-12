<?php

namespace Tests\Unit;

use App\Support\PriceParser;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class PriceParserTest extends TestCase
{
    /**
     * @return array<string, array{input: mixed, expected: mixed}>
     */
    public static function priceSamplesProvider(): array
    {
        return [
            'vietnamese dot-separated price' => ['input' => '28.900.000', 'expected' => '28900000'],
            'comma-separated price' => ['input' => '15,500,000', 'expected' => '15500000'],
            'currency symbol and spaces' => ['input' => ' 12.000.000 ₫ ', 'expected' => '12000000'],
            'vnd suffix lowercase' => ['input' => '9.500.000 vnd', 'expected' => '9500000'],
            'plain integer numeric string' => ['input' => '450000', 'expected' => '450000'],
            'decimal value preserved' => ['input' => '1250000.50', 'expected' => '1250000.50'],
            'empty string becomes null' => ['input' => '   ', 'expected' => null],
            'non-string numeric int passthrough' => ['input' => 1500000, 'expected' => 1500000],
            'null passthrough' => ['input' => null, 'expected' => null],
        ];
    }

    #[DataProvider('priceSamplesProvider')]
    public function test_parse_normalizes_price_inputs_correctly(mixed $input, mixed $expected): void
    {
        // Act
        $actual = PriceParser::parse($input);

        // Assert
        $this->assertSame($expected, $actual);
    }
}
