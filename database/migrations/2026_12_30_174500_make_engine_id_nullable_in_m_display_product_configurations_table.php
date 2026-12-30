<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jadikan engine_id nullable pada m_display_product_configurations
     * dan kosongkan engine_id untuk produk non-mesin (Kalender, Offset, Merchandise).
     */
    public function up(): void
    {
        Schema::table('m_display_product_configurations', function (Blueprint $table) {
            $table->unsignedBigInteger('engine_id')->nullable()->change();
        });

        $nonMachineKeywords = [
            'kalender',
            'brosur',
            'flyer',
            'lanyard',
            'papan nama',
            'name tag',
            'plakat',
            'nota',
            'mug',
            'pvc',
            'kta',
            'akrilik',
            'gantungan kunci',
        ];

        $nonMachineProductIds = DB::table('m_display_products')
            ->where(function ($query) use ($nonMachineKeywords) {
                foreach ($nonMachineKeywords as $keyword) {
                    $query->orWhereRaw('LOWER(display_name) LIKE ?', ['%' . $keyword . '%']);
                }
            })
            ->pluck('id');

        if ($nonMachineProductIds->isNotEmpty()) {
            DB::table('m_display_product_configurations')
                ->whereIn('display_product_id', $nonMachineProductIds->all())
                ->update([
                    'engine_id' => null,
                    'updated_at' => now(),
                ]);
        }
    }

    /**
     * Kembalikan engine_id menjadi NOT NULL secara aman.
     */
    public function down(): void
    {
        $fallbackEngineId = DB::table('m_engines')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['digital print a3+'])
            ->value('id')
            ?? DB::table('m_engines')->orderBy('id')->value('id');

        if ($fallbackEngineId !== null) {
            DB::table('m_display_product_configurations')
                ->whereNull('engine_id')
                ->update([
                    'engine_id' => $fallbackEngineId,
                    'updated_at' => now(),
                ]);
        }

        Schema::table('m_display_product_configurations', function (Blueprint $table) {
            $table->unsignedBigInteger('engine_id')->nullable(false)->change();
        });
    }
};
