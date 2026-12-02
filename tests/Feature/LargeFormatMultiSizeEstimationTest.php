<?php

namespace Tests\Feature;

use App\Http\Controllers\admin\EstimationCT;
use App\Services\CetakiaApiService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class LargeFormatMultiSizeEstimationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'database.connections.sqlite.url' => null,
        ]);
        DB::purge('sqlite');

        Schema::create('m_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('m_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('m_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->string('material_name');
        });
        Schema::create('m_material_sizes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('material_id');
            $table->decimal('width', 8, 2);
        });
        Schema::create('m_engines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status');
            $table->decimal('minimum_charge', 8, 2)->default(0);
        });
        Schema::create('m_production_costs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('engine_id');
        });
        Schema::create('m_production_cost_locations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('production_cost_id');
            $table->unsignedBigInteger('location_id');
        });
        Schema::create('m_production_cost_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('production_cost_id');
            $table->unsignedBigInteger('material_id');
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->decimal('price_per_meter', 12, 2)->default(0);
            $table->decimal('production_cost', 12, 2)->default(0);
            $table->decimal('finishing_cost', 12, 2)->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->decimal('general_price', 12, 2)->default(0);
            $table->decimal('division_price', 12, 2)->default(0);
            $table->decimal('plain_price', 12, 2)->default(0);
            $table->decimal('vendor_price', 12, 2)->default(0);
        });
        Schema::create('m_production_cost_detail_widths', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('production_cost_detail_id');
            $table->unsignedBigInteger('material_size_id');
        });

        DB::table('m_locations')->insert(['id' => 1, 'name' => 'Purwakarta']);
        DB::table('m_categories')->insert(['id' => 1, 'name' => 'Indoor']);
        DB::table('m_materials')->insert(['id' => 1, 'category_id' => 1, 'material_name' => 'Vinyl']);
        DB::table('m_material_sizes')->insert(['id' => 1, 'material_id' => 1, 'width' => 100]);
        DB::table('m_engines')->insert([
            'id' => 1,
            'name' => 'Large Format',
            'status' => 'Active',
            'minimum_charge' => 0.5,
        ]);
        DB::table('m_production_costs')->insert(['id' => 1, 'engine_id' => 1]);
        DB::table('m_production_cost_locations')->insert([
            'production_cost_id' => 1,
            'location_id' => 1,
        ]);
        DB::table('m_production_cost_details')->insert([
            'id' => 1,
            'production_cost_id' => 1,
            'material_id' => 1,
            'general_price' => 10000,
            'division_price' => 8000,
            'plain_price' => 7000,
            'total_cost' => 5000,
        ]);
        DB::table('m_production_cost_detail_widths')->insert([
            'production_cost_detail_id' => 1,
            'material_size_id' => 1,
        ]);
    }

    private function basePayload(): array
    {
        return [
            'location_id' => 1,
            'category_id' => 1,
            'material_id' => 1,
            'price_type' => 'general',
            'qty' => 1,
            'length' => 100,
            'width' => 50,
            'material_size_id' => 1,
            'discount_type' => 'none',
            'discount_value' => 0,
        ];
    }

    private function calculate(array $payload): array
    {
        $controller = new EstimationCT(Mockery::mock(CetakiaApiService::class));
        $response = $controller->storeLF(
            Request::create('/admin/estimation/create-lf', 'POST', $payload)
        );

        $this->assertSame(200, $response->getStatusCode());
        $json = $response->getData(true);
        $this->assertTrue($json['success'] ?? false, $json['message'] ?? 'Large Format calculation failed.');

        return $json['data'];
    }

    public function test_mixed_sizes_share_roll_width_and_keep_one_group_minimum_charge(): void
    {
        $payload = $this->basePayload();
        $payload['size_items'] = [
            ['length' => 200, 'width' => 60, 'qty' => 2],
            ['length' => 150, 'width' => 40, 'qty' => 2],
        ];

        $data = $this->calculate($payload);

        $this->assertSame(4, $data['qty']);
        $this->assertSame(2, $data['total_rows']);
        $this->assertEquals(400.0, $data['production_length']);
        $this->assertEquals(100.0, $data['production_width']);
        $this->assertEquals(4.0, $data['production_area']);
        $this->assertEquals(4.0, $data['billing_area']);
        $this->assertEquals(40000.0, $data['material_subtotal']);
        $this->assertEquals(20000.0, $data['material_total_hpp']);
        $this->assertCount(2, $data['size_items']);
        $this->assertCount(2, $data['layout_preview']);
    }

    public function test_single_size_retains_existing_purwakarta_area_and_price_calculation(): void
    {
        $payload = $this->basePayload();
        $payload['length'] = 200;
        $payload['width'] = 40;
        $payload['qty'] = 5;

        $data = $this->calculate($payload);

        $this->assertSame(3, $data['total_rows']);
        $this->assertEquals(600.0, $data['production_length']);
        $this->assertEquals(80.0, $data['production_width']);
        $this->assertEquals(4.8, $data['production_area']);
        $this->assertEquals(48000.0, $data['material_subtotal']);
        $this->assertSame([
            'length' => 200,
            'width' => 40,
            'qty' => 5,
        ], $data['size_items'][0]);
    }
}
