<?php

namespace Tests\Unit;

use App\Support\LargeFormatRollImposition;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class LargeFormatRollImpositionTest extends TestCase
{
    public function test_single_size_preserves_existing_roll_row_and_length_calculation(): void
    {
        $layout = LargeFormatRollImposition::calculate([
            ['length' => 200, 'width' => 40, 'qty' => 5],
        ], 100);

        $this->assertSame(3, $layout['total_rows']);
        $this->assertSame(600.0, $layout['production_length']);
        $this->assertSame(5, $layout['total_qty']);
        $this->assertSame(80.0, $layout['max_width_used']);
        $this->assertSame(4.0, $layout['actual_area']);
        $this->assertSame([2, 2, 1], array_map(
            static fn (array $row): int => $row['items'][0]['qty'],
            $layout['layout_preview']
        ));
    }

    public function test_different_sizes_share_roll_rows_when_their_widths_fit(): void
    {
        $layout = LargeFormatRollImposition::calculate([
            ['length' => 200, 'width' => 60, 'qty' => 2],
            ['length' => 150, 'width' => 40, 'qty' => 2],
        ], 100);

        $this->assertSame(2, $layout['total_rows']);
        $this->assertSame(400.0, $layout['production_length']);
        $this->assertSame(100.0, $layout['max_width_used']);
        $this->assertSame(4, $layout['total_qty']);
        $this->assertSame([1, 1], array_column($layout['layout_preview'][0]['items'], 'qty'));
    }

    public function test_sizes_that_do_not_fit_side_by_side_are_placed_along_the_roll(): void
    {
        $layout = LargeFormatRollImposition::calculate([
            ['length' => 200, 'width' => 70, 'qty' => 1],
            ['length' => 100, 'width' => 40, 'qty' => 1],
        ], 100);

        $this->assertSame(2, $layout['total_rows']);
        $this->assertSame(300.0, $layout['production_length']);
        $this->assertSame(70.0, $layout['layout_preview'][0]['width_used']);
        $this->assertSame(40.0, $layout['layout_preview'][1]['width_used']);
    }

    public function test_product_wider_than_roll_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        LargeFormatRollImposition::calculate([
            ['length' => 100, 'width' => 101, 'qty' => 1],
        ], 100);
    }

    public function test_preview_rows_are_bounded_without_truncating_the_calculation(): void
    {
        $layout = LargeFormatRollImposition::calculate([
            ['length' => 1, 'width' => 100, 'qty' => LargeFormatRollImposition::PREVIEW_ROW_LIMIT + 2],
        ], 100);

        $this->assertSame(LargeFormatRollImposition::PREVIEW_ROW_LIMIT + 2, $layout['total_rows']);
        $this->assertCount(LargeFormatRollImposition::PREVIEW_ROW_LIMIT, $layout['layout_preview']);
        $this->assertTrue($layout['preview_truncated']);
    }
}
