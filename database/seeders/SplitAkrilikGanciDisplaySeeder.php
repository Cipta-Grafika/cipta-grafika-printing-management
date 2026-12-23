<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SplitAkrilikGanciDisplaySeeder extends Seeder
{
    /**
     * Memisahkan produk display gabungan "Akrilik UV & Gantungan Kunci Custom"
     * menjadi 2 produk terpisah ("Akrilik UV" & "Gantungan Kunci Custom")
     * secara aman, idempoten, tanpa duplikasi, dan tanpa merusak data master lain.
     */
    public function run(): void
    {
        $now = now();

        DB::transaction(function () use ($now) {
            $category = DB::table('m_categories')
                ->whereRaw('LOWER(name) LIKE ?', ['%display%'])
                ->orWhereRaw('LOWER(name) LIKE ?', ['%merchandise%'])
                ->first() ?? DB::table('m_categories')->first();

            $defaultCategoryId = $category ? (int) $category->id : 236;

            $engine = DB::table('m_engines')
                ->whereRaw('LOWER(name) LIKE ?', ['%digital%'])
                ->first() ?? DB::table('m_engines')->first();

            $location = DB::table('m_locations')->first();

            $legacyRow = DB::table('m_display_products')
                ->where(function ($q) {
                    $q->whereRaw('LOWER(display_name) = ?', ['akrilik uv & gantungan kunci custom'])
                        ->orWhereRaw('LOWER(display_name) = ?', ['merchandise akrilik uv custom (2 muka)']);
                })
                ->orderBy('id')
                ->first();

            $akrilikRow = DB::table('m_display_products')
                ->whereRaw('LOWER(display_name) = ?', ['akrilik uv'])
                ->first();

            // 1. Pastikan produk "Akrilik UV" tersedia (reuse legacyRow agar ID/gambar tetap terjaga)
            if (!$akrilikRow && $legacyRow) {
                DB::table('m_display_products')
                    ->where('id', $legacyRow->id)
                    ->update([
                        'display_name' => 'Akrilik UV',
                        'status'       => 'Active',
                        'updated_by'   => 'Administrator',
                        'updated_at'   => $now,
                    ]);

                $akrilikRow = DB::table('m_display_products')->where('id', $legacyRow->id)->first();
                $this->command?->info("✓ Produk lama (ID: {$legacyRow->id}) diperbarui menjadi 'Akrilik UV'.");
            } elseif (!$akrilikRow) {
                $akrilikId = DB::table('m_display_products')->insertGetId([
                    'display_name' => 'Akrilik UV',
                    'length'       => 7.00,
                    'width'        => 5.00,
                    'package_qty'  => 1,
                    'package_unit' => 'Pcs',
                    'category_id'  => $defaultCategoryId,
                    'status'       => 'Active',
                    'created_by'   => 'Administrator',
                    'created_at'   => $now,
                    'updated_by'   => 'Administrator',
                    'updated_at'   => $now,
                ]);

                DB::table('m_display_product_images')->insert([
                    'display_product_id' => $akrilikId,
                    'image_path'         => 'images/display/display_akrilik_uv_01.webp',
                    'image_name'         => 'display_akrilik_uv_01.webp',
                    'is_primary'         => 1,
                    'created_by'         => 'Administrator',
                    'created_at'         => $now,
                    'updated_by'         => 'Administrator',
                    'updated_at'         => $now,
                ]);

                if ($engine && $location) {
                    DB::table('m_display_product_configurations')->insert([
                        'display_product_id' => $akrilikId,
                        'engine_id'          => $engine->id,
                        'location_id'        => $location->id,
                        'sheet_qty'          => 1,
                        'cost_rangka'        => 0.00,
                        'cost_finishing'     => 0.00,
                        'total_cost'         => 0.00,
                        'created_by'         => 'Administrator',
                        'created_at'         => $now,
                        'updated_by'         => 'Administrator',
                        'updated_at'         => $now,
                    ]);
                }

                $akrilikRow = DB::table('m_display_products')->where('id', $akrilikId)->first();
                $this->command?->info("✓ Produk baru 'Akrilik UV' (ID: {$akrilikId}) berhasil dibuat.");
            } else {
                $this->command?->info("• Produk 'Akrilik UV' sudah ada (ID: {$akrilikRow->id}), dilewati.");
            }

            // 2. Pastikan produk "Gantungan Kunci Custom" tersedia tanpa duplikasi
            $ganciRow = DB::table('m_display_products')
                ->whereRaw('LOWER(display_name) = ?', ['gantungan kunci custom'])
                ->first();

            if (!$ganciRow) {
                $ganciId = DB::table('m_display_products')->insertGetId([
                    'display_name' => 'Gantungan Kunci Custom',
                    'length'       => $akrilikRow->length ?? 7.00,
                    'width'        => $akrilikRow->width ?? 5.00,
                    'package_qty'  => $akrilikRow->package_qty ?? 1,
                    'package_unit' => $akrilikRow->package_unit ?? 'Pcs',
                    'category_id'  => $akrilikRow->category_id ?? $defaultCategoryId,
                    'status'       => 'Active',
                    'created_by'   => 'Administrator',
                    'created_at'   => $now,
                    'updated_by'   => 'Administrator',
                    'updated_at'   => $now,
                ]);

                // Salin gambar dari Akrilik UV jika ada, jika tidak pakai default
                $sourceImages = DB::table('m_display_product_images')
                    ->where('display_product_id', $akrilikRow->id)
                    ->get();

                if ($sourceImages->isNotEmpty()) {
                    foreach ($sourceImages as $img) {
                        DB::table('m_display_product_images')->insert([
                            'display_product_id' => $ganciId,
                            'image_path'         => $img->image_path,
                            'image_name'         => $img->image_name,
                            'is_primary'         => $img->is_primary,
                            'created_by'         => 'Administrator',
                            'created_at'         => $now,
                            'updated_by'         => 'Administrator',
                            'updated_at'         => $now,
                        ]);
                    }
                } else {
                    DB::table('m_display_product_images')->insert([
                        'display_product_id' => $ganciId,
                        'image_path'         => 'images/display/display_akrilik_uv_01.webp',
                        'image_name'         => 'display_akrilik_uv_01.webp',
                        'is_primary'         => 1,
                        'created_by'         => 'Administrator',
                        'created_at'         => $now,
                        'updated_by'         => 'Administrator',
                        'updated_at'         => $now,
                    ]);
                }

                $sourceConfig = DB::table('m_display_product_configurations')
                    ->where('display_product_id', $akrilikRow->id)
                    ->first();

                if ($sourceConfig) {
                    DB::table('m_display_product_configurations')->insert([
                        'display_product_id' => $ganciId,
                        'engine_id'          => $sourceConfig->engine_id,
                        'location_id'        => $sourceConfig->location_id,
                        'sheet_qty'          => $sourceConfig->sheet_qty ?? 1,
                        'cost_rangka'        => $sourceConfig->cost_rangka ?? 0.00,
                        'cost_finishing'     => $sourceConfig->cost_finishing ?? 0.00,
                        'total_cost'         => $sourceConfig->total_cost ?? 0.00,
                        'created_by'         => 'Administrator',
                        'created_at'         => $now,
                        'updated_by'         => 'Administrator',
                        'updated_at'         => $now,
                    ]);
                } elseif ($engine && $location) {
                    DB::table('m_display_product_configurations')->insert([
                        'display_product_id' => $ganciId,
                        'engine_id'          => $engine->id,
                        'location_id'        => $location->id,
                        'sheet_qty'          => 1,
                        'cost_rangka'        => 0.00,
                        'cost_finishing'     => 0.00,
                        'total_cost'         => 0.00,
                        'created_by'         => 'Administrator',
                        'created_at'         => $now,
                        'updated_by'         => 'Administrator',
                        'updated_at'         => $now,
                    ]);
                }

                $this->command?->info("✓ Produk baru 'Gantungan Kunci Custom' (ID: {$ganciId}) berhasil dibuat.");
            } else {
                $this->command?->info("• Produk 'Gantungan Kunci Custom' sudah ada (ID: {$ganciRow->id}), dilewati.");
            }
        });
    }
}
