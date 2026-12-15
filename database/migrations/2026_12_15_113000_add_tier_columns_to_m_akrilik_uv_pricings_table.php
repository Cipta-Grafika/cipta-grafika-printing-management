<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('m_akrilik_uv_pricings')) {
            Schema::table('m_akrilik_uv_pricings', function (Blueprint $table) {
                if (!Schema::hasColumn('m_akrilik_uv_pricings', 'material_type')) {
                    $table->string('material_type', 40)->default('akrilik')->after('spec_label');
                }
                if (!Schema::hasColumn('m_akrilik_uv_pricings', 'tier_label')) {
                    $table->string('tier_label', 60)->nullable()->after('thickness');
                }
                if (!Schema::hasColumn('m_akrilik_uv_pricings', 'min_qty')) {
                    $table->integer('min_qty')->default(1)->after('min_order_qty');
                }
                if (!Schema::hasColumn('m_akrilik_uv_pricings', 'max_qty')) {
                    $table->integer('max_qty')->nullable()->after('min_qty');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('m_akrilik_uv_pricings')) {
            Schema::table('m_akrilik_uv_pricings', function (Blueprint $table) {
                foreach (['material_type', 'tier_label', 'min_qty', 'max_qty'] as $col) {
                    if (Schema::hasColumn('m_akrilik_uv_pricings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
