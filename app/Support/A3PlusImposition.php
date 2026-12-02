<?php

namespace App\Support;

class A3PlusImposition
{
    public const PRINTABLE_LENGTH_CM = 47.5;

    public const PRINTABLE_WIDTH_CM = 31.5;

    public const DIE_CUT_GAP_CM = 0.5;   // 5mm

    public const KISS_CUT_GAP_CM = 0.2;  // 2mm

    public const EPSILON = 1e-9;

    public const PREVIEW_ITEM_LIMIT = 500;

    /**
     * Resolve the inter-piece spacing (in cm) for an A3+ cutting option.
     */
    public static function gapCmFromName(?string $cuttingNameOrAlias): float
    {
        $normalized = strtolower(trim((string) $cuttingNameOrAlias));

        if ($normalized === '' || $normalized === 'none' || $normalized === 'tanpa cutting' || $normalized === 'tanpa cutting / tanpa potong') {
            return 0.0;
        }

        if (str_contains($normalized, 'die')) {
            return self::DIE_CUT_GAP_CM;
        }

        if (str_contains($normalized, 'kiss')) {
            return self::KISS_CUT_GAP_CM;
        }

        // Perforasi (porforasi) dan potong lurus tidak memerlukan jarak antar pcs.
        if (str_contains($normalized, 'perforasi') || str_contains($normalized, 'porforasi') || str_contains($normalized, 'potong')) {
            return 0.0;
        }

        return 0.0;
    }

    /**
     * Resolve the inter-piece spacing in whole millimeters.
     */
    public static function gapMmFromName(?string $cuttingNameOrAlias): int
    {
        return (int) round(self::gapCmFromName($cuttingNameOrAlias) * 10);
    }

    /**
     * Calculate A3+ layout imposition where n pieces require (n - 1) inter-piece gaps:
     * n * pieceSize + (n - 1) * gap <= printableAxis  =>  floor((printableAxis + gap) / (pieceSize + gap)).
     *
     * @return array{up_normal: int, up_rotated: int, up_count: int, raw_up_count: int, orientation: string, gap_cm: float, gap_mm: int}
     */
    public static function calculate(
        float $productLength,
        float $productWidth,
        float $gapCm = 0.0,
        float $sheetLength = self::PRINTABLE_LENGTH_CM,
        float $sheetWidth = self::PRINTABLE_WIDTH_CM
    ): array {
        $gapCm = max(0.0, $gapCm);

        if ($productLength <= 0 || $productWidth <= 0) {
            return [
                'up_normal' => 0,
                'up_rotated' => 0,
                'up_count' => 1,
                'raw_up_count' => 0,
                'orientation' => 'Normal',
                'gap_cm' => $gapCm,
                'gap_mm' => (int) round($gapCm * 10),
            ];
        }

        $fitAxis = static function (float $printableAxis, float $pieceDim) use ($gapCm): int {
            if ($pieceDim <= 0 || $pieceDim > ($printableAxis + self::EPSILON)) {
                return 0;
            }

            return max(0, (int) floor((($printableAxis + $gapCm) / ($pieceDim + $gapCm)) + self::EPSILON));
        };

        $upNormal = $fitAxis($sheetLength, $productLength) * $fitAxis($sheetWidth, $productWidth);
        $upRotated = $fitAxis($sheetLength, $productWidth) * $fitAxis($sheetWidth, $productLength);
        $rawUp = max($upNormal, $upRotated);
        $upCount = max(1, $rawUp);
        $orientation = ($upRotated > $upNormal) ? 'Rotated' : 'Normal';

        return [
            'up_normal' => $upNormal,
            'up_rotated' => $upRotated,
            'up_count' => $upCount,
            'raw_up_count' => $rawUp,
            'orientation' => $orientation,
            'gap_cm' => $gapCm,
            'gap_mm' => (int) round($gapCm * 10),
        ];
    }

