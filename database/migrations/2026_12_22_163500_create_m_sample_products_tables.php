<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('m_sample_products')) {
            Schema::create('m_sample_products', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('engine_id');
                $table->foreign('engine_id')->references('id')->on('m_engines')->onDelete('cascade')->onUpdate('cascade');
                $table->string('title');
                $table->boolean('disable_cutting')->default(false);
                $table->string('status', 20)->default('Active');
                $table->string('created_by')->default('System');
                $table->string('updated_by')->default('System');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('m_sample_product_categories')) {
            Schema::create('m_sample_product_categories', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sample_product_id');
                $table->foreign('sample_product_id')->references('id')->on('m_sample_products')->onDelete('cascade')->onUpdate('cascade');
                $table->unsignedBigInteger('category_id');
                $table->foreign('category_id')->references('id')->on('m_categories')->onDelete('cascade')->onUpdate('cascade');
                $table->timestamps();

                $table->unique(['sample_product_id', 'category_id'], 'm_sample_prod_cat_unique');
            });
        }

        if (Schema::hasTable('m_sample_galleries')) {
            Schema::table('m_sample_galleries', function (Blueprint $table) {
                if (!Schema::hasColumn('m_sample_galleries', 'sample_product_id')) {
                    $table->unsignedBigInteger('sample_product_id')->nullable()->after('id');
                    $table->foreign('sample_product_id')->references('id')->on('m_sample_products')->onDelete('cascade')->onUpdate('cascade');
                }
            });

            // Drop old unique index on (engine_id, category_id, image_hash) so multiple custom products can share a category
            try {
                DB::statement('ALTER TABLE m_sample_galleries DROP CONSTRAINT IF EXISTS m_sample_galleries_engine_category_hash_unique');
                DB::statement('DROP INDEX IF EXISTS m_sample_galleries_engine_category_hash_unique');
            } catch (\Throwable $e) {
                // Ignore if already dropped
            }

            // Backfill existing gallery groups into m_sample_products
            $groups = DB::table('m_sample_galleries as g')
                ->join('m_categories as c', 'c.id', '=', 'g.category_id')
                ->whereNull('g.sample_product_id')
                ->select(
                    'g.engine_id',
                    'g.category_id',
                    'c.name as category_name',
                    DB::raw('MAX(g.title_alias) as title_alias')
                )
                ->groupBy('g.engine_id', 'g.category_id', 'c.name')
                ->get();

            foreach ($groups as $grp) {
                $title = !empty(trim((string) $grp->title_alias))
                    ? trim((string) $grp->title_alias)
                    : $grp->category_name;

                $existingProd = DB::table('m_sample_products')
                    ->where('engine_id', $grp->engine_id)
                    ->whereRaw('LOWER(TRIM(title)) = ?', [strtolower(trim($title))])
                    ->first();

                if ($existingProd) {
                    $spId = $existingProd->id;
                } else {
                    $spId = DB::table('m_sample_products')->insertGetId([
                        'engine_id'       => $grp->engine_id,
                        'title'           => $title,
                        'disable_cutting' => false,
                        'status'          => 'Active',
                        'created_by'      => 'Migration',
                        'updated_by'      => 'Migration',
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ]);
                }

                DB::table('m_sample_product_categories')->updateOrInsert(
                    [
                        'sample_product_id' => $spId,
                        'category_id'       => $grp->category_id,
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                DB::table('m_sample_galleries')
                    ->where('engine_id', $grp->engine_id)
                    ->where('category_id', $grp->category_id)
                    ->whereNull('sample_product_id')
                    ->update(['sample_product_id' => $spId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('m_sample_galleries') && Schema::hasColumn('m_sample_galleries', 'sample_product_id')) {
            Schema::table('m_sample_galleries', function (Blueprint $table) {
                $table->dropForeign(['sample_product_id']);
                $table->dropColumn('sample_product_id');
            });
        }
        Schema::dropIfExists('m_sample_product_categories');
        Schema::dropIfExists('m_sample_products');
    }
};
