<?php

namespace Tests\Feature;

use App\Http\Controllers\admin\CetakiaQuotationCT;
use App\Services\CetakiaApiService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class A3PlusMultiItemQuotationTest extends TestCase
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

        Schema::create('t_estimations', function (Blueprint $table) {
            $table->id();
            $table->string('estimation_code')->unique();
            $table->string('cetakia_quotation_code')->nullable();
            $table->string('cetakia_quotation_id')->nullable();
            $table->string('estimation_type')->default('a3_plus');
            $table->unsignedBigInteger('location_id')->nullable();
            $table->string('customer_id');
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->string('sales_user_id');
            $table->string('sales_name');
            $table->string('price_type')->default('general');
            $table->string('quotation_date')->nullable();
            $table->string('quotation_expired')->nullable();
            $table->integer('terms')->default(0);
            $table->text('bill_to')->nullable();
            $table->text('ship_to')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->boolean('discount_enabled')->default(false);
            $table->string('discount_type')->default('percent');
            $table->decimal('discount_value', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->boolean('tax_enabled')->default(false);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->decimal('total_hpp', 15, 2)->default(0);
            $table->decimal('total_profit', 15, 2)->default(0);
            $table->decimal('margin_percent', 8, 2)->nullable();
            $table->decimal('markup_percent', 8, 2)->nullable();
            $table->string('status')->default('sent_to_cetakia');
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('t_estimation_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('estimation_id');
            $table->string('item_name');
            $table->string('item_category')->nullable();
            $table->text('description')->nullable();
            $table->decimal('qty', 12, 2);
            $table->string('unit_id')->nullable();
            $table->string('unit_name')->nullable();
            $table->decimal('unit_price', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('hpp_per_unit', 15, 2)->default(0);
            $table->decimal('total_hpp', 15, 2)->default(0);
            $table->decimal('profit', 15, 2)->default(0);
            $table->decimal('margin_percent', 8, 2)->nullable();
            $table->decimal('markup_percent', 8, 2)->nullable();
            $table->text('technical_details')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });

        DB::table('m_locations')->insert(['id' => 1, 'name' => 'Purwakarta']);
    }

    public function test_it_dispatches_multiple_a3plus_items_with_global_discount_and_tax_and_persists_locally(): void
    {
        $lembarUnitId = '019b8a5f-486a-7779-a895-9cbfce459ae8';
        $capturedPayload = null;

        $service = Mockery::mock(CetakiaApiService::class);
        $service->shouldReceive('getProducts')->once()->andReturn([]);
        $service->shouldReceive('getUnits')->once()->andReturn([
            ['id' => $lembarUnitId, 'unit_name' => 'Lembar', 'unit_code' => 'lbr'],
        ]);
        $service->shouldReceive('getSalesUsers')->zeroOrMoreTimes()->andReturn([]);
        $service->shouldReceive('createQuotation')
            ->once()
            ->with(Mockery::on(function (array $payload) use (&$capturedPayload) {
                $capturedPayload = $payload;
                return true;
            }))
            ->andReturn([
                'success' => true,
                'statusCode' => 201,
                'message' => 'Quotation created successfully',
                'data' => [
                    'quotation' => [
                        'id' => 'qt-multi-1',
                        'quotation_code' => 'Q-CD-ZA-261130-0001',
                    ],
                    'items' => [
                        ['id' => 'item-1'],
                        ['id' => 'item-2'],
                    ],
                ],
            ]);

        $payload = [
            'customer_id' => 'cust-1',
            'customer_name' => 'PT Maju Jaya',
            'user_id' => 'sales-1',
            'sales_name' => 'Zaenal Alfian',
            'estimation_type' => 'a3_plus',
            'location_id' => 1,
            'price_type' => 'general',
            'quotation_date' => '2026-11-30',
            'quotation_expired' => '2026-12-30',
            'bill_to' => 'Purwakarta',
            'ship_to' => 'Purwakarta',
            'terms' => 0,
            'sub_total' => 250000.00,
            'discount_enabled' => true,
            'discount_type' => 'percent',
            'discount' => 10,
            'discount_amount' => 25000.00,
            'tax_enabled' => true,
            'tax' => 11,
            'tax_amount' => 24750.00,
            'grand_total' => 249750.00,
            'total_hpp' => 110000.00,
            'total_profit' => 139750.00,
            'margin_percent' => 55.96,
            'markup_percent' => 127.05,
            'items' => [
                [
                    'type' => 'product',
                    'item' => 'Sticker Vinyl Glossy',
                    'category' => 'Digital Print A3+',
                    'material_name' => 'Sticker Vinyl Glossy',
                    'description' => 'Sticker Vinyl Glossy_Full Color_1 Sisi_10 x 10 cm (2 pcs) + 20 x 4 cm (1 pcs)_Imposisi Layout campuran_Die Cut',
                    'qty' => 3,
                    'price' => 50000.00,
                    'unit_id' => $lembarUnitId,
                    'unit_name' => 'Lembar',
                    'unit_code' => 'lbr',
                    'amount' => 150000.00,
                    'hpp_per_unit' => 20000.00,
                    'total_hpp' => 60000.00,
                    'profit' => 90000.00,
                    'technical_details' => [
                        'size_items' => [
                            ['length' => 10, 'width' => 10, 'qty' => 2],
                            ['length' => 20, 'width' => 4, 'qty' => 1],
                        ],
                        'total_sheets' => 3,
                    ],
                ],
                [
                    'type' => 'product',
                    'item' => 'Art Carton 260 gsm',
                    'category' => 'Digital Print A3+',
                    'material_name' => 'Art Carton 260 gsm',
                    'description' => 'Art Carton 260 gsm_Full Color_2 Sisi_9 x 5.5 cm_Imposisi 25 pcs (Normal)_Laminasi Doff 2 Sisi_Potong',
                    'qty' => 4,
                    'price' => 25000.00,
                    'unit_id' => $lembarUnitId,
                    'unit_name' => 'Lembar',
                    'unit_code' => 'lbr',
                    'amount' => 100000.00,
                    'hpp_per_unit' => 12500.00,
                    'total_hpp' => 50000.00,
                    'profit' => 50000.00,
                ],
            ],
        ];

        $request = Request::create('/admin/cetakia/quotations', 'POST', $payload);
        $response = (new CetakiaQuotationCT($service))->store($request);
        $json = $response->getData(true);

        $this->assertSame(201, $response->getStatusCode());
        $this->assertTrue($json['success'] ?? false);
        $this->assertNotNull($capturedPayload);
        $this->assertCount(2, $capturedPayload['items']);
        $this->assertSame(250000.0, $capturedPayload['sub_total']);
        $this->assertSame(25000.0, $capturedPayload['discount_amount']);
        $this->assertSame(24750.0, $capturedPayload['tax_amount']);
        $this->assertSame(249750.0, $capturedPayload['grand_total']);

        $this->assertSame(1, DB::table('t_estimations')->count());
        $this->assertSame(2, DB::table('t_estimation_items')->count());
        $savedItems = DB::table('t_estimation_items')->orderBy('id')->get();
        $this->assertSame('Sticker Vinyl Glossy', $savedItems[0]->item_name);
        $this->assertSame('Art Carton 260 gsm', $savedItems[1]->item_name);
        $this->assertSame(
            [
                ['length' => 10, 'width' => 10, 'qty' => 2],
                ['length' => 20, 'width' => 4, 'qty' => 1],
            ],
            json_decode($savedItems[0]->technical_details, true)['size_items']
        );
    }

    public function test_it_resolves_normalized_cetakia_product_ids_and_replaces_stale_cross_env_ids(): void
    {
        $lembarUnitId = '019b8a5f-486a-7779-a895-9cbfce459ae8';
        $capturedPayload = null;

        $service = Mockery::mock(CetakiaApiService::class);
        $service->shouldReceive('getProducts')->once()->andReturn([
            ['id' => 'prod-random-123', 'product_name' => '123', 'unit_id' => $lembarUnitId],
            ['id' => 'prod-ac-260', 'product_name' => 'A3+ Art Carton 260gsm', 'unit_id' => $lembarUnitId],
            ['id' => 'prod-bp-70', 'product_name' => 'Book Paper 70 Gsm', 'unit_id' => $lembarUnitId],
        ]);
        $service->shouldReceive('getUnits')->once()->andReturn([
            ['id' => $lembarUnitId, 'unit_name' => 'Lembar', 'unit_code' => 'lbr'],
        ]);
        $service->shouldReceive('getSalesUsers')->zeroOrMoreTimes()->andReturn([]);
        $service->shouldReceive('createQuotation')
            ->once()
            ->with(Mockery::on(function (array $payload) use (&$capturedPayload) {
                $capturedPayload = $payload;
                return true;
            }))
            ->andReturn([
                'success' => true,
                'statusCode' => 201,
                'data' => [
                    'quotation' => ['id' => 'qt-prod-1', 'quotation_code' => 'GRAS2612019999'],
                ],
            ]);

        $payload = [
            'customer_id' => 'cust-1',
            'customer_name' => 'PT Maju Jaya',
            'user_id' => 'sales-1',
            'sales_name' => 'Zaenal Alfian',
            'quotation_date' => '2026-12-01',
            'bill_to' => 'Purwakarta',
            'ship_to' => 'Purwakarta',
            'sub_total' => 80000.00,
            'grand_total' => 80000.00,
            'items' => [
                [
                    'type' => 'product',
                    'product_id' => '019ff93e-3c29-74df-a370-dc4b66d84913', // Dev UUID invalid di Prod
                    'item' => 'Art Carton 260 gsm',
                    'material_name' => 'Art Carton 260 gsm',
                    'qty' => 4,
                    'price' => 10000.00,
                    'amount' => 40000.00,
                ],
                [
                    'type' => 'product',
                    'item' => 'Pindo Putih',
                    'material_name' => 'Pindo Putih',
                    'qty' => 5,
                    'price' => 8000.00,
                    'amount' => 40000.00,
                ],
            ],
        ];

        $response = (new CetakiaQuotationCT($service))->store(
            Request::create('/admin/cetakia/quotations', 'POST', $payload)
        );

        $this->assertSame(201, $response->getStatusCode());
        $this->assertSame('prod-ac-260', $capturedPayload['items'][0]['product_id']);
        $this->assertSame('prod-ac-260', $capturedPayload['items'][1]['product_id']);
    }

    public function test_cetakia_get_products_paginates_and_does_not_cache_empty_errors(): void
    {
        Cache::flush();
        config()->set('services.cetakia.base_url', 'https://api.cetakia.test');
        config()->set('services.cetakia.api_key', 'test-key');

        $callCount = 0;
        Http::fake([
            'https://api.cetakia.test/products/list*' => function ($request) use (&$callCount) {
                $callCount++;
                if ($callCount === 1) {
                    return Http::response(['message' => 'Unauthorized'], 401);
                }

                $query = [];
                parse_str(parse_url($request->url(), PHP_URL_QUERY) ?? '', $query);
                if ((int) ($query['page'] ?? 1) === 1) {
                    return Http::response([
                        'data' => [['id' => 'p1', 'product_name' => 'A3+ Art Carton 260gsm']],
                        'pagination' => ['hasNext' => true],
                    ], 200);
                }

                return Http::response([
                    'data' => [['id' => 'p2', 'product_name' => 'Sticker Chromo A3+']],
                    'pagination' => ['hasNext' => false],
                ], 200);
            },
        ]);

        $svc = new CetakiaApiService();

        // Panggilan pertama gagal (401) -> tidak boleh meng-cache array kosong
        $this->assertSame([], $svc->getProducts());

        // Panggilan kedua sukses mengambil page 1 & page 2, lalu ter-cache
        $products = $svc->getProducts();
        $this->assertCount(2, $products);
        $this->assertSame('p1', $products[0]['id']);
        $this->assertSame('p2', $products[1]['id']);

        // Panggilan ketiga membaca cache tanpa HTTP request baru
        $cachedProducts = $svc->getProducts();
        $this->assertCount(2, $cachedProducts);
        Http::assertSentCount(3);
    }
}
