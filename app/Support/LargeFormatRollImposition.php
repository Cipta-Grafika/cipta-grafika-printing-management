<?php

namespace App\Support;

use InvalidArgumentException;

class LargeFormatRollImposition
{
    public const PREVIEW_ROW_LIMIT = 100;

    public const EPSILON = 1e-9;

    /**
     * Pack sizes into transverse roll rows, placing longer items first.
     *
     * @param  array<int, array{length: float|int, width: float|int, qty: int}>  $items
     * @return array{
     *     items: array<int, array{index: int, length: float, width: float, qty: int}>,
     *     total_qty: int,
     *     total_rows: int,
     *     production_length: float,
     *     max_width_used: float,
     *     actual_area: float,
     *     layout_preview: array<int, array{row: int, start: float, length: float, width_used: float, items: array<int, array{index: int, x: float, length: float, width: float, qty: int}>}>,
     *     preview_truncated: bool
     * }
     */
    public static function calculate(array $items, float $rollWidth): array
    {
        if ($rollWidth <= 0) {
            throw new InvalidArgumentException('Lebar bahan harus lebih besar dari nol.');
        }

        $normalizedItems = [];
        $remaining = [];
        $totalQty = 0;
        $actualArea = 0.0;

        foreach (array_values($items) as $index => $item) {
            $length = (float) ($item['length'] ?? 0);
            $width = (float) ($item['width'] ?? 0);
            $qty = filter_var($item['qty'] ?? null, FILTER_VALIDATE_INT);

            if (! is_finite($length) || ! is_finite($width) || $length <= 0 || $width <= 0 || $qty === false || $qty < 1) {
                throw new InvalidArgumentException('Setiap ukuran harus memiliki panjang, lebar, dan jumlah pcs yang valid.');
            }

            if ($width > $rollWidth + self::EPSILON) {
                throw new InvalidArgumentException(
                    sprintf(
                        'Lebar produk %.2f cm melebihi lebar bahan %.2f cm.',
                        $width,
                        $rollWidth
                    )
                );
            }

            $normalizedItems[] = [
                'index' => $index,
                'length' => $length,
                'width' => $width,
                'qty' => $qty,
            ];
            $remaining[$index] = $qty;
            $totalQty += $qty;
            $actualArea += $length * $width * $qty;
        }

        if ($normalizedItems === []) {
            throw new InvalidArgumentException('Tambahkan minimal satu ukuran produk.');
        }

        usort($normalizedItems, static function (array $a, array $b): int {
            return ($b['length'] <=> $a['length'])
                ?: ($b['width'] <=> $a['width'])
                ?: ($a['index'] <=> $b['index']);
        });

        $previewRows = [];
        $productionLength = 0.0;
        $maxWidthUsed = 0.0;
        $layoutArea = 0.0;
        $totalRows = 0;

        while (array_sum($remaining) > 0) {
            $usedWidth = 0.0;
            $rowLength = 0.0;
            $rowItems = [];

            foreach ($normalizedItems as $item) {
                $index = $item['index'];
                if ($remaining[$index] < 1) {
                    continue;
                }

                $fitCount = (int) floor(
                    (($rollWidth - $usedWidth) / $item['width']) + self::EPSILON
                );
                $placedCount = min($remaining[$index], max(0, $fitCount));

                if ($placedCount < 1) {
                    continue;
                }

                $rowItems[] = [
                    'index' => $index,
                    'x' => $usedWidth,
                    'length' => $item['length'],
                    'width' => $item['width'],
                    'qty' => $placedCount,
                ];
                $usedWidth += $item['width'] * $placedCount;
                $rowLength = max($rowLength, $item['length']);
                $remaining[$index] -= $placedCount;
            }

            if ($rowItems === []) {
                throw new InvalidArgumentException('Ukuran produk tidak dapat ditata pada lebar bahan yang dipilih.');
            }

            if ($totalRows < self::PREVIEW_ROW_LIMIT) {
                $previewRows[] = [
                    'row' => $totalRows + 1,
                    'start' => $productionLength,
                    'length' => $rowLength,
                    'width_used' => $usedWidth,
                    'items' => $rowItems,
                ];
            }

            $productionLength += $rowLength;
            $maxWidthUsed = max($maxWidthUsed, $usedWidth);
            $layoutArea += ($usedWidth * $rowLength) / 10000;
            $totalRows++;
        }

        return [
            'items' => $normalizedItems,
            'total_qty' => $totalQty,
            'total_rows' => $totalRows,
            'production_length' => $productionLength,
            'max_width_used' => $maxWidthUsed,
            'layout_area' => $layoutArea,
            'actual_area' => $actualArea / 10000,
            'layout_preview' => $previewRows,
            'preview_truncated' => $totalRows > count($previewRows),
        ];
    }
}
