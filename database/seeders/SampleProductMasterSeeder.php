<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SampleProductMasterSeeder extends Seeder
{
    public function run(): void
    {
        $a3Engine = DB::table('m_engines')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['digital print a3+'])
            ->first();

        if (!$a3Engine) {
            return;
        }

        $categories = DB::table('m_categories')->get();
        $findCategoryId = function (array $keywords) use ($categories): ?int {
            foreach ($keywords as $kw) {
                $kwLower = strtolower(trim($kw));
                foreach ($categories as $cat) {
                    $cName = strtolower(trim($cat->name));
                    if ($cName === $kwLower || str_contains($cName, $kwLower)) {
                        return (int) $cat->id;
                    }
                }
            }
            return null;
        };

        $artCartonId = $findCategoryId(['art carton', 'art paper']);
        $photoKnId   = $findCategoryId(['photo & kn', 'photo']);
        $fancyId     = $findCategoryId(['fancy paper', 'fancy']);
        $bwId        = $findCategoryId(['bw']);

        $specs = [
            [
                'old_titles'      => ['Map Folder Dokumen & Cover Jilid Buku'],
                'title'           => 'Map Folder',
                'category_ids'    => array_values(array_filter([$artCartonId])),
                'disable_cutting' => false,
            ],
            [
                'old_titles'      => ['Cetak Poster & Lembar Menu Resto (A3+)'],
                'title'           => 'Cetak Poster',
                'category_ids'    => array_values(array_filter([$artCartonId])),
                'disable_cutting' => false,
            ],
            [
                'old_titles'      => [],
                'title'           => 'Menu Resto',
                'category_ids'    => array_values(array_filter([$artCartonId])),
                'disable_cutting' => false,
            ],
            [
                'old_titles'      => ['Cetak Foto Studio HD & Kartu Nama'],
                'title'           => 'Cetak Foto Studio HD',
                'category_ids'    => array_values(array_filter([$photoKnId, $artCartonId])),
                'disable_cutting' => false,
            ],
            [
                'old_titles'      => [],
                'title'           => 'Kartu Nama',
                'category_ids'    => array_values(array_filter([$artCartonId, $fancyId, $photoKnId])),
                'disable_cutting' => false,
            ],
            [
                'old_titles'      => [],
                'title'           => 'Print Dokumen, Makalah & Buku Skripsi (BW)',
                'category_ids'    => array_values(array_filter([$bwId, $artCartonId])),
                'disable_cutting' => true,
            ],
        ];

        foreach ($specs as $spec) {
            if (empty($spec['category_ids'])) {
                continue;
            }

            // Try matching existing product by new title first, then legacy old_titles
            $product = DB::table('m_sample_products')
                ->where('engine_id', $a3Engine->id)
                ->whereRaw('LOWER(TRIM(title)) = ?', [strtolower($spec['title'])])
                ->first();

            if (!$product && !empty($spec['old_titles'])) {
                foreach ($spec['old_titles'] as $oldTitle) {
                    $product = DB::table('m_sample_products')
                        ->where('engine_id', $a3Engine->id)
                        ->whereRaw('LOWER(TRIM(title)) = ?', [strtolower($oldTitle)])
                        ->first();
                    if ($product) {
                        break;
                    }
                }
            }

            if ($product) {
                $spId = (int) $product->id;
                DB::table('m_sample_products')
                    ->where('id', $spId)
                    ->update([
                        'title'           => $spec['title'],
                        'disable_cutting' => $spec['disable_cutting'],
                        'status'          => 'Active',
                        'updated_by'      => 'Seeder',
                        'updated_at'      => now(),
                    ]);
            } else {
                $spId = DB::table('m_sample_products')->insertGetId([
                    'engine_id'       => $a3Engine->id,
                    'title'           => $spec['title'],
                    'disable_cutting' => $spec['disable_cutting'],
                    'status'          => 'Active',
                    'created_by'      => 'Seeder',
                    'updated_by'      => 'Seeder',
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]);
            }

            // Sync categories cleanly
            DB::table('m_sample_product_categories')
                ->where('sample_product_id', $spId)
                ->delete();

            foreach ($spec['category_ids'] as $catId) {
                DB::table('m_sample_product_categories')->insert([
                    'sample_product_id' => $spId,
                    'category_id'       => $catId,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }
        }
    }
}
