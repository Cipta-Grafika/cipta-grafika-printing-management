<?php

namespace Tests\Unit;

use App\Support\A3PlusImposition;
use PHPUnit\Framework\TestCase;

class A3PlusImpositionTest extends TestCase
{
    public function test_it_resolves_cutting_gaps_correctly(): void
    {
        $this->assertSame(0.5, A3PlusImposition::gapCmFromName('Die Cut'));
        $this->assertSame(5, A3PlusImposition::gapMmFromName('die'));
        $this->assertSame(0.2, A3PlusImposition::gapCmFromName('Kiss Cut'));
        $this->assertSame(2, A3PlusImposition::gapMmFromName('kiss'));
        $this->assertSame(0.0, A3PlusImposition::gapCmFromName('Perforasi'));
        $this->assertSame(0.0, A3PlusImposition::gapCmFromName('porforasi'));
        $this->assertSame(0.0, A3PlusImposition::gapCmFromName('Potong'));
        $this->assertSame(0.0, A3PlusImposition::gapCmFromName('potong'));
        $this->assertSame(0.0, A3PlusImposition::gapCmFromName('none'));
        $this->assertSame(0.0, A3PlusImposition::gapCmFromName(null));
    }

    public function test_baseline_without_cutting_keeps_existing_counts(): void
    {
        $res = A3PlusImposition::calculate(9.0, 5.5, 0.0);

        $this->assertSame(25, $res['up_count']);
        $this->assertSame('Normal', $res['orientation']);
        $this->assertSame(0, $res['gap_mm']);
    }

    public function test_die_cut_and_kiss_cut_apply_inter_piece_gaps(): void
    {
        $none = A3PlusImposition::calculate(5.0, 5.0, 0.0);
        $kiss = A3PlusImposition::calculate(5.0, 5.0, A3PlusImposition::KISS_CUT_GAP_CM);
        $die = A3PlusImposition::calculate(5.0, 5.0, A3PlusImposition::DIE_CUT_GAP_CM);

        // 5x5 on 47.5x31.5: 9*5 + 8*0.2 = 46.6 <= 47.5 and 6*5 + 5*0.2 = 31.0 <= 31.5 => 54 pcs
        $this->assertSame(54, $none['up_count']);
        $this->assertSame(54, $kiss['up_count']);
        // Die cut 5mm: 8*5 + 7*0.5 = 43.5 <= 47.5 and 5*5 + 4*0.5 = 27.0 <= 31.5 => 40 pcs
        $this->assertSame(40, $die['up_count']);

        // Edge case: 7.5cm x 7.5cm with 5mm die cut -> 4 * 7.5 + 3 * 0.5 = 31.5cm exact fit along width
        $exactEdge = A3PlusImposition::calculate(7.5, 7.5, A3PlusImposition::DIE_CUT_GAP_CM);
        $this->assertSame(24, $exactEdge['up_count']); // 6 x 4 = 24

        // IEEE-754 float boundary: 3*15.65 + 2*0.2 = 47.35 <= 47.5 and 2*15.65 + 1*0.2 = 31.5 <= 31.5 => 3 x 2 = 6
        $floatBoundary = A3PlusImposition::calculate(15.65, 15.65, A3PlusImposition::KISS_CUT_GAP_CM);
        $this->assertSame(6, $floatBoundary['up_count']); // 3 x 2 = 6
    }

    public function test_oversized_piece_safely_reports_zero_raw_up(): void
    {
        $oversized = A3PlusImposition::calculate(50.0, 10.0, 0.5);

        $this->assertSame(0, $oversized['raw_up_count']);
        $this->assertSame(1, $oversized['up_count']);
    }

    public function test_mixed_sizes_share_a_sheet_and_report_the_first_sheet_layout(): void
    {
        $layout = A3PlusImposition::calculateMixed([
            ['length' => 10, 'width' => 10, 'qty' => 2],
            ['length' => 20, 'width' => 4, 'qty' => 1],
        ]);

        $this->assertSame(1, $layout['total_sheets']);
        $this->assertSame(3, $layout['first_sheet_count']);
        $this->assertSame([
            ['index' => 0, 'length' => 10, 'width' => 10, 'qty' => 2],
            ['index' => 1, 'length' => 20, 'width' => 4, 'qty' => 1],
        ], $layout['first_sheet_items']);
        $this->assertCount(3, $layout['first_sheet_layout']);
        foreach ($layout['first_sheet_layout'] as $placement) {
            $this->assertLessThanOrEqual(47.5, $placement['x'] + $placement['length']);
            $this->assertLessThanOrEqual(31.5, $placement['y'] + $placement['width']);
        }
    }

    public function test_mixed_size_preview_groups_repeated_sheets_and_includes_each_layout_pattern(): void
    {
        $layout = A3PlusImposition::calculateMixed([
            ['length' => 10, 'width' => 10, 'qty' => 2],
            ['length' => 9, 'width' => 9, 'qty' => 1],
        ], 0, 10, 10);

        $this->assertSame(3, $layout['total_sheets']);
        $this->assertSame([2, 1], array_column($layout['sheet_layouts'], 'repeat_count'));
        $this->assertSame(3, array_sum(array_column($layout['sheet_layouts'], 'repeat_count')));
        $this->assertCount(1, $layout['sheet_layouts'][0]['layout']);
        $this->assertCount(1, $layout['sheet_layouts'][1]['layout']);
        $this->assertSame(10.0, $layout['sheet_layouts'][0]['layout'][0]['length']);
        $this->assertSame(9.0, $layout['sheet_layouts'][1]['layout'][0]['length']);
    }

    public function test_single_size_preview_matches_existing_n_up_count(): void
    {
        $preview = A3PlusImposition::calculateSinglePreview(9.0, 5.5, 30);

        $this->assertSame(25, $preview['first_sheet_count']);
        $this->assertCount(25, $preview['first_sheet_layout']);
        $this->assertSame(0.0, $preview['first_sheet_layout'][0]['x']);
        $this->assertSame(0.0, $preview['first_sheet_layout'][0]['y']);
    }

    public function test_mixed_layout_applies_cutting_gap_and_repeats_identical_sheet_patterns(): void
    {
        $items = [
            ['length' => 5, 'width' => 5, 'qty' => 100],
            ['length' => 4, 'width' => 4, 'qty' => 2],
        ];

        $withoutGap = A3PlusImposition::calculateMixed($items, 0, 10, 10);
        $withDieCutGap = A3PlusImposition::calculateMixed($items, A3PlusImposition::DIE_CUT_GAP_CM, 10, 10);

        $this->assertGreaterThan($withoutGap['total_sheets'], $withDieCutGap['total_sheets']);
    }

    public function test_mixed_layout_rejects_a_piece_that_cannot_fit_on_the_sheet(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        A3PlusImposition::calculateMixed([
            ['length' => 50, 'width' => 40, 'qty' => 1],
            ['length' => 10, 'width' => 10, 'qty' => 1],
        ]);
    }

    public function test_mixed_layout_batches_large_repeated_quantities(): void
    {
        $layout = A3PlusImposition::calculateMixed([
            ['length' => 0.2, 'width' => 0.2, 'qty' => 100000],
            ['length' => 0.1, 'width' => 0.1, 'qty' => 100000],
        ]);

        $this->assertGreaterThan(10000, $layout['first_sheet_count']);
        $this->assertLessThan(10, $layout['total_sheets']);
    }
}