    /**
     * Build the first-sheet placements for a single product size.
     *
     * @return array{first_sheet_count: int, first_sheet_items: array<int, array{index: int, length: float, width: float, qty: int}>, first_sheet_layout: array<int, array{index: int, x: float, y: float, length: float, width: float, rotated: bool}>, preview_truncated: bool}
     */
    public static function calculateSinglePreview(
        float $productLength,
        float $productWidth,
        int $qty,
        float $gapCm = 0.0,
        float $sheetLength = self::PRINTABLE_LENGTH_CM,
        float $sheetWidth = self::PRINTABLE_WIDTH_CM
    ): array {
        $imposition = self::calculate($productLength, $productWidth, $gapCm, $sheetLength, $sheetWidth);
        $orientation = $imposition['orientation'];
        $placedLength = $orientation === 'Rotated' ? $productWidth : $productLength;
        $placedWidth = $orientation === 'Rotated' ? $productLength : $productWidth;
        $fitAxis = static function (float $axis, float $piece) use ($gapCm): int {
            return $piece > 0
                ? max(0, (int) floor((($axis + $gapCm) / ($piece + $gapCm)) + self::EPSILON))
                : 0;
        };
        $columns = $fitAxis($sheetLength, $placedLength);
        $rows = $fitAxis($sheetWidth, $placedWidth);
        $firstSheetCount = $imposition['raw_up_count'] > 0
            ? min(max(0, $qty), $imposition['up_count'])
            : 0;
        $count = min($firstSheetCount, self::PREVIEW_ITEM_LIMIT);
        $layout = [];

        for ($index = 0; $index < $count; $index++) {
            $layout[] = [
                'index' => 0,
                'x' => ($index % $columns) * ($placedLength + $gapCm),
                'y' => intdiv($index, $columns) * ($placedWidth + $gapCm),
                'length' => $placedLength,
                'width' => $placedWidth,
                'rotated' => $orientation === 'Rotated',
            ];
        }

        $firstSheetItems = $firstSheetCount > 0
            ? [['index' => 0, 'length' => $productLength, 'width' => $productWidth, 'qty' => $firstSheetCount]]
            : [];

        return [
            'first_sheet_count' => $firstSheetCount,
            'first_sheet_items' => $firstSheetItems,
            'first_sheet_layout' => $layout,
            'preview_truncated' => $firstSheetCount > count($layout),
        ];
    }

    /**
     * Pack different product sizes onto the same printable sheet.
     *
     * @param  array<int, array{length: float|int, width: float|int, qty: int}>  $items
     * @return array{total_sheets: int, first_sheet_count: int, first_sheet_items: array<int, array{index: int, length: float, width: float, qty: int}>, first_sheet_layout: array<int, array{index: int, x: float, y: float, length: float, width: float, rotated: bool}>, sheet_layouts: array<int, array{items: array<int, array{index: int, length: float, width: float, qty: int}>, layout: array<int, array{index: int, x: float, y: float, length: float, width: float, rotated: bool}>, repeat_count: int, preview_truncated: bool}>, preview_truncated: bool}
     */
    public static function calculateMixed(
        array $items,
        float $gapCm = 0.0,
        float $sheetLength = self::PRINTABLE_LENGTH_CM,
        float $sheetWidth = self::PRINTABLE_WIDTH_CM
    ): array {
        $gapCm = max(0.0, $gapCm);
        $items = array_values($items);
        $products = [];
        $remaining = [];

        foreach ($items as $index => $item) {
            $length = (float) ($item['length'] ?? 0);
            $width = (float) ($item['width'] ?? 0);
            $qty = (int) ($item['qty'] ?? 0);

            if ($length <= 0 || $width <= 0 || $qty <= 0) {
                throw new \InvalidArgumentException('Setiap ukuran harus memiliki panjang, lebar, dan jumlah pcs yang valid.');
            }

            if (
                ($length > $sheetLength + self::EPSILON || $width > $sheetWidth + self::EPSILON) &&
                ($width > $sheetLength + self::EPSILON || $length > $sheetWidth + self::EPSILON)
            ) {
                throw new \InvalidArgumentException(
                    sprintf('Ukuran %.1f × %.1f cm tidak muat pada area cetak A3+.', $length, $width)
                );
            }

            $products[] = [
                'index' => $index,
                'length' => $length,
                'width' => $width,
                'area' => $length * $width,
            ];
            $remaining[$index] = $qty;
        }

        usort($products, static function (array $a, array $b): int {
            return ($b['area'] <=> $a['area'])
                ?: (max($b['length'], $b['width']) <=> max($a['length'], $a['width']))
                ?: ($b['length'] <=> $a['length'])
                ?: ($a['index'] <=> $b['index']);
        });

        $totalSheets = 0;
        $firstSheetItems = [];
        $firstSheetLayout = [];
        $sheetLayouts = [];

        while (array_sum($remaining) > 0) {
            $freeRectangles = [[
                'x' => 0.0,
                'y' => 0.0,
                'width' => $sheetLength + $gapCm,
                'height' => $sheetWidth + $gapCm,
            ]];
            $sheetItems = [];
            $sheetLayout = [];
            $sheetLayoutTruncated = false;

            foreach ($products as $product) {
                $index = $product['index'];

                while ($remaining[$index] > 0) {
                    $best = null;
                    $bestScore = null;
                    $bestCount = 0;

                    foreach ($freeRectangles as $free) {
                        foreach ([
                            [$product['length'], $product['width']],
                            [$product['width'], $product['length']],
                        ] as [$length, $width]) {
                            $fitColumns = (int) floor(($free['width'] + self::EPSILON) / ($length + $gapCm));
                            $fitRows = (int) floor(($free['height'] + self::EPSILON) / ($width + $gapCm));
                            if ($fitColumns < 1 || $fitRows < 1) {
                                continue;
                            }

                            $placedCount = min($remaining[$index], $fitColumns * $fitRows);
                            $columns = min($fitColumns, $placedCount);
                            $rows = (int) ceil($placedCount / $columns);
                            $placedWidth = $columns * ($length + $gapCm);
                            $placedHeight = $rows * ($width + $gapCm);
                            $remainingWidth = max(0.0, $free['width'] - $placedWidth);
                            $remainingHeight = max(0.0, $free['height'] - $placedHeight);
                            $score = [
                                min($remainingWidth, $remainingHeight),
                                max($remainingWidth, $remainingHeight),
                                ($free['width'] * $free['height']) - ($placedWidth * $placedHeight),
                            ];

                            if (
                                $placedCount > $bestCount
                                || ($placedCount === $bestCount && ($bestScore === null || $score < $bestScore))
                            ) {
                                $bestCount = $placedCount;
                                $bestScore = $score;
                                $best = [
                                    'rectangle' => [
                                        'x' => $free['x'],
                                        'y' => $free['y'],
                                        'width' => $placedWidth,
                                        'height' => $placedHeight,
                                    ],
                                    'qty' => $placedCount,
                                    'columns' => $columns,
                                    'length' => $length,
                                    'width' => $width,
                                    'rotated' => $length === $product['width'] && $width === $product['length'],
                                ];
                            }
                        }
                    }

                    if ($best === null) {
                        break;
                    }

                    $used = $best['rectangle'];
                    $newFreeRectangles = [];
                    foreach ($freeRectangles as $free) {
                        $freeRight = $free['x'] + $free['width'];
                        $freeBottom = $free['y'] + $free['height'];
                        $usedRight = $used['x'] + $used['width'];
                        $usedBottom = $used['y'] + $used['height'];

                        $intersects = $used['x'] < $freeRight - self::EPSILON
                            && $usedRight > $free['x'] + self::EPSILON
                            && $used['y'] < $freeBottom - self::EPSILON
                            && $usedBottom > $free['y'] + self::EPSILON;

                        if (! $intersects) {
                            $newFreeRectangles[] = $free;

                            continue;
                        }

                        $splits = [
                            ['x' => $free['x'], 'y' => $free['y'], 'width' => $free['width'], 'height' => $used['y'] - $free['y']],
                            ['x' => $free['x'], 'y' => $usedBottom, 'width' => $free['width'], 'height' => $freeBottom - $usedBottom],
                            ['x' => $free['x'], 'y' => $free['y'], 'width' => $used['x'] - $free['x'], 'height' => $free['height']],
                            ['x' => $usedRight, 'y' => $free['y'], 'width' => $freeRight - $usedRight, 'height' => $free['height']],
                        ];

                        foreach ($splits as $split) {
                            if ($split['width'] > self::EPSILON && $split['height'] > self::EPSILON) {
                                $newFreeRectangles[] = $split;
                            }
                        }
                    }

                    $freeRectangles = self::pruneContainedRectangles($newFreeRectangles);
                    $visibleCount = min(
                        $best['qty'],
                        self::PREVIEW_ITEM_LIMIT - count($sheetLayout)
                    );
                    for ($placedIndex = 0; $placedIndex < $visibleCount; $placedIndex++) {
                        $sheetLayout[] = [
                            'index' => $index,
                            'x' => $used['x'] + ($placedIndex % $best['columns']) * ($best['length'] + $gapCm),
                            'y' => $used['y'] + intdiv($placedIndex, $best['columns']) * ($best['width'] + $gapCm),
                            'length' => $best['length'],
                            'width' => $best['width'],
                            'rotated' => $best['rotated'],
                        ];
                    }
                    $sheetLayoutTruncated = $sheetLayoutTruncated || $visibleCount < $best['qty'];
                    $remaining[$index] -= $best['qty'];
                    $sheetItems[$index] = ($sheetItems[$index] ?? 0) + $best['qty'];
                }
            }

            if ($sheetItems === []) {
                throw new \InvalidArgumentException('Ukuran produk tidak dapat ditata pada area cetak A3+.');
            }

            if ($totalSheets === 0) {
                $firstSheetLayout = $sheetLayout;
                foreach ($sheetItems as $index => $qty) {
                    $firstSheetItems[] = [
                        'index' => $index,
                        'length' => $items[$index]['length'],
                        'width' => $items[$index]['width'],
                        'qty' => $qty,
                    ];
                }
            }

            $repetitions = PHP_INT_MAX;
            foreach ($sheetItems as $index => $qty) {
                $repetitions = min($repetitions, intdiv($remaining[$index] + $qty, $qty));
            }
            $repetitions = max(1, $repetitions);

            foreach ($sheetItems as $index => $qty) {
                $remaining[$index] -= $qty * ($repetitions - 1);
            }
            $sheetLayouts[] = [
                'items' => array_map(
                    static fn (int $index, int $qty): array => [
                        'index' => $index,
                        'length' => $items[$index]['length'],
                        'width' => $items[$index]['width'],
                        'qty' => $qty,
                    ],
                    array_keys($sheetItems),
                    array_values($sheetItems)
                ),
                'layout' => $sheetLayout,
                'repeat_count' => $repetitions,
                'preview_truncated' => $sheetLayoutTruncated,
            ];
            $totalSheets += $repetitions;
        }

        $firstSheetCount = array_sum(array_column($firstSheetItems, 'qty'));

        return [
            'total_sheets' => $totalSheets,
            'first_sheet_count' => $firstSheetCount,
            'first_sheet_items' => $firstSheetItems,
            'first_sheet_layout' => $firstSheetLayout,
            'sheet_layouts' => $sheetLayouts,
            'preview_truncated' => $firstSheetCount > count($firstSheetLayout),
        ];
    }

    /**
     * @param  array<int, array{x: float, y: float, width: float, height: float}>  $rectangles
     * @return array<int, array{x: float, y: float, width: float, height: float}>
     */
    private static function pruneContainedRectangles(array $rectangles): array
    {
        $pruned = [];

        foreach ($rectangles as $index => $rectangle) {
            $contained = false;
            foreach ($rectangles as $otherIndex => $other) {
                if ($index === $otherIndex) {
                    continue;
                }

                $isContained = $rectangle['x'] >= $other['x'] - self::EPSILON
                    && $rectangle['y'] >= $other['y'] - self::EPSILON
                    && $rectangle['x'] + $rectangle['width'] <= $other['x'] + $other['width'] + self::EPSILON
                    && $rectangle['y'] + $rectangle['height'] <= $other['y'] + $other['height'] + self::EPSILON;

                if (
                    $isContained
                    && (
                        $rectangle['x'] > $other['x'] + self::EPSILON
                        || $rectangle['y'] > $other['y'] + self::EPSILON
                        || $rectangle['width'] < $other['width'] - self::EPSILON
                        || $rectangle['height'] < $other['height'] - self::EPSILON
                        || $otherIndex < $index
                    )
                ) {
                    $contained = true;
                    break;
                }
            }

            if (! $contained) {
                $pruned[] = $rectangle;
            }
        }

        return $pruned;
    }
}
