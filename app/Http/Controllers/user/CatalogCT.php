<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\admin\CetakiaQuotationCT;
use App\Http\Controllers\admin\EstimationCT;
use App\Http\Controllers\Controller;
use App\Services\CetakiaApiService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CatalogCT extends Controller
{
    public function index()
    {
        return view('user.index', [
            'products' => $this->landingProducts(),
        ]);
    }

    public function data()
    {
        return response()->json([
            'success' => true,
            'data'    => $this->landingProducts(),
        ]);
    }

    private function landingProducts()
    {
        $limit = 12;

        /*
    |--------------------------------------------------------------------------
    | 1. PRODUK DISPLAY
    |--------------------------------------------------------------------------
    */

        $displayCover = DB::table('m_display_product_images as i')
            ->select('i.id')
            ->whereColumn('i.display_product_id', 'p.id')
            ->orderByDesc('i.is_primary')
            ->orderBy('i.id')
            ->limit(1);

        $displayRows = DB::table('m_display_products as p')
            ->join('m_categories as c', 'c.id', '=', 'p.category_id')
            ->leftJoin(
                'm_display_product_configurations as pc',
                'pc.display_product_id',
                '=',
                'p.id'
            )
            ->leftJoin(
                'm_engines as e',
                'e.id',
                '=',
                'pc.engine_id'
            )
            ->where('p.status', 'Active')
            ->select(
                'p.id',
                'p.display_name',
                'p.length',
                'p.width',
                'p.package_qty',
                'p.package_unit',
                'c.name as category_name',
                'e.name as engine_name'
            )
            ->selectSub($displayCover, 'cover_image_id')
            ->orderBy('p.display_name', 'asc')
            ->orderBy('p.id', 'asc')
            ->limit($limit)
            ->get();

        $displayItems = $displayRows->flatMap(function ($row) {
            $length = (float) $row->length;
            $width = (float) $row->width;
            $desc = $row->category_name;
            if (!empty($row->package_qty) && !empty($row->package_unit)) {
                $desc .= ' · ' . (int) $row->package_qty . ' pcs/' . $row->package_unit;
            } elseif ($width > 0 && $length > 0) {
                $desc .= ' · Ukuran ' . $width . ' × ' . $length;
            }

            $nameLower = strtolower($row->display_name);
            $isMerchandise = str_contains($nameLower, 'lanyard') ||
                str_contains($nameLower, 'papan nama') ||
                str_contains($nameLower, 'name tag') ||
                str_contains($nameLower, 'plakat') ||
                str_contains($nameLower, 'nota') ||
                str_contains($nameLower, 'mug') ||
                str_contains($nameLower, 'pvc') ||
                str_contains($nameLower, 'kta') ||
                str_contains($nameLower, 'akrilik') ||
                str_contains($nameLower, 'gantungan kunci') ||
                str_contains($nameLower, 'merchandise') ||
                str_contains($nameLower, 'souvenir');

            $coverUrl = $row->cover_image_id
                ? route('user_display_image', $row->cover_image_id)
                : null;

            if (str_contains($nameLower, 'akrilik') && str_contains($nameLower, 'gantungan')) {
                return [
                    [
                        'type'          => 'souvenir',
                        'is_merchandise'=> true,
                        'id'            => (int) $row->id,
                        'title'         => 'Akrilik UV',
                        'category_name' => 'Souvenir',
                        'engine_name'   => 'Souvenir',
                        'starting_price'=> $this->resolveValidStartingPrice('Akrilik UV'),
                        'length'        => $length,
                        'width'         => $width,
                        'desc'          => 'Souvenir · Standee & Cetak Akrilik UV',
                        'cover_url'     => $coverUrl,
                        'url'           => route('user_product_details', [
                            'type'          => 'display',
                            'id'            => (int) $row->id,
                            'variant_group' => 'akrilik',
                        ]),
                    ],
                    [
                        'type'          => 'souvenir',
                        'is_merchandise'=> true,
                        'id'            => (int) $row->id,
                        'title'         => 'Gantungan Kunci Custom',
                        'category_name' => 'Souvenir',
                        'engine_name'   => 'Souvenir',
                        'starting_price'=> $this->resolveValidStartingPrice('Gantungan Kunci Custom'),
                        'length'        => $length,
                        'width'         => $width,
                        'desc'          => 'Souvenir · Acrylic 1/2 Muka & Plastik',
                        'cover_url'     => $coverUrl,
                        'url'           => route('user_product_details', [
                            'type'          => 'display',
                            'id'            => (int) $row->id,
                            'variant_group' => 'ganci',
                        ]),
                    ],
                ];
            }

            return [[
                'type'          => $isMerchandise ? 'souvenir' : 'display',
                'is_merchandise'=> $isMerchandise,
                'id'            => (int) $row->id,
                'title'         => $row->display_name,
                'category_name' => $isMerchandise ? 'Souvenir' : $row->category_name,
                'engine_name'   => $isMerchandise ? 'Souvenir' : $row->engine_name,
                'starting_price'=> $this->resolveValidStartingPrice((string) $row->display_name),
                'length'        => $length,
                'width'         => $width,
                'desc'          => $desc,
                'cover_url'     => $coverUrl,
                'url'           => route('user_product_details', [
                    'type' => 'display',
                    'id'   => (int) $row->id,
                ]),
            ]];
        });

        /*
    |--------------------------------------------------------------------------
    | 2. KATEGORI DARI GALERI SAMPEL
    |--------------------------------------------------------------------------
    */

        $galleryCover = DB::table('m_sample_galleries as g2')
            ->select('g2.id')
            ->whereColumn('g2.sample_product_id', 'sp.id')
            ->orderByDesc('g2.is_primary')
            ->orderBy('g2.sort_order')
            ->orderBy('g2.id')
            ->limit(1);

        $galleryRows = DB::table('m_sample_products as sp')
            ->join('m_engines as e', 'e.id', '=', 'sp.engine_id')
            ->where('e.status', 'Active')
            ->where('sp.status', 'Active')
            ->select(
                'sp.id as sample_product_id',
                'sp.engine_id',
                'sp.title as title_alias',
                'e.name as engine_name'
            )
            ->selectSub($galleryCover, 'cover_image_id')
            ->orderBy('sp.title', 'asc')
            ->orderBy('e.name', 'asc')
            ->limit($limit)
            ->get();

        $spIds = $galleryRows->pluck('sample_product_id')->all();
        $spCats = !empty($spIds)
            ? DB::table('m_sample_product_categories as spc')
                ->join('m_categories as c', 'c.id', '=', 'spc.category_id')
                ->whereIn('spc.sample_product_id', $spIds)
                ->orderBy('spc.id')
                ->select('spc.sample_product_id', 'c.id as category_id', 'c.name as category_name')
                ->get()
                ->groupBy('sample_product_id')
            : collect();

        $galleryItems = $galleryRows->map(function ($row) use ($spCats) {
            $cats = $spCats->get($row->sample_product_id, collect());
            $firstCat = $cats->first();
            $catNames = $cats->pluck('category_name')->values()->all();
            $categoryId = $firstCat ? (int) $firstCat->category_id : 0;
            $categoryLabel = !empty($catNames) ? implode(', ', $catNames) : 'Custom';
            $displayTitle = trim((string) $row->title_alias) ?: $categoryLabel;

            $coverId = $row->cover_image_id;
            if (!$coverId && !empty($cats)) {
                $coverId = DB::table('m_sample_galleries')
                    ->where('engine_id', $row->engine_id)
                    ->whereIn('category_id', $cats->pluck('category_id')->all())
                    ->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->value('id');
            }

            return [
                'type'              => 'gallery',
                'id'                => (int) $row->sample_product_id,
                'sample_product_id' => (int) $row->sample_product_id,
                'engine_id'         => (int) $row->engine_id,
                'title'             => $displayTitle,
                'title_alias'       => $row->title_alias,
                'category_name'     => $categoryLabel,
                'engine_name'       => $row->engine_name,
                'length'            => null,
                'width'             => null,
                'desc'              => 'Contoh hasil cetak ' . $displayTitle .
                    ' dengan ' . $row->engine_name . '.',
                'cover_url'         => $coverId
                    ? route('user_gallery_image', $coverId)
                    : null,
                'url'               => route('user_product_details', array_filter([
                    'type'              => 'gallery',
                    'sample_product_id' => (int) $row->sample_product_id,
                    'engine_id'         => (int) $row->engine_id,
                    'category_id'       => $categoryId ?: null,
                ])),
            ];
        });

        /*
    |--------------------------------------------------------------------------
    | 3. GABUNGKAN, URUTKAN A-Z, BATASI JUMLAH
    |--------------------------------------------------------------------------
    */

        return $displayItems
            ->concat($galleryItems)
            ->sortBy(function ($item) {
                return mb_strtolower($item['title'] . ' ' . ($item['engine_name'] ?? ''));
            })
            ->take($limit)
            ->values();
    }


    /*
|--------------------------------------------------------------------------
| GAMBAR DISPLAY (PUBLIK)
|--------------------------------------------------------------------------
|
| Hanya disajikan kalau display-nya Active.
|
*/

    public function displayImage($id)
    {
        $image = DB::table('m_display_product_images as i')
            ->join('m_display_products as p', 'p.id', '=', 'i.display_product_id')
            ->where('i.id', $id)
            ->where('p.status', 'Active')
            ->select('i.id', 'i.image_path')
            ->first();

        return $this->serveTemporaryImage(
            $image,
            'images/display',
            'temporary-files/display',
            'display_'
        );
    }


    /*
|--------------------------------------------------------------------------
| GAMBAR GALERI SAMPEL (PUBLIK)
|--------------------------------------------------------------------------
|
| Hanya disajikan kalau mesinnya Active.
|
*/

    public function galleryImage($id)
    {
        $image = DB::table('m_sample_galleries as g')
            ->join('m_engines as e', 'e.id', '=', 'g.engine_id')
            ->where('g.id', $id)
            ->where('e.status', 'Active')
            ->select('g.id', 'g.image_path')
            ->first();

        return $this->serveTemporaryImage(
            $image,
            'images/gallery-samples',
            'temporary-files/gallery-samples',
            'gallery_sample_'
        );
    }


    /*
|--------------------------------------------------------------------------
| SAJIKAN GAMBAR LEWAT TEMPORARY FILE
|--------------------------------------------------------------------------
|
| Metodenya sama dengan image() di admin:
| salin file asli ke folder sementara per sesi, lalu sajikan salinannya.
|
*/

    private function serveTemporaryImage($image, string $sourceFolder, string $temporaryFolder, string $prefix)
    {
        /*
        |--------------------------------------------------------------------------
        | DATA TIDAK DITEMUKAN ATAU TIDAK DIPUBLIKASIKAN
        |--------------------------------------------------------------------------
        */

        if (!$image || empty($image->image_path)) {
            abort(404);
        }

        /*
        |--------------------------------------------------------------------------
        | FILE ASLI
        |--------------------------------------------------------------------------
        */

        $sourcePath = public_path($sourceFolder);
        $baseName = basename($image->image_path);
        $sourceFile = $sourcePath . DIRECTORY_SEPARATOR . $baseName;

        if (!file_exists($sourceFile)) {
            abort(404);
        }

        /*
        |--------------------------------------------------------------------------
        | OPTIMASI PENGIRIMAN GAMBAR & HTTP BROWSER CACHING
        |--------------------------------------------------------------------------
        | Sajikan file langsung tanpa overhead copy & delete pada setiap request.
        | Menggunakan ETag, Last-Modified, dan HTTP 304 Not Modified untuk
        | mencegah transfer ulang data yang sudah di-cache oleh browser pengguna.
        */

        $mtime = filemtime($sourceFile);
        $size = filesize($sourceFile);
        $etag = '"' . dechex($mtime) . '-' . dechex($size) . '"';

        $clientEtag = request()->header('If-None-Match');
        $clientMtime = request()->header('If-Modified-Since');

        $headers = [
            'Cache-Control' => 'public, max-age=604800, stale-while-revalidate=86400',
            'ETag'          => $etag,
            'Last-Modified' => gmdate('D, d M Y H:i:s', $mtime) . ' GMT',
        ];

        if (($clientEtag && trim($clientEtag) === $etag) ||
            ($clientMtime && @strtotime($clientMtime) >= $mtime)) {
            return response('', 304, $headers);
        }

        return response()->file($sourceFile, $headers);
    }

    public function filters()
    {
        $engineLabelMap = [
            'digital print a3+' => 'Cetak Lembaran (A3+)',
            'large format'      => 'Spanduk & Format Besar',
        ];

        $serviceOptions = [];

        // 1. Format Cetak Mesin
        $engines = DB::table('m_engines')
            ->select('id', 'name')
            ->where('status', 'Active')
            ->orderBy('name', 'asc')
            ->get();

        foreach ($engines as $engine) {
            $key = strtolower(trim($engine->name));
            $serviceOptions[] = [
                'id'   => (string) $engine->id,
                'name' => $engineLabelMap[$key] ?? $engine->name,
            ];
        }

        // 2. Display Promosi & Produk Non-Mesin
        $serviceOptions[] = [
            'id'   => 'display',
            'name' => 'Display Promosi',
        ];

        $serviceOptions[] = [
            'id'   => 'corporate_id',
            'name' => 'Identitas Korporat',
        ];

        $serviceOptions[] = [
            'id'   => 'form_administrasi',
            'name' => 'Formulir Administrasi',
        ];

        // Souvenir & Merchandise
        $serviceOptions[] = [
            'id'   => 'souvenir',
            'name' => 'Souvenir & Merchandise',
        ];

        $categories = DB::table('m_categories')
            ->select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'engines' => $serviceOptions,
                'categories' => $categories,
            ],
        ]);
    }

    public function productsList()
    {
        /*
        |--------------------------------------------------------------------------
        | 1. PRODUK DISPLAY (SEMUA YANG ACTIVE)
        |--------------------------------------------------------------------------
        |
        | Display tidak punya mesin, jadi engine_id dan engine_name bernilai null.
        |
        */

        $displayCover = DB::table('m_display_product_images as i')
            ->select('i.id')
            ->whereColumn('i.display_product_id', 'p.id')
            ->orderByDesc('i.is_primary')
            ->orderBy('i.id')
            ->limit(1);

        $displayRows = DB::table('m_display_products as p')
            ->join('m_categories as c', 'c.id', '=', 'p.category_id')
            ->leftJoin(
                'm_display_product_configurations as pc',
                'pc.display_product_id',
                '=',
                'p.id'
            )
            ->leftJoin(
                'm_engines as e',
                'e.id',
                '=',
                'pc.engine_id'
            )
            ->where('p.status', 'Active')
            ->select(
                'p.id',
                'p.display_name',
                'p.length',
                'p.width',
                'p.category_id',
                'p.package_qty',
                'p.package_unit',
                'c.name as category_name',
                'pc.engine_id',
                'e.name as engine_name'
            )
            ->selectSub($displayCover, 'cover_image_id')
            ->orderBy('p.display_name', 'asc')
            ->orderBy('p.id', 'asc')
            ->get();

        $displayItems = $displayRows->flatMap(function ($row) {

            $length = (float) $row->length;
            $width = (float) $row->width;
            $desc = $row->category_name;
            if (!empty($row->package_qty) && !empty($row->package_unit)) {
                $desc .= ' · ' . (int) $row->package_qty . ' pcs/' . $row->package_unit;
            } elseif ($width > 0 && $length > 0) {
                $desc .= ' · Ukuran ' . $width . ' × ' . $length;
            }

            $nameLower = strtolower($row->display_name);
            $isMerchandise = str_contains($nameLower, 'lanyard') ||
                str_contains($nameLower, 'papan nama') ||
                str_contains($nameLower, 'name tag') ||
                str_contains($nameLower, 'plakat') ||
                str_contains($nameLower, 'nota') ||
                str_contains($nameLower, 'mug') ||
                str_contains($nameLower, 'pvc') ||
                str_contains($nameLower, 'kta') ||
                str_contains($nameLower, 'akrilik') ||
                str_contains($nameLower, 'gantungan kunci') ||
                str_contains($nameLower, 'merchandise') ||
                str_contains($nameLower, 'souvenir');

            $isCorporateId = str_contains($nameLower, 'lanyard') ||
                (str_contains($nameLower, 'papan nama') && str_contains($nameLower, 'dada')) ||
                (str_contains($nameLower, 'pvc') &&
                    (str_contains($nameLower, 'id card') || str_contains($nameLower, 'kta')));
            $isAdministrativeForm = str_contains($nameLower, 'nota') &&
                (str_contains($nameLower, 'ncr') || str_contains($nameLower, 'hvs'));
            $productType = $isCorporateId
                ? 'corporate_id'
                : ($isAdministrativeForm ? 'form_administrasi' : ($isMerchandise ? 'souvenir' : 'display'));
            $productCategoryLabel = $isCorporateId
                ? 'Identitas Korporat'
                : ($isAdministrativeForm ? 'Formulir Administrasi' : ($isMerchandise ? 'Souvenir' : $row->category_name));

            $coverUrl = $row->cover_image_id
                ? route('user_display_image', $row->cover_image_id)
                : null;
            $engineId = $row->engine_id !== null ? (int) $row->engine_id : null;

            if (str_contains($nameLower, 'akrilik') && str_contains($nameLower, 'gantungan')) {
                return [
                    [
                        'key'           => 'display-' . $row->id . '-akrilik',
                        'type'          => 'souvenir',
                        'is_merchandise'=> true,
                        'engine_id'     => $engineId,
                        'category_id'   => (int) $row->category_id,
                        'title'         => 'Akrilik UV',
                        'category_name' => 'Souvenir',
                        'engine_name'   => 'Souvenir',
                        'starting_price'=> $this->resolveValidStartingPrice('Akrilik UV'),
                        'desc'          => 'Souvenir · Standee & Cetak Akrilik UV',
                        'cover_url'     => $coverUrl,
                        'url'           => route('user_product_details', [
                            'type'          => 'display',
                            'id'            => (int) $row->id,
                            'variant_group' => 'akrilik',
                        ]),
                    ],
                    [
                        'key'           => 'display-' . $row->id . '-ganci',
                        'type'          => 'souvenir',
                        'is_merchandise'=> true,
                        'engine_id'     => $engineId,
                        'category_id'   => (int) $row->category_id,
                        'title'         => 'Gantungan Kunci Custom',
                        'category_name' => 'Souvenir',
                        'engine_name'   => 'Souvenir',
                        'starting_price'=> $this->resolveValidStartingPrice('Gantungan Kunci Custom'),
                        'desc'          => 'Souvenir · Acrylic 1/2 Muka & Plastik',
                        'cover_url'     => $coverUrl,
                        'url'           => route('user_product_details', [
                            'type'          => 'display',
                            'id'            => (int) $row->id,
                            'variant_group' => 'ganci',
                        ]),
                    ],
                ];
            }

            return [[
                'key'           => 'display-' . $row->id,
                'type'          => $productType,
                'is_merchandise'=> $isMerchandise,
                'engine_id'     => $engineId,
                'category_id'   => (int) $row->category_id,
                'title'         => $row->display_name,
                'category_name' => $productCategoryLabel,
                'engine_name'   => $isMerchandise ? $productCategoryLabel : $row->engine_name,
                'starting_price'=> $this->resolveValidStartingPrice((string) $row->display_name),
                'desc'          => $desc,
                'cover_url'     => $coverUrl,
                'url'           => route('user_product_details', [
                    'type' => 'display',
                    'id'   => (int) $row->id,
                ]),
            ]];
        });

        /*
        |--------------------------------------------------------------------------
        | 2. GALERI SAMPEL (SATU KARTU PER KOMBINASI MESIN + KATEGORI)
        |--------------------------------------------------------------------------
        |
        | Hanya mesin yang Active.
        | Cover: gambar utama, kalau tidak ada pakai sort_order terkecil.
        |
        */

        $galleryCover = DB::table('m_sample_galleries as g2')
            ->select('g2.id')
            ->whereColumn('g2.sample_product_id', 'sp.id')
            ->orderByDesc('g2.is_primary')
            ->orderBy('g2.sort_order')
            ->orderBy('g2.id')
            ->limit(1);

        $galleryRows = DB::table('m_sample_products as sp')
            ->join('m_engines as e', 'e.id', '=', 'sp.engine_id')
            ->where('e.status', 'Active')
            ->where('sp.status', 'Active')
            ->select(
                'sp.id as sample_product_id',
                'sp.engine_id',
                'sp.title as title_alias',
                'e.name as engine_name'
            )
            ->selectSub($galleryCover, 'cover_image_id')
            ->orderBy('sp.title')
            ->orderBy('e.name')
            ->get();

        $spIds = $galleryRows->pluck('sample_product_id')->all();
        $spCats = !empty($spIds)
            ? DB::table('m_sample_product_categories as spc')
                ->join('m_categories as c', 'c.id', '=', 'spc.category_id')
                ->whereIn('spc.sample_product_id', $spIds)
                ->orderBy('spc.id')
                ->select('spc.sample_product_id', 'c.id as category_id', 'c.name as category_name')
                ->get()
                ->groupBy('sample_product_id')
            : collect();

        $galleryItems = $galleryRows->map(function ($row) use ($spCats) {
            $cats = $spCats->get($row->sample_product_id, collect());
            $firstCat = $cats->first();
            $catIds = $cats->pluck('category_id')->map(fn ($id) => (int) $id)->values()->all();
            $catNames = $cats->pluck('category_name')->values()->all();
            $categoryId = $firstCat ? (int) $firstCat->category_id : 0;
            $categoryLabel = !empty($catNames) ? implode(', ', $catNames) : 'Custom';
            $displayTitle = trim((string) $row->title_alias) ?: $categoryLabel;

            $coverId = $row->cover_image_id;
            if (!$coverId && !empty($catIds)) {
                $coverId = DB::table('m_sample_galleries')
                    ->where('engine_id', $row->engine_id)
                    ->whereIn('category_id', $catIds)
                    ->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->value('id');
            }

            return [
                'key'               => 'gallery-' . $row->sample_product_id,
                'type'              => 'gallery',
                'sample_product_id' => (int) $row->sample_product_id,
                'engine_id'         => (int) $row->engine_id,
                'category_id'       => $categoryId,
                'category_ids'      => $catIds,
                'title'             => $displayTitle,
                'title_alias'       => $row->title_alias,
                'category_name'     => $categoryLabel,
                'engine_name'       => $row->engine_name,
                'desc'              => 'Contoh hasil cetak ' . $displayTitle .
                    ' dengan ' . $row->engine_name . '.',
                'cover_url'         => $coverId
                    ? route('user_gallery_image', $coverId)
                    : null,
                'url'               => route('user_product_details', array_filter([
                    'type'              => 'gallery',
                    'sample_product_id' => (int) $row->sample_product_id,
                    'engine_id'         => (int) $row->engine_id,
                    'category_id'       => $categoryId ?: null,
                ])),
            ];
        });

        /*
        |--------------------------------------------------------------------------
        | 3. GABUNGKAN DAN URUTKAN A-Z
        |--------------------------------------------------------------------------
        */

        $items = $displayItems
            ->concat($galleryItems)
            ->sortBy(function ($item) {
                return mb_strtolower($item['title'] . ' ' . ($item['engine_name'] ?? ''));
            })
            ->values();

        // dd($items);

        return response()->json([
            'success' => true,
            'data'    => $items,
        ]);
    }


    public function products()
    {
        return view('user.products');
    }

    private function resolveValidStartingPrice(string $title): ?int
    {
        $t = strtolower(trim($title));
        if (str_contains($t, 'akrilik uv')) return 8000;
        if (str_contains($t, 'lanyard')) return 24000;
        if (str_contains($t, 'mug')) return 26000;
        if (str_contains($t, 'kartu pvc') || str_contains($t, 'id card')) return 10000;
        if (str_contains($t, 'papan nama') || str_contains($t, 'name tag')) return 35000;
        if (str_contains($t, 'plakat')) return 210000;
        if (str_contains($t, 'buku nota')) return 329000;
        return null;
    }

    private function getSafeCetakiaSalesUsers(): array
    {
        try {
            $service = app(CetakiaApiService::class);
            return $service->filterAllowedPublicSalesUsers($service->getSalesUsers());
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function baskets()
    {
        return view('user.baskets', [
            'salesUsers' => $this->getSafeCetakiaSalesUsers(),
        ]);
    }

    /**
     * Return paginated/searchable Cetakia customers for public catalog basket quotation.
     */
    public function cetakiaCustomers(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->input('page', 1));
        $limit = max(1, min(100, (int) $request->input('limit', 30)));
        $keyword = (string) ($request->input('keyword') ?? $request->input('q') ?? '');

        return response()->json(app(CetakiaApiService::class)->getCustomersPaginated($page, $limit, $keyword));
    }

    /**
     * Dispatch public catalog multi-item basket to Cetakia Quotation via shared CetakiaQuotationCT::store().
     */
    public function sendQuotation(Request $request): JsonResponse
    {
        return app(CetakiaQuotationCT::class)->store($request);
    }

    /**
     * Refresh CSRF token for public catalog basket page.
     */
    public function csrfToken(): JsonResponse
    {
        return response()->json([
            'token' => csrf_token(),
        ]);
    }

    private const ESTIMATOR_LOCATION_KEYWORD = 'purwakarta';


    public function productDetails(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI PARAMETER
        |--------------------------------------------------------------------------
        */

        $validator = Validator::make($request->query(), [
            'type'              => ['required', 'in:display,gallery'],
            'id'                => ['nullable', 'integer', 'min:1'],
            'sample_product_id' => ['nullable', 'integer', 'min:1'],
            'engine_id'         => ['nullable', 'integer', 'min:1'],
            'category_id'       => ['nullable', 'integer', 'min:1'],
        ]);

        if ($validator->fails()) {
            abort(404);
        }

        $data = $validator->validated();

        /*
        |--------------------------------------------------------------------------
        | PRODUK DISPLAY
        |--------------------------------------------------------------------------
        */

        if ($data['type'] === 'display') {

            $displayId = $data['id'] ?? null;

            if (!$displayId) {
                abort(404);
            }

            $columns = ['p.id', 'p.display_name', 'p.category_id', 'c.name as category_name'];
            if (Schema::hasColumn('m_display_products', 'package_qty')) {
                $columns[] = 'p.package_qty';
                $columns[] = 'p.package_unit';
                $columns[] = 'p.length';
                $columns[] = 'p.width';
            }

            $displayProduct = DB::table('m_display_products as p')
                ->join('m_categories as c', 'c.id', '=', 'p.category_id')
                ->where('p.id', $displayId)
                ->where('p.status', 'Active')
                ->select($columns)
                ->first();

            if (!$displayProduct) {
                abort(404);
            }

            $imageIds = DB::table('m_display_product_images')
                ->where('display_product_id', $displayProduct->id)
                ->orderByDesc('is_primary')
                ->orderBy('id')
                ->pluck('id');

            /*
            | Mesin display diambil dari konfigurasi. Kalau belum ada konfigurasi,
            | dianggap Large Format (sama seperti label di halaman daftar produk).
            */

            $cfgColumns = ['e.id', 'e.name'];
            if (Schema::hasColumn('m_display_product_configurations', 'sheet_qty')) {
                $cfgColumns[] = 'pc.sheet_qty';
                $cfgColumns[] = 'pc.cost_rangka';
                $cfgColumns[] = 'pc.cost_finishing';
            }

            $displayEngine = DB::table('m_display_product_configurations as pc')
                ->join('m_engines as e', 'e.id', '=', 'pc.engine_id')
                ->where('pc.display_product_id', $displayProduct->id)
                ->orderBy('pc.id')
                ->select($cfgColumns)
                ->first();

            $engineName = $displayEngine->name ?? 'Large Format';
            $discountEngineId = $displayEngine->id ?? DB::table('m_engines')
                ->whereRaw('LOWER(TRIM(name)) = ?', ['large format'])
                ->value('id');

            $product = [
                'type'   => 'display',
                'title'  => $displayProduct->display_name,
                'label'  => $displayProduct->category_name,
                'images' => $imageIds->map(function ($imageId) {
                    return route('user_display_image', $imageId);
                })->values()->all(),
                'basketItem' => [
                    'id' => 'display-' . $displayProduct->id,
                    'title' => $displayProduct->display_name,
                    'category' => $displayProduct->category_name,
                    'printType' => $engineName,
                    'printTypeLabel' => $engineName,
                    'img' => $imageIds->first()
                        ? route('user_display_image', $imageIds->first())
                        : null,
                    'url' => route('user_product_details', [
                        'type' => 'display',
                        'id' => (int) $displayProduct->id,
                    ]),
                ],
            ];

            $isBrochure = str_contains(strtolower($displayProduct->display_name), 'brosur') || str_contains(strtolower($displayProduct->display_name), 'flyer');
            $isCalendar = str_contains(strtolower($displayProduct->display_name), 'kalender');
            $isLanyard = str_contains(strtolower($displayProduct->display_name), 'lanyard');
            $isNameTag = str_contains(strtolower($displayProduct->display_name), 'papan nama') || str_contains(strtolower($displayProduct->display_name), 'name tag');
            $isPlakat = str_contains(strtolower($displayProduct->display_name), 'plakat');
            $isNota = str_contains(strtolower($displayProduct->display_name), 'nota');
            $isMug = str_contains(strtolower($displayProduct->display_name), 'mug');
            $isPvcCard = str_contains(strtolower($displayProduct->display_name), 'pvc') || str_contains(strtolower($displayProduct->display_name), 'kta') || str_contains(strtolower($displayProduct->display_name), 'id card');
            $akrilikNameLower = strtolower($displayProduct->display_name);
            $isAkrilikUv = str_contains($akrilikNameLower, 'akrilik') ||
                str_contains($akrilikNameLower, 'gantungan kunci');
            $akrilikVariantGroup = null;
            if ($isAkrilikUv) {
                $reqGroup = strtolower(trim((string) $request->input('variant_group', '')));
                if (in_array($reqGroup, ['akrilik', 'ganci'], true)) {
                    $akrilikVariantGroup = $reqGroup;
                } elseif (str_contains($akrilikNameLower, 'gantungan') && !str_contains($akrilikNameLower, 'akrilik')) {
                    $akrilikVariantGroup = 'ganci';
                } elseif (str_contains($akrilikNameLower, 'akrilik') && !str_contains($akrilikNameLower, 'gantungan')) {
                    $akrilikVariantGroup = 'akrilik';
                }
                if ($akrilikVariantGroup === 'akrilik') {
                    $product['title'] = 'Akrilik UV';
                } elseif ($akrilikVariantGroup === 'ganci') {
                    $product['title'] = 'Gantungan Kunci Custom';
                }
            }

            $isCustomMerchandise = $isLanyard || $isNameTag || $isPlakat || $isNota || $isMug || $isPvcCard || $isAkrilikUv;
            $isLargeFormat = !$isBrochure && !$isCalendar && !$isCustomMerchandise && (strtolower(trim($engineName)) === 'large format');
            $isA3Plus = !$isBrochure && !$isCalendar && !$isCustomMerchandise && (strtolower(trim($engineName)) === 'digital print a3+');

            $akrilikEngineLabel = $akrilikVariantGroup === 'akrilik'
                ? 'Akrilik UV'
                : ($akrilikVariantGroup === 'ganci' ? 'Gantungan Kunci Custom' : 'Akrilik UV & Gantungan Kunci');

            $estimator = [
                'type'             => 'display',
                'engineName'       => $isCalendar ? 'Cetak Kalender (Dinding & Meja)' : ($isBrochure ? 'Cetak Brosur & Flyer' : ($isLanyard ? 'Tali Lanyard & ID Card' : ($isNameTag ? 'Papan Nama (Name Tag Dada)' : ($isPlakat ? 'Plakat Akrilik UV & Kayu' : ($isNota ? 'Buku Nota (NCR & HVS)' : ($isMug ? 'Mug Sublimasi Keramik' : ($isPvcCard ? 'Cetak Kartu PVC (ID Card & KTA)' : ($isAkrilikUv ? $akrilikEngineLabel : $engineName)))))))),
                'isLargeFormat'    => $isLargeFormat,
                'isA3Plus'         => $isA3Plus,
                'isBrochure'       => $isBrochure,
                'isCalendar'       => $isCalendar,
                'isLanyard'        => $isLanyard,
                'isNameTag'        => $isNameTag,
                'isPlakat'         => $isPlakat,
                'isNota'           => $isNota,
                'isMug'            => $isMug,
                'isPvcCard'        => $isPvcCard,
                'isAkrilikUv'      => $isAkrilikUv,
                'akrilikVariantGroup' => $akrilikVariantGroup,
                'isDisplay'        => true,
                'displayProductId' => (int) $displayProduct->id,
                'categoryId'       => (int) $displayProduct->category_id,
                'packageQty'       => (int) ($displayProduct->package_qty ?? 500),
                'packageUnit'      => $displayProduct->package_unit ?? 'Lembar',
                'sheetQty'         => (int) ($displayEngine->sheet_qty ?? 125),
            ];

            $locations = DB::table('m_locations')
                ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
                ->orderBy('name', 'asc')
                ->get();

            $vendors = DB::table('m_vendors')
                ->where('status', 'Active')
                ->get();

            $a3Data = $isA3Plus
                ? $this->getA3PlusMasterData((int) $displayProduct->category_id, (int) $displayProduct->id)
                : [
                    'a3Materials'   => collect(),
                    'a3Laminations' => collect(),
                    'a3Cuttings'    => collect(),
                ];

            $brochureData = $isBrochure ? [
                'brochureProducts' => DB::table('m_offset_products')
                    ->whereIn('product_name', ['Brosur A5', 'Brosur A4'])
                    ->orderBy('id', 'desc')
                    ->get(),
                'brochureMaterials' => DB::table('m_offset_plano_materials')
                    ->whereRaw('LOWER(status) = ?', ['active'])
                    ->orderBy('id')
                    ->get(),
            ] : [
                'brochureProducts' => collect(),
                'brochureMaterials' => collect(),
            ];

            $calendarData = $isCalendar ? [
                'calendarProducts' => DB::table('m_calendar_products')
                    ->where('status', 'active')
                    ->orderBy('calendar_type', 'asc')
                    ->orderBy('id', 'asc')
                    ->get(),
                'calendarMaterials' => DB::table('m_calendar_materials')
                    ->where('status', 'active')
                    ->orderBy('id', 'asc')
                    ->get(),
                'calendarPricingRules' => DB::table('m_calendar_pricing_rules')
                    ->where('status', 'active')
                    ->orderBy('min_qty', 'asc')
                    ->get(),
            ] : [
                'calendarProducts' => collect(),
                'calendarMaterials' => collect(),
                'calendarPricingRules' => collect(),
            ];

            $lanyardData = $isLanyard ? [
                'lanyardTiers' => DB::table('m_lanyard_pricings')
                    ->where('status', 'active')
                    ->orderBy('width_type', 'asc')
                    ->orderBy('package_type', 'asc')
                    ->orderBy('min_qty', 'asc')
                    ->get()
            ] : [
                'lanyardTiers' => collect(),
            ];

            $nameTagData = $isNameTag ? [
                'nameTagItems' => DB::table('m_name_tag_pricings')
                    ->where('status', 'active')
                    ->orderBy('id', 'asc')
                    ->get()
            ] : [
                'nameTagItems' => collect(),
            ];

            $plakatData = $isPlakat ? [
                'plakatItems' => DB::table('m_plakat_pricings')
                    ->where('status', 'active')
                    ->orderBy('material_type', 'asc')
                    ->orderBy('thickness', 'asc')
                    ->orderBy('base_type', 'asc')
                    ->orderBy('box_type', 'asc')
                    ->get()
            ] : [
                'plakatItems' => collect(),
            ];

            $notaData = $isNota ? [
                'notaItems' => DB::table('m_nota_pricings')
                    ->where('status', 'active')
                    ->orderBy('paper_type', 'asc')
                    ->orderBy('ply_count', 'asc')
                    ->orderBy('ink_count', 'asc')
                    ->get()
            ] : [
                'notaItems' => collect(),
            ];

            $mugData = $isMug ? [
                'mugItems' => DB::table('m_mug_pricings')
                    ->where('status', 'active')
                    ->orderBy('min_qty', 'asc')
                    ->get()
            ] : [
                'mugItems' => collect(),
            ];

            $pvcCardData = $isPvcCard ? [
                'pvcCardItems' => DB::table('m_pvc_card_pricings')
                    ->where('status', 'active')
                    ->orderBy('min_qty', 'asc')
                    ->get()
            ] : [
                'pvcCardItems' => collect(),
            ];

            $akrilikUvData = $isAkrilikUv ? [
                'akrilikUvItems' => DB::table('m_akrilik_uv_pricings')
                    ->where('status', 'active')
                    ->orderBy('min_qty', 'asc')
                    ->orderBy('id', 'asc')
                    ->get()
            ] : [
                'akrilikUvItems' => collect(),
            ];

            $activeDiscounts = $isBrochure
                ? $this->activeBrochureDiscounts()
                : ($isCalendar
                    ? $this->activeCalendarDiscounts()
                    : $this->activeProductDiscounts(
                        $discountEngineId ? (int) $discountEngineId : null,
                        (int) $displayProduct->category_id
                    ));

            return view('user.product_details', array_merge([
                'product'   => $product,
                'estimator' => $estimator,
                'locations' => $locations,
                'vendors'   => $vendors,
                'activeDiscounts' => $activeDiscounts,
                'salesUsers' => $this->getSafeCetakiaSalesUsers(),
            ], $a3Data, $brochureData, $calendarData, $lanyardData, $nameTagData, $plakatData, $notaData, $mugData, $pvcCardData, $akrilikUvData));
        }

        /*
        |--------------------------------------------------------------------------
        | PRODUK GALERI SAMPEL
        |--------------------------------------------------------------------------
        */

        $sampleProductId = $data['sample_product_id'] ?? null;
        $categoryId = $data['category_id'] ?? $data['id'] ?? null;
        $engineId = $data['engine_id'] ?? null;

        $sampleProduct = null;
        if ($sampleProductId) {
            $sampleProduct = DB::table('m_sample_products as sp')
                ->join('m_engines as e', 'e.id', '=', 'sp.engine_id')
                ->where('sp.id', $sampleProductId)
                ->where('e.status', 'Active')
                ->select('sp.*', 'e.name as engine_name')
                ->first();
            if (!$sampleProduct) {
                abort(404);
            }
            $engineId = (int) $sampleProduct->engine_id;
        } elseif ($categoryId && $engineId) {
            $sampleProduct = DB::table('m_sample_products as sp')
                ->join('m_engines as e', 'e.id', '=', 'sp.engine_id')
                ->join('m_sample_product_categories as spc', 'spc.sample_product_id', '=', 'sp.id')
                ->where('sp.engine_id', $engineId)
                ->where('spc.category_id', $categoryId)
                ->where('e.status', 'Active')
                ->select('sp.*', 'e.name as engine_name')
                ->first();
        }

        if ($sampleProduct) {
            $sampleCategories = DB::table('m_sample_product_categories as spc')
                ->join('m_categories as c', 'c.id', '=', 'spc.category_id')
                ->where('spc.sample_product_id', $sampleProduct->id)
                ->orderBy('spc.id')
                ->select('c.id', 'c.name')
                ->get();
            $sampleCategoryIds = $sampleCategories->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
            if (!$categoryId && !empty($sampleCategoryIds)) {
                $categoryId = $sampleCategoryIds[0];
            }

            $galleryRows = DB::table('m_sample_galleries as g')
                ->join('m_engines as e', 'e.id', '=', 'g.engine_id')
                ->join('m_categories as c', 'c.id', '=', 'g.category_id')
                ->where('g.sample_product_id', $sampleProduct->id)
                ->select('g.id', 'g.title_alias', 'c.name as category_name', 'e.name as engine_name')
                ->orderByDesc('g.is_primary')
                ->orderBy('g.sort_order')
                ->orderBy('g.id')
                ->get();

            if ($galleryRows->isEmpty() && !empty($sampleCategoryIds)) {
                $galleryRows = DB::table('m_sample_galleries as g')
                    ->join('m_engines as e', 'e.id', '=', 'g.engine_id')
                    ->join('m_categories as c', 'c.id', '=', 'g.category_id')
                    ->where('g.engine_id', $sampleProduct->engine_id)
                    ->whereIn('g.category_id', $sampleCategoryIds)
                    ->select('g.id', 'g.title_alias', 'c.name as category_name', 'e.name as engine_name')
                    ->orderByDesc('g.is_primary')
                    ->orderBy('g.sort_order')
                    ->orderBy('g.id')
                    ->get();
            }

            $engineName = $sampleProduct->engine_name;
            $displayTitle = trim((string) $sampleProduct->title);
            $categoryLabel = $sampleCategories->pluck('name')->implode(', ') ?: 'Custom';
            $imageUrls = $galleryRows->map(fn ($row) => route('user_gallery_image', $row->id))->values()->all();
            $coverImg = !empty($imageUrls) ? $imageUrls[0] : asset('images/logo-cg.png');
            $disableCutting = (bool) $sampleProduct->disable_cutting;
        } else {
            if (!$categoryId) {
                abort(404);
            }

            $galleryQuery = DB::table('m_sample_galleries as g')
                ->join('m_engines as e', 'e.id', '=', 'g.engine_id')
                ->join('m_categories as c', 'c.id', '=', 'g.category_id')
                ->where('e.status', 'Active')
                ->where('g.category_id', $categoryId);

            if ($engineId) {
                $galleryQuery->where('g.engine_id', $engineId);
            }

            $galleryRows = $galleryQuery
                ->select(
                    'g.id',
                    'g.title_alias',
                    'c.name as category_name',
                    'e.name as engine_name'
                )
                ->orderByDesc('g.is_primary')
                ->orderBy('g.sort_order')
                ->orderBy('g.id')
                ->get();

            if ($galleryRows->isEmpty()) {
                abort(404);
            }

            $firstRow = $galleryRows->first();
            $engineName = $engineId ? $firstRow->engine_name : null;
            $displayTitle = !empty(trim($firstRow->title_alias ?? '')) ? trim($firstRow->title_alias) : $firstRow->category_name;
            $categoryLabel = $firstRow->category_name ?? '';
            $sampleCategoryIds = [(int) $categoryId];
            $imageUrls = $galleryRows->map(fn ($row) => route('user_gallery_image', $row->id))->values()->all();
            $coverImg = $imageUrls[0];
            $disableCutting = false;
        }

        $product = [
            'type'        => 'gallery',
            'title'       => $displayTitle,
            'title_alias' => $displayTitle,
            'label'       => $engineName ?? 'Contoh Hasil Cetak',
            'images'      => $imageUrls,
            'basketItem'  => [
                'id'             => $sampleProduct ? ('gallery-sp-' . $sampleProduct->id) : ('gallery-' . ($engineId ? $engineId . '-' : '') . $categoryId),
                'title'          => $displayTitle,
                'category'       => $categoryLabel,
                'printType'      => $engineName ?? 'Large Format',
                'printTypeLabel' => $engineName ?? 'Large Format',
                'img'            => $coverImg,
                'url'            => route('user_product_details', array_filter([
                    'type'              => 'gallery',
                    'sample_product_id' => $sampleProduct ? (int) $sampleProduct->id : null,
                    'engine_id'         => $engineId ? (int) $engineId : null,
                    'category_id'       => $categoryId ? (int) $categoryId : null,
                ], static fn ($value) => $value !== null)),
            ],
        ];

        $isLargeFormat = $engineName !== null
            && strtolower(trim($engineName)) === 'large format';
        $isA3Plus = $engineName !== null
            && strtolower(trim($engineName)) === 'digital print a3+';

        $isSticker = $isA3Plus && (
            (int) $categoryId === 221
            || stripos($categoryLabel, 'sticker') !== false
            || stripos($categoryLabel, 'stiker') !== false
            || stripos($displayTitle, 'sticker') !== false
            || stripos($displayTitle, 'stiker') !== false
        );

        $estimator = [
            'type'             => 'gallery',
            'engineName'       => $engineName,
            'isLargeFormat'    => $isLargeFormat,
            'isA3Plus'         => $isA3Plus,
            'isSticker'        => $isSticker,
            'displayProductId' => null,
            'categoryId'       => (int) $categoryId,
            'categoryName'     => $categoryLabel,
        ];

        $locations = DB::table('m_locations')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('name', 'asc')
            ->get();

        $vendors = DB::table('m_vendors')
            ->where('status', 'Active')
            ->get();

        $a3Data = $isA3Plus
            ? $this->getA3PlusMasterData((int) $categoryId, null, $engineId ? (int) $engineId : null, $sampleCategoryIds, $disableCutting)
            : [
                'a3Materials'      => collect(),
                'a3Laminations'    => collect(),
                'a3Cuttings'       => collect(),
                'a3Categories'     => collect(),
                'a3DisableCutting' => false,
            ];

        return view('user.product_details', array_merge([
            'product'   => $product,
            'estimator' => $estimator,
            'locations' => $locations,
            'vendors'   => $vendors,
            'activeDiscounts' => $this->activeProductDiscounts($engineId ? (int) $engineId : null, (int) $categoryId),
            'salesUsers' => $this->getSafeCetakiaSalesUsers(),
        ], $a3Data));
    }

    private function activeBrochureDiscounts(): Collection
    {
        $now = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');

        // Mesin yang digunakan untuk brosur: Offset Printing (70) dan Digital Print A3+ (71)
        $engineIds = DB::table('m_engines')
            ->whereIn(DB::raw('LOWER(TRIM(name))'), ['offset printing', 'digital print a3+'])
            ->pluck('id')
            ->push(70, 71)
            ->unique()
            ->all();

        // Kategori yang terkait dengan produk brosur: Display (236), Art Carton/Art Paper (225), HVS (229)
        $categoryIds = DB::table('m_categories')
            ->whereIn(DB::raw('LOWER(TRIM(name))'), ['display', 'art carton/art paper', 'hvs'])
            ->pluck('id')
            ->push(236, 225, 229)
            ->unique()
            ->all();

        return DB::table('m_discounts')
            ->where('status', 'Active')
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->whereExists(function ($query) use ($engineIds, $categoryIds) {
                $query->selectRaw('1')
                    ->from('m_discount_scopes')
                    ->whereColumn('m_discount_scopes.discount_id', 'm_discounts.id')
                    ->whereIn('engine_id', $engineIds)
                    ->whereIn('category_id', $categoryIds);
            })
            ->orderBy('ends_at')
            ->orderBy('id')
            ->get(['id', 'name', 'code', 'discount_percentage', 'starts_at', 'ends_at']);
    }

    private function activeCalendarDiscounts(): Collection
    {
        $now = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');

        return DB::table('m_discounts')
            ->where('status', 'Active')
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->orderBy('ends_at')
            ->orderBy('id')
            ->get(['id', 'name', 'code', 'discount_percentage', 'starts_at', 'ends_at']);
    }

    private function activeProductDiscounts(?int $engineId, int $categoryId): Collection
    {
        // Galeri tanpa mesin tertentu tidak boleh menampilkan promo dari mesin lain sebagai promo produk ini.
        if ($engineId === null) {
            return collect();
        }

        $now = Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s');

        return DB::table('m_discounts')
            ->where('status', 'Active')
            ->where('starts_at', '<=', $now)
            ->where('ends_at', '>=', $now)
            ->whereExists(function ($query) use ($engineId, $categoryId) {
                $query->selectRaw('1')
                    ->from('m_discount_scopes')
                    ->whereColumn('m_discount_scopes.discount_id', 'm_discounts.id')
                    ->where('engine_id', $engineId)
                    ->where('category_id', $categoryId);
            })
            ->orderBy('ends_at')
            ->orderBy('id')
            ->get(['id', 'name', 'code', 'discount_percentage', 'starts_at', 'ends_at']);
    }

    public function previewUserLFEstimation(Request $request)
    {
        $productQuantity = (int) $request->input('qty', 0);

        $promoCode = $request->input('promo_code');
        if (is_string($promoCode)) {
            $request->merge(['promo_code' => strtoupper(trim($promoCode))]);
        }

        $request->validate([
            'promo_code' => ['bail', 'nullable', 'string', 'min:3', 'max:30', 'regex:/\A[A-Z0-9_-]+\z/'],
            'additional_components' => ['nullable', 'array'],
            'additional_components.*' => ['array'],
        ], [
            'promo_code.string' => 'Kode promo harus berupa teks.',
            'promo_code.min' => 'Kode promo minimal 3 karakter.',
            'promo_code.max' => 'Kode promo maksimal 30 karakter.',
            'promo_code.regex' => 'Kode promo hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
        ]);

        $components = $request->input('additional_components', []);

        if (is_array($components)) {
            $components = array_values(array_filter(
                $components,
                function ($component) {
                    if (!is_array($component)) {
                        return false;
                    }

                    $hasRequiredDetails =
                        filled($component['type'] ?? null)
                        && filled($component['name'] ?? null)
                        && filled($component['qty'] ?? null);

                    if (!$hasRequiredDetails) {
                        return false;
                    }

                    return ($component['price_type'] ?? null) === 'hpp_margin'
                        ? filled($component['hpp'] ?? null)
                            && filled($component['margin'] ?? null)
                        : filled($component['unit_price'] ?? null);
                }
            ));

            foreach ($components as &$component) {
                foreach (['unit_price', 'hpp'] as $amountField) {
                    if (isset($component[$amountField])) {
                        $component[$amountField] = preg_replace(
                            '/\D/',
                            '',
                            (string) $component[$amountField]
                        );
                    }
                }
            }
            unset($component);
        }

        $request->merge([
            'additional_components' => $components,
            // Diskon manual tidak diterima dari web user; nilai promo dihitung dari master setelah estimasi berhasil.
            'discount_type' => 'none',
            'discount_value' => 0,
        ]);

        $calculationResponse = app(EstimationCT::class)->storeLF($request);
        $calculation = $calculationResponse->getData(true);

        if (
            $calculationResponse->getStatusCode() >= 400
            || !($calculation['success'] ?? false)
        ) {
            return $calculationResponse;
        }

        $data = $calculation['data'];
        $lamination = $data['lamination'] ?? null;
        $additionalComponents = $data['additional_components'] ?? [];
        $promo = null;
        $discountAmount = 0.0;
        $grandTotal = (float) $data['grand_total'];
        $roundingAmount = round($grandTotal - (float) $data['subtotal'], 2);

        if (filled($request->input('promo_code'))) {
            // Gunakan konfigurasi yang sudah lolos perhitungan, bukan engine_id kiriman client.
            $engineId = isset($data['display_configuration_id'])
                ? DB::table('m_display_product_configurations')
                    ->where('id', $data['display_configuration_id'])->value('engine_id')
                : DB::table('m_engines')
                    ->whereRaw('LOWER(TRIM(name)) = ?', ['large format'])
                    ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])->value('id');

            $promo = $this->activeProductDiscounts(
                $engineId ? (int) $engineId : null,
                (int) $request->input('category_id')
            )->first(fn ($discount) => strtoupper($discount->code) === $request->input('promo_code'));

            if ($promo === null) {
                throw ValidationException::withMessages([
                    'promo_code' => 'Kode promo tidak valid, belum/sudah tidak berlaku, atau tidak sesuai dengan produk yang dipilih.',
                ]);
            }

            $discountAmount = round((float) $data['subtotal'] * (float) $promo->discount_percentage / 100, 2);
            $totalAfterDiscount = round(max(0, (float) $data['subtotal'] - $discountAmount), 2);
            $grandTotal = ceil($totalAfterDiscount / 1000) * 1000;
            $roundingAmount = round($grandTotal - $totalAfterDiscount, 2);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'material_name' => $data['material_name'] ?? null,
                'material_quantity' => (float) (
                    ($data['material_price_unit'] ?? null) === 'unit'
                        ? $productQuantity
                        : ($data['billing_area'] ?? 0)
                ),
                'material_product_quantity' => $productQuantity,
                'material_quantity_unit' => ($data['material_price_unit'] ?? null) === 'unit'
                    ? 'pcs'
                    : 'm²',
                'material_unit_price' => (float) ($data['material_price'] ?? 0),
                'material_subtotal' => (float) ($data['material_subtotal'] ?? 0),
                'lamination_name' => $lamination['name'] ?? null,
                'lamination_quantity' => (float) ($lamination['billing_length'] ?? 0),
                'lamination_unit_price' => (float) ($lamination['price'] ?? 0),
                'lamination_subtotal' => (float) ($lamination['subtotal'] ?? 0),
                'additional_components' => array_map(
                    static fn (array $component): array => [
                        'type' => $component['type'],
                        'name' => $component['name'],
                        'qty' => (int) $component['qty'],
                        'price_type' => $component['price_type'],
                        'unit_price' => (float) $component['sale_price_per_unit'],
                        'subtotal' => (float) $component['subtotal'],
                    ],
                    $additionalComponents
                ),
                'additional_components_subtotal' => (float) array_sum(
                    array_column($additionalComponents, 'subtotal')
                ),
                'promo' => $promo ? [
                    'code' => $promo->code,
                    'name' => $promo->name,
                    'percentage' => (float) $promo->discount_percentage,
                ] : null,
                'discount_amount' => $discountAmount,
                'rounding_amount' => $roundingAmount,
                'subtotal' => (float) ($data['subtotal'] ?? 0),
                'grand_total' => $grandTotal,
                'qty' => $productQuantity,
                'is_display' => (bool) ($data['is_display'] ?? false),
                'material_width' => (float) ($data['material_width'] ?? 0),
                'production_length' => (float) ($data['production_length'] ?? 0),
                'total_rows' => (int) ($data['total_rows'] ?? 0),
                'size_items' => $data['size_items'] ?? [],
                'layout_preview' => $data['layout_preview'] ?? [],
            ],
        ]);
    }

    public function previewUserA3PlusEstimation(Request $request)
    {
        $promoCode = $request->input('promo_code');
        if (is_string($promoCode)) {
            $request->merge(['promo_code' => strtoupper(trim($promoCode))]);
        }

        $categoryId = $request->input('category_id');
        $isDisplay = false;
        if (!empty($categoryId)) {
            $cat = DB::table('m_categories')->where('id', $categoryId)->first();
            if ($cat && stripos($cat->name, 'display') !== false) {
                $isDisplay = true;
            }
        }

        // Otomatis tentukan print_color berdasarkan kategori jika tidak dikirim (kategori == 'BW' -> bw, lainnya -> fc)
        if (!$request->has('print_color') || empty($request->input('print_color'))) {
            $isBw = false;
            if (!empty($categoryId)) {
                $cat = DB::table('m_categories')->where('id', $categoryId)->first();
                if ($cat && strtoupper(trim($cat->name)) === 'BW') {
                    $isBw = true;
                }
            }
            $request->merge(['print_color' => $isBw ? 'bw' : 'fc']);
        }

        // Otomatis tentukan print_side = 1 jika kategori adalah Sticker / Stiker
        if (!empty($categoryId)) {
            $cat = DB::table('m_categories')->where('id', $categoryId)->first();
            if ($cat && ((int)$cat->id === 221 || stripos($cat->name, 'sticker') !== false || stripos($cat->name, 'stiker') !== false)) {
                $request->merge(['print_side' => '1']);
            }
        }

        $request->validate([
            'promo_code' => ['bail', 'nullable', 'string', 'min:3', 'max:30', 'regex:/\A[A-Z0-9_-]+\z/'],
            'production_mode' => $isDisplay ? ['nullable', 'in:layout,direct,display'] : ['required', 'in:layout,direct'],
            'print_color' => $isDisplay ? ['nullable', 'in:fc,bw'] : ['required', 'in:fc,bw'],
            'print_side' => ['required', 'in:1,2'],
            'material_id' => $isDisplay ? ['required', 'integer'] : ['required', 'integer', 'exists:m_materials,id'],
            'length' => ['nullable', 'numeric', 'min:0.1'],
            'width' => ['nullable', 'numeric', 'min:0.1'],
            'qty' => ['nullable', 'integer', 'min:1'],
            'sheet_qty' => ['nullable', 'integer', 'min:1'],
            'lamination_type' => ['nullable', 'string'],
            'cutting_type' => ['nullable', 'string'],
            'potong_size_override' => ['nullable', 'string'],
        ], [
            'promo_code.string' => 'Kode promo harus berupa teks.',
            'promo_code.min' => 'Kode promo minimal 3 karakter.',
            'promo_code.max' => 'Kode promo maksimal 30 karakter.',
            'promo_code.regex' => 'Kode promo hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
        ]);

        $purwakarta = DB::table('m_locations')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['purwakarta'])
            ->first();
        $locationId = $purwakarta ? $purwakarta->id : 54;

        $mergeData = [
            'location_id' => $locationId,
            'price_type' => 'general',
            'vendor_id' => null,
            'estimation_time' => 1,
            'discount_type' => 'none',
            'discount_value' => 0,
            'additional_components' => null,
        ];

        if ($isDisplay && Schema::hasTable('m_display_product_component_prices')) {
            $mergeData['production_mode'] = 'display';
            $mergeData['print_color'] = $request->input('print_color', 'fc') ?: 'fc';
        }

        $request->merge($mergeData);

        $calculationResponse = app(EstimationCT::class)->storeA3plus($request);
        $calculation = $calculationResponse->getData(true);

        if (
            $calculationResponse->getStatusCode() >= 400
            || !($calculation['success'] ?? false)
        ) {
            return $calculationResponse;
        }

        $data = $calculation['data'];
        $promo = null;
        $discountAmount = 0.0;
        $grandTotal = (float) $data['grand_total'];
        $subtotal = (float) ($data['subtotal'] ?? 0);
        $roundingAmount = max(0.0, round($grandTotal - $subtotal, 2));

        if (filled($request->input('promo_code'))) {
            $engineId = DB::table('m_engines')
                ->whereRaw('LOWER(TRIM(name)) = ?', ['digital print a3+'])
                ->value('id');

            $categoryId = (int) ($request->input('category_id') ?: ($data['category_id'] ?? 0));
            if (!$categoryId && !empty($data['material_id'])) {
                $categoryId = (int) DB::table('m_materials')->where('id', $data['material_id'])->value('category_id');
            }

            $promo = $this->activeProductDiscounts(
                $engineId ? (int) $engineId : 70,
                $categoryId
            )->first(fn ($discount) => strtoupper($discount->code) === $request->input('promo_code'));

            if ($promo === null) {
                throw ValidationException::withMessages([
                    'promo_code' => 'Kode promo tidak valid, belum/sudah tidak berlaku, atau tidak sesuai dengan produk yang dipilih.',
                ]);
            }

            $subtotal = (float) $data['subtotal'];
            $discountAmount = round($subtotal * (float) $promo->discount_percentage / 100, 2);
            $totalAfterDiscount = max(0, $subtotal - $discountAmount);
            $grandTotal = ceil(round($totalAfterDiscount, 2) / 1000) * 1000;
            $roundingAmount = round($grandTotal - $totalAfterDiscount, 2);
        }

        $qty = (int) ($data['qty'] ?? 1);
        $pricePerPcs = $qty > 0 ? round($grandTotal / $qty, 2) : 0.0;

        return response()->json([
            'success' => true,
            'data' => [
                'engine_name' => 'Digital Print A3+',
                'material_name' => $data['material_name'] ?? null,
                'category_name' => $data['category_name'] ?? null,
                'print_color' => $data['print_color'] ?? 'Full Color',
                'print_side' => $data['print_side'] ?? '1 Sisi',
                'color_side' => $data['color_side'] ?? null,
                'production_mode' => $data['production_mode'] ?? 'Hitung Layout',
                'finished_size' => $data['finished_size'] ?? null,
                'imposition_info' => $data['imposition_info'] ?? null,
                'up_count' => (int) ($data['up_count'] ?? 1),
                'orientation' => $data['orientation'] ?? 'Normal',
                'qty' => $qty,
                'total_sheets' => (int) ($data['total_sheets'] ?? 1),
                'unit_price_sheet' => (float) ($data['unit_price_sheet'] ?? 0),
                'print_subtotal' => (float) ($data['print_subtotal'] ?? 0),
                'lamination_name' => $data['lamination_name'] ?? 'Tanpa Laminasi',
                'lamination_subtotal' => (float) ($data['lamination_subtotal'] ?? 0),
                'cutting_name' => $data['cutting_name'] ?? 'Tanpa Cutting',
                'cutting_subtotal' => (float) ($data['cutting_subtotal'] ?? 0),
                'finishing_summary' => $data['finishing_summary'] ?? 'Tanpa Finishing',
                'promo' => $promo ? [
                    'code' => $promo->code,
                    'name' => $promo->name,
                    'percentage' => (float) $promo->discount_percentage,
                ] : null,
                'discount_amount' => (float) $discountAmount,
                'rounding_amount' => (float) $roundingAmount,
                'subtotal' => (float) ($data['subtotal'] ?? 0),
                'grand_total' => (float) $grandTotal,
                'price_per_pcs' => (float) $pricePerPcs,
                'lead_time' => $data['lead_time'] ?? '1 hari kerja',
            ],
        ]);
    }

    public function previewUserBrosurEstimation(Request $request)
    {
        $promoCode = $request->input('promo_code');
        if (is_string($promoCode)) {
            $request->merge(['promo_code' => strtoupper(trim($promoCode))]);
        }

        $validator = Validator::make($request->all(), [
            'product_id' => 'required|integer',
            'plano_material_id' => 'required|integer',
            'print_sides' => 'required|in:1,2',
            'quantity' => 'required|integer|min:1',
            'quantity_type' => 'nullable|in:pieces,rims',
            'promo_code' => ['bail', 'nullable', 'string', 'min:3', 'max:30', 'regex:/\A[A-Z0-9_-]+\z/'],
        ], [
            'promo_code.string' => 'Kode promo harus berupa teks.',
            'promo_code.min' => 'Kode promo minimal 3 karakter.',
            'promo_code.max' => 'Kode promo maksimal 30 karakter.',
            'promo_code.regex' => 'Kode promo hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $productId = (int) $request->input('product_id');
        $planoMaterialId = (int) $request->input('plano_material_id');
        $printSides = (int) $request->input('print_sides');
        $quantity = (int) $request->input('quantity');
        $quantityType = $request->input('quantity_type', 'pieces');

        try {
            $calcService = app(\App\Services\OffsetCalculationService::class);

            $pieces = ($quantityType === 'rims') ? ($quantity * 500) : $quantity;

            if ($pieces <= 500) {
                // Gunakan Digital Print A3+
                $calc = $calcService->calculateDigital($productId, $planoMaterialId, $pieces, $printSides, 'general');
                $method = 'digital';
                $methodLabel = 'Digital Print A3+ (Paket Cepat)';
                $methodDesc = 'Dicetak dengan mesin digital print A3+ resolusi tinggi, siap cepat.';

                $offsetComparison = null;
                if ($pieces === 500) {
                    try {
                        $offsetCalc = $calcService->calculate($productId, $planoMaterialId, 1, $printSides, 'general');
                        $offsetComparison = [
                            'total_selling_price' => $offsetCalc['totals']['total_selling_price'],
                            'selling_price_per_pcs' => $offsetCalc['totals']['selling_price_per_pcs'],
                        ];
                    } catch (\Throwable $e) {}
                }
            } else {
                // Gunakan Cetak Offset SM 52
                $rims = ceil($pieces / 500.0);
                $calc = $calcService->calculate($productId, $planoMaterialId, $rims, $printSides, 'general');
                $method = 'offset';
                $methodLabel = 'Cetak Mesin Offset SM 52 (Cetak Massal)';
                $methodDesc = 'Diproduksi menggunakan plat CTP dan mesin offset Heidelberg SM 52 untuk harga hemat cetak massal.';
                $offsetComparison = null;
            }

            // Hitung diskon promo jika diinput
            $promo = null;
            $subtotal = (float) $calc['totals']['total_selling_price'];
            $discountAmount = 0.0;
            $grandTotal = $subtotal;
            $roundingAmount = 0.0;

            if (filled($request->input('promo_code'))) {
                $promo = $this->activeBrochureDiscounts()
                    ->first(fn ($discount) => strtoupper($discount->code) === $request->input('promo_code'));

                if ($promo === null) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kode promo tidak valid, belum/sudah tidak berlaku, atau tidak sesuai dengan produk yang dipilih.',
                    ], 422);
                }

                $discountAmount = round($subtotal * (float) $promo->discount_percentage / 100, 2);
                $totalAfterDiscount = max(0, $subtotal - $discountAmount);
                $grandTotal = ceil(round($totalAfterDiscount, 2) / 1000) * 1000;
                $roundingAmount = round($grandTotal - $totalAfterDiscount, 2);
            }

            $unitPrice = $pieces > 0 ? round($grandTotal / $pieces, 2) : 0;
            $sellingPricePerRim = ($pieces >= 500) ? round(($grandTotal / $pieces) * 500, 2) : 0;

            $calc['totals']['subtotal'] = $subtotal;
            $calc['totals']['discount_amount'] = $discountAmount;
            $calc['totals']['rounding_amount'] = $roundingAmount;
            $calc['totals']['grand_total'] = $grandTotal;
            $calc['totals']['total_selling_price'] = $grandTotal;
            $calc['totals']['selling_price_per_pcs'] = $unitPrice;
            $calc['totals']['selling_price_per_rim'] = $sellingPricePerRim;
            $calc['promo'] = $promo ? [
                'code' => $promo->code,
                'name' => $promo->name,
                'percentage' => (float) $promo->discount_percentage,
            ] : null;

            return response()->json([
                'success' => true,
                'method' => $method,
                'method_label' => $methodLabel,
                'method_desc' => $methodDesc,
                'data' => $calc,
                'offset_comparison' => $offsetComparison,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung estimasi brosur: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function previewUserCalendarEstimation(Request $request)
    {
        $promoCode = $request->input('promo_code');
        if (is_string($promoCode)) {
            $request->merge(['promo_code' => strtoupper(trim($promoCode))]);
        }

        $validator = Validator::make($request->all(), [
            'calendar_type' => 'required|in:dinding,meja',
            'product_id'    => 'required|integer',
            'material_id'   => 'required|integer',
            'leaf_count'    => 'required|integer|min:1',
            'lamination'    => 'required|string|in:none,glossy,doff',
            'qty'           => 'required|integer|min:1',
            'finishing'     => 'nullable|string',
            'support_type'  => 'nullable|string',
            'board_type'    => 'nullable|string',
            'promo_code'    => ['bail', 'nullable', 'string', 'min:3', 'max:30', 'regex:/\A[A-Z0-9_-]+\z/'],
        ], [
            'promo_code.string' => 'Kode promo harus berupa teks.',
            'promo_code.min' => 'Kode promo minimal 3 karakter.',
            'promo_code.max' => 'Kode promo maksimal 30 karakter.',
            'promo_code.regex' => 'Kode promo hanya boleh berisi huruf, angka, tanda hubung (-), dan garis bawah (_).',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        try {
            $calcService = app(\App\Services\CalendarCalculationService::class);
            $res = $calcService->calculate([
                'product_id'   => (int) $request->input('product_id'),
                'material_id'  => (int) $request->input('material_id'),
                'qty'          => (int) $request->input('qty'),
                'leaf_count'   => (int) $request->input('leaf_count', 7),
                'lamination'   => (string) $request->input('lamination', 'none'),
                'finishing'    => (string) $request->input('finishing', 'auto'),
                'support_type' => (string) $request->input('support_type', 'printing_fc'),
                'board_type'   => (string) $request->input('board_type', 'boot_30'),
            ]);

            $promo = null;
            $subtotal = (float) $res['recommended_total_offer'];
            $discountAmount = 0.0;
            $grandTotal = $subtotal;
            $roundingAmount = 0.0;

            if (filled($request->input('promo_code'))) {
                $code = strtoupper(trim($request->input('promo_code')));
                $promo = $this->activeCalendarDiscounts()
                    ->first(fn ($discount) => strtoupper($discount->code) === $code);

                if ($promo === null) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Kode promo tidak valid, belum/sudah tidak berlaku, atau tidak sesuai dengan produk yang dipilih.',
                    ], 422);
                }

                $discountAmount = round($subtotal * (float) $promo->discount_percentage / 100, 2);
                $totalAfterDiscount = max(0, $subtotal - $discountAmount);
                $grandTotal = ceil(round($totalAfterDiscount, 2) / 1000) * 1000;
                $roundingAmount = round($grandTotal - $totalAfterDiscount, 2);
            }

            $unitPrice = $res['qty'] > 0 ? round($grandTotal / $res['qty']) : 0;

            return response()->json([
                'success' => true,
                'data' => array_merge($res, [
                    'promo' => $promo ? [
                        'code' => $promo->code,
                        'name' => $promo->name ?? 'Diskon Promo',
                        'percentage' => (float) $promo->discount_percentage,
                    ] : null,
                    'totals' => [
                        'subtotal' => $subtotal,
                        'discount_amount' => $discountAmount,
                        'rounding_amount' => $roundingAmount,
                        'total_selling_price' => $grandTotal,
                        'selling_price_per_pcs' => $unitPrice,
                    ],
                ]),
                'method' => $res['recommended_route'],
                'message' => 'Estimasi kalender berhasil dihitung.'
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghitung estimasi kalender: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getUserMaterialsA3plus(Request $request)
    {
        $purwakarta = DB::table('m_locations')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['purwakarta'])
            ->first();
        $locationId = $request->input('location_id') ?: ($purwakarta ? $purwakarta->id : 54);
        $printColor = $request->input('print_color', 'fc');
        $categoryId = $request->input('category_id');
        $displayProductId = $request->input('display_product_id');

        $isDisplay = false;
        if (!empty($categoryId)) {
            $cat = DB::table('m_categories')->where('id', $categoryId)->first();
            if ($cat && stripos($cat->name, 'display') !== false) {
                $isDisplay = true;
            }
        }

        if ($isDisplay && Schema::hasTable('m_display_product_component_prices')) {
            $engine = DB::table('m_engines')->whereRaw('LOWER(name) LIKE ?', ['%digital print%'])->first();
            $displayComponents = DB::table('m_display_product_configurations as dpcfg')
                ->join('m_display_products as dp', 'dp.id', '=', 'dpcfg.display_product_id')
                ->join('m_display_product_component_prices as cpp', 'cpp.configuration_id', '=', 'dpcfg.id')
                ->join('m_display_product_components as dpc', 'dpc.id', '=', 'cpp.component_id')
                ->leftJoin('m_materials as m', 'm.id', '=', 'dpc.material_id')
                ->leftJoin('m_laminations as lam', 'lam.id', '=', 'dpc.lamination_id')
                ->where('dpcfg.location_id', $locationId)
                ->when($engine, function ($q) use ($engine) {
                    $q->where('dpcfg.engine_id', $engine->id);
                })
                ->when($displayProductId, function ($q) use ($displayProductId) {
                    $q->where('dp.id', $displayProductId);
                })
                ->selectRaw("
                    dpc.id AS id,
                    dpcfg.id AS configuration_id,
                    dp.id AS display_product_id,
                    dp.display_name,
                    dp.package_qty,
                    dp.package_unit,
                    dpcfg.sheet_qty,
                    dpcfg.cost_rangka,
                    dpcfg.cost_finishing,
                    cpp.general_price,
                    cpp.general_price_2_side,
                    cpp.division_price,
                    cpp.division_price_2_side,
                    CONCAT(dp.display_name, ' — ', COALESCE(m.material_name, 'Material'), CASE WHEN lam.name IS NOT NULL THEN CONCAT(' + ', CASE WHEN (LOWER(lam.name) LIKE '%doff%' OR LOWER(lam.name) LIKE '%glossy%') THEN 'Laminasi Doff / Glossy A3+' ELSE lam.name END) ELSE ' (Tanpa Laminasi)' END) AS name
                ")
                ->get();

            return response()->json([
                'success' => true,
                'data' => $displayComponents,
            ]);
        }

        $query = DB::table('m_materials as m')
            ->join('m_categories as c', 'c.id', '=', 'm.category_id')
            ->join('m_digital_production_cost_details as d', 'd.material_id', '=', 'm.id')
            ->join('m_digital_production_costs as pc', 'pc.id', '=', 'd.digital_production_cost_id')
            ->where('pc.location_id', $locationId)
            ->where('m.status', 'Active');

        // Otomatisasi filter material: jika kategori == 'BW' maka ambil material BW, selain itu material non-BW (Full Color)
        $isBw = false;
        if (!empty($categoryId)) {
            $cat = DB::table('m_categories')->where('id', $categoryId)->first();
            if ($cat && strtoupper(trim($cat->name)) === 'BW') {
                $isBw = true;
            }
        }

        if ($isBw || $printColor === 'bw') {
            $query->whereRaw('LOWER(TRIM(c.name)) = ?', ['bw']);
        } else {
            $query->whereRaw('LOWER(TRIM(c.name)) != ?', ['bw']);
        }

        if (!empty($categoryId)) {
            $catQuery = clone $query;
            $catMaterials = $catQuery->where('m.category_id', $categoryId)
                ->select('m.id', 'm.material_name as name', 'c.id as category_id', 'c.name as category_name')
                ->distinct()
                ->orderBy('c.name', 'asc')
                ->orderBy('m.material_name', 'asc')
                ->get();

            if ($catMaterials->isNotEmpty()) {
                return response()->json([
                    'success' => true,
                    'data' => $catMaterials,
                ]);
            }
        }

        $materials = $query->select(
            'm.id',
            'm.material_name as name',
            'c.id as category_id',
            'c.name as category_name'
        )
        ->distinct()
        ->orderBy('c.name', 'asc')
        ->orderBy('m.material_name', 'asc')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $materials,
        ]);
    }

    private function getA3PlusMasterData(?int $categoryId = null, ?int $displayProductId = null, ?int $engineId = null, array $categoryIds = [], bool $disableCutting = false): array
    {
        if (!Schema::hasTable('m_materials')) {
            return [
                'a3Materials'      => collect(),
                'a3Laminations'    => collect(),
                'a3Cuttings'       => collect(),
                'a3Categories'     => collect(),
                'a3DisableCutting' => $disableCutting,
            ];
        }

        $targetCategoryIds = !empty($categoryIds)
            ? array_values(array_unique(array_map('intval', $categoryIds)))
            : (!empty($categoryId) ? [(int) $categoryId] : []);

        $purwakarta = DB::table('m_locations')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['purwakarta'])
            ->first();
        $purwakartaId = $purwakarta ? $purwakarta->id : 54;

        $isDisplay = false;
        if (!empty($categoryId)) {
            $cat = DB::table('m_categories')->where('id', $categoryId)->first();
            if ($cat && stripos($cat->name, 'display') !== false) {
                $isDisplay = true;
            }
        }

        if ($isDisplay && Schema::hasTable('m_display_product_component_prices')) {
            $engine = DB::table('m_engines')->whereRaw('LOWER(name) LIKE ?', ['%digital print%'])->first();
            $materials = DB::table('m_display_product_configurations as dpcfg')
                ->join('m_display_products as dp', 'dp.id', '=', 'dpcfg.display_product_id')
                ->join('m_display_product_component_prices as cpp', 'cpp.configuration_id', '=', 'dpcfg.id')
                ->join('m_display_product_components as dpc', 'dpc.id', '=', 'cpp.component_id')
                ->leftJoin('m_materials as m', 'm.id', '=', 'dpc.material_id')
                ->leftJoin('m_laminations as lam', 'lam.id', '=', 'dpc.lamination_id')
                ->where('dpcfg.location_id', $purwakartaId)
                ->when($engine, function ($q) use ($engine) {
                    $q->where('dpcfg.engine_id', $engine->id);
                })
                ->when($displayProductId, function ($q) use ($displayProductId) {
                    $q->where('dp.id', $displayProductId);
                })
                ->selectRaw("
                    dpc.id AS id,
                    dpcfg.id AS configuration_id,
                    dp.id AS display_product_id,
                    dp.display_name,
                    dp.package_qty,
                    dp.package_unit,
                    dpcfg.sheet_qty,
                    dpcfg.cost_rangka,
                    dpcfg.cost_finishing,
                    cpp.general_price,
                    cpp.general_price_2_side,
                    cpp.division_price,
                    cpp.division_price_2_side,
                    CONCAT(dp.display_name, ' — ', COALESCE(m.material_name, 'Material'), CASE WHEN lam.name IS NOT NULL THEN CONCAT(' + ', CASE WHEN (LOWER(lam.name) LIKE '%doff%' OR LOWER(lam.name) LIKE '%glossy%') THEN 'Laminasi Doff / Glossy A3+' ELSE lam.name END) ELSE ' (Tanpa Laminasi)' END) AS name
                ")
                ->get();
        } else {
            $baseMaterialQuery = DB::table('m_materials as m')
                ->join('m_categories as c', 'c.id', '=', 'm.category_id')
                ->join('m_digital_production_cost_details as d', 'd.material_id', '=', 'm.id')
                ->join('m_digital_production_costs as pc', 'pc.id', '=', 'd.digital_production_cost_id')
                ->where('pc.location_id', $purwakartaId)
                ->where('m.status', 'Active');

            if (count($targetCategoryIds) > 1) {
                $materials = (clone $baseMaterialQuery)
                    ->whereIn('m.category_id', $targetCategoryIds)
                    ->select('m.id', 'm.material_name as name', 'c.id as category_id', 'c.name as category_name')
                    ->distinct()
                    ->orderBy('c.name', 'asc')
                    ->orderBy('m.material_name', 'asc')
                    ->get();
            } else {
                // Otomatisasi filter material Digital Print A3+: jika kategori == 'BW' -> filter BW, jika != 'BW' -> filter non-BW (Full Color)
                $isBw = false;
                if (!empty($categoryId)) {
                    $cat = DB::table('m_categories')->where('id', $categoryId)->first();
                    if ($cat && strtoupper(trim($cat->name)) === 'BW') {
                        $isBw = true;
                    }
                }

                if ($isBw) {
                    $baseMaterialQuery->whereRaw('LOWER(TRIM(c.name)) = ?', ['bw']);
                } else {
                    $baseMaterialQuery->whereRaw('LOWER(TRIM(c.name)) != ?', ['bw']);
                }

                $materials = (clone $baseMaterialQuery)
                    ->when(!empty($targetCategoryIds), fn ($q) => $q->whereIn('m.category_id', $targetCategoryIds))
                    ->select('m.id', 'm.material_name as name', 'c.id as category_id', 'c.name as category_name')
                    ->distinct()
                    ->orderBy('c.name', 'asc')
                    ->orderBy('m.material_name', 'asc')
                    ->get();

                if ($materials->isEmpty()) {
                    $materials = (clone $baseMaterialQuery)
                        ->select('m.id', 'm.material_name as name', 'c.id as category_id', 'c.name as category_name')
                        ->distinct()
                        ->orderBy('c.name', 'asc')
                        ->orderBy('m.material_name', 'asc')
                        ->get();
                }
            }
        }

        $laminations = DB::table('m_laminations as l')
            ->leftJoin('m_digital_lamination_production_cost_details as d', 'd.lamination_id', '=', 'l.id')
            ->leftJoin('m_digital_lamination_production_costs as pc', 'pc.id', '=', 'd.digital_lamination_production_cost_id')
            ->where('l.status', 'Active')
            ->where(function ($q) {
                $q->whereRaw('LOWER(l.name) LIKE ?', ['%a3+%'])
                    ->orWhereNotNull('d.id');
            })
            ->select('l.id', 'l.name')
            ->distinct()
            ->orderBy('l.name', 'asc')
            ->get();

        // Ambil opsi finishing cutting sesuai konfigurasi di master ongkos produksi finishing cutting
        $cuttings = collect();
        if (!$disableCutting && !empty($targetCategoryIds)) {
            // 1. Ambil cutting selain potong yang terdaftar di m_digital_cutting_production_cost_details
            $cuttingItems = DB::table('m_cuttings as c')
                ->join('m_digital_cutting_production_cost_details as d', 'd.cutting_id', '=', 'c.id')
                ->join('m_digital_cutting_production_costs as pc', 'pc.id', '=', 'd.digital_cutting_production_cost_id')
                ->where('c.status', 'Active')
                ->whereIn('d.category_id', $targetCategoryIds)
                ->when($engineId, fn ($q) => $q->where('pc.engine_id', $engineId))
                ->when($purwakartaId, fn ($q) => $q->where('pc.location_id', $purwakartaId))
                ->select('c.id', 'c.name')
                ->distinct()
                ->get();

            // Fallback tanpa filter lokasi jika konfigurasi lokasi purwakarta belum ada
            if ($cuttingItems->isEmpty()) {
                $cuttingItems = DB::table('m_cuttings as c')
                    ->join('m_digital_cutting_production_cost_details as d', 'd.cutting_id', '=', 'c.id')
                    ->join('m_digital_cutting_production_costs as pc', 'pc.id', '=', 'd.digital_cutting_production_cost_id')
                    ->where('c.status', 'Active')
                    ->whereIn('d.category_id', $targetCategoryIds)
                    ->when($engineId, fn ($q) => $q->where('pc.engine_id', $engineId))
                    ->select('c.id', 'c.name')
                    ->distinct()
                    ->get();
            }

            // 2. Cek apakah ada konfigurasi Potong Guillotine untuk kategori ini di m_digital_potong_production_cost_categories
            $hasPotong = DB::table('m_digital_potong_production_cost_categories as pc_cat')
                ->join('m_digital_potong_production_costs as pc', 'pc.id', '=', 'pc_cat.digital_potong_production_cost_id')
                ->whereIn('pc_cat.category_id', $targetCategoryIds)
                ->when($engineId, fn ($q) => $q->where('pc.engine_id', $engineId))
                ->when($purwakartaId, fn ($q) => $q->where('pc.location_id', $purwakartaId))
                ->exists();

            if (!$hasPotong) {
                $hasPotong = DB::table('m_digital_potong_production_cost_categories as pc_cat')
                    ->join('m_digital_potong_production_costs as pc', 'pc.id', '=', 'pc_cat.digital_potong_production_cost_id')
                    ->where('pc_cat.category_id', $categoryId)
                    ->when($engineId, fn ($q) => $q->where('pc.engine_id', $engineId))
                    ->exists();
            }

            if ($hasPotong) {
                $potongCutting = DB::table('m_cuttings')
                    ->where('status', 'Active')
                    ->whereRaw('LOWER(TRIM(name)) = ?', ['potong'])
                    ->select('id', 'name')
                    ->first();

                if ($potongCutting) {
                    $cuttingItems->push($potongCutting);
                }
            }

            $cuttings = $cuttingItems->unique('id')->sortBy('name')->values();
        }

        // Fallback aman: jika kategori belum pernah dikonfigurasi sama sekali di admin (kecuali cutting dinonaktifkan)
        if (!$disableCutting && $cuttings->isEmpty()) {
            $cuttings = DB::table('m_cuttings')
                ->where('status', 'Active')
                ->orderBy('name', 'asc')
                ->get();
        }

        $a3Categories = $materials
            ->filter(fn ($m) => !empty($m->category_id))
            ->unique('category_id')
            ->map(fn ($m) => (object) [
                'id'   => (int) $m->category_id,
                'name' => $m->category_name,
            ])
            ->values();

        return [
            'a3Materials'      => $materials,
            'a3Laminations'    => $laminations,
            'a3Cuttings'       => $cuttings,
            'a3Categories'     => $a3Categories,
            'a3DisableCutting' => $disableCutting,
        ];
    }

    public function getUserLFCategories()
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL ENGINE LARGE FORMAT
        |--------------------------------------------------------------------------
        */

        $engine = DB::table('m_engines')
            ->whereRaw(
                'LOWER(TRIM(name)) = ?',
                ['large format']
            )
            ->whereRaw(
                'LOWER(TRIM(status)) = ?',
                ['active']
            )
            ->first();

        if (!$engine) {
            return response()->json([
                'success' => false,
                'message' => 'Mesin Large Format tidak ditemukan atau tidak aktif.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL KATEGORI
        |--------------------------------------------------------------------------
        */

        $materialCategories = DB::table('m_categories as c')
            ->select([
                'c.id',
                'c.name',
            ])
            ->whereExists(function ($query) use ($engine) {
                $query->select(DB::raw(1))
                    ->from('m_materials as m')
                    ->join(
                        'm_production_cost_details as pcd',
                        'pcd.material_id',
                        '=',
                        'm.id'
                    )
                    ->join(
                        'm_production_costs as pc',
                        'pc.id',
                        '=',
                        'pcd.production_cost_id'
                    )
                    ->whereColumn('m.category_id', 'c.id')
                    ->where('pc.engine_id', $engine->id);
            });

        $displayCategories = DB::table('m_categories as c')
            ->join(
                'm_display_products as dp',
                'dp.category_id',
                '=',
                'c.id'
            )
            ->join(
                'm_display_pricing_rules as dpr',
                'dpr.category_id',
                '=',
                'c.id'
            )
            ->where('dpr.engine_id', $engine->id)
            ->select([
                'c.id',
                'c.name',
            ]);

        $categories = $materialCategories
            ->union($displayCategories)
            ->orderBy('name', 'asc')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    public function getUserMaterials(Request $request)
    {
        $validated = $request->validate([
            'location_id' => [
                'required',
                'integer',
                'exists:m_locations,id',
            ],
            'category_id' => [
                'required',
                'integer',
                'exists:m_categories,id',
            ],
            'vendor_id' => [
                'nullable',
                'integer',
                'exists:m_vendors,id',
            ],
            'display_product_id' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | 1. CEK LOKASI
        |--------------------------------------------------------------------------
        */

        $location = DB::table('m_locations')
            ->where('id', $validated['location_id'])
            ->first();

        if (!$location) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi tidak ditemukan.',
            ], 422);
        }

        $isOutsourcing =
            strtolower(trim($location->name)) === 'outsourcing';

        /*
        |--------------------------------------------------------------------------
        | 2. VALIDASI VENDOR UNTUK OUTSOURCING
        |--------------------------------------------------------------------------
        */

        if ($isOutsourcing && empty($validated['vendor_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor wajib dipilih untuk lokasi Outsourcing.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | 3. CEK KATEGORI
        |--------------------------------------------------------------------------
        */

        $category = DB::table('m_categories')
            ->where('id', $validated['category_id'])
            ->first();

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan.',
            ], 422);
        }

        $isDisplay =
            strtolower(trim($category->name)) === 'display';

        $displayProduct = null;

        if ($isDisplay) {
            if (empty($validated['display_product_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk Display wajib ditentukan.',
                ], 422);
            }

            $displayProduct = DB::table('m_display_products')
                ->where('id', $validated['display_product_id'])
                ->where('category_id', $validated['category_id'])
                ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
                ->first();

            if (!$displayProduct) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk Display tidak ditemukan atau tidak aktif.',
                ], 422);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | 4. QUERY KHUSUS DISPLAY
        |--------------------------------------------------------------------------
        */

        if ($isDisplay) {

            $frameMaterials = DB::table('m_display_product_configurations as dpcfg')

                ->join(
                    'm_display_products as dp',
                    'dp.id',
                    '=',
                    'dpcfg.display_product_id'
                )

                ->join(
                    'm_display_product_prices as dpp',
                    'dpp.display_product_id',
                    '=',
                    'dp.id'
                )

                ->where(
                    'dpcfg.location_id',
                    $validated['location_id']
                )

                ->where(
                    'dp.category_id',
                    $validated['category_id']
                )

                ->where(
                    'dp.id',
                    $displayProduct->id
                )

                ->selectRaw("
                dpcfg.id AS id,
                dpcfg.id AS configuration_id,
                dp.id AS display_product_id,

                dp.display_name,
                dp.length AS display_length,
                dp.width AS display_width,

                dpcfg.location_id,
                dpcfg.engine_id,

                NULL AS component_id,
                'frame' AS component_type,

                NULL AS material_id,
                NULL AS lamination_id,

                dpcfg.cost_rangka,
                dpcfg.cost_finishing,
                dpcfg.total_cost,

                dpp.general_price,
                dpp.division_price,
                dpp.plain_price,

                CONCAT(
                    dp.display_name,
                    ' —+ Rangka'
                ) AS material_name
            ");

            $componentMaterials = DB::table('m_display_product_configurations as dpcfg')

                ->join(
                    'm_display_products as dp',
                    'dp.id',
                    '=',
                    'dpcfg.display_product_id'
                )

                ->join(
                    'm_display_product_component_prices as cpp',
                    'cpp.configuration_id',
                    '=',
                    'dpcfg.id'
                )

                ->join(
                    'm_display_product_components as dpc',
                    'dpc.id',
                    '=',
                    'cpp.component_id'
                )

                ->leftJoin(
                    'm_materials as m',
                    'm.id',
                    '=',
                    'dpc.material_id'
                )

                ->leftJoin(
                    'm_laminations as lam',
                    'lam.id',
                    '=',
                    'dpc.lamination_id'
                )

                ->where(
                    'dpcfg.location_id',
                    $validated['location_id']
                )

                ->where(
                    'dp.category_id',
                    $validated['category_id']
                )

                ->where(
                    'dp.id',
                    $displayProduct->id
                )

                ->where(function ($query) {
                    $query->whereNotNull('dpc.material_id')
                        ->orWhereNotNull('dpc.lamination_id');
                })

                ->selectRaw("
                    dpc.id AS id,
                    dpcfg.id AS configuration_id,
                    dp.id AS display_product_id,

                    dp.display_name,
                    dp.length AS display_length,
                    dp.width AS display_width,

                    dpcfg.location_id,
                    dpcfg.engine_id,

                    dpc.id AS component_id,
                    dpc.component_type,

                    dpc.material_id,
                    dpc.lamination_id,

                    dpcfg.cost_rangka,
                    dpcfg.cost_finishing,
                    dpcfg.total_cost,

                    cpp.general_price,
                    cpp.division_price,
                    cpp.plain_price,

                    CONCAT(
                        dp.display_name,
                        ' —+ ',
                        CASE
                            WHEN dpc.material_id IS NOT NULL
                                AND dpc.lamination_id IS NOT NULL
                                THEN CONCAT(
                                    m.material_name,
                                    ' + ',
                                    lam.name
                                )

                            WHEN dpc.material_id IS NOT NULL
                                THEN m.material_name

                            WHEN dpc.lamination_id IS NOT NULL
                                THEN lam.name

                            ELSE '-'
                        END
                    ) AS material_name
                ");

            $materials = $frameMaterials
                ->unionAll($componentMaterials)
                ->orderBy('material_name', 'asc')
                ->get();

            // dd($materials);
        } else {

            /*
            |--------------------------------------------------------------------------
            | 5. QUERY LARGE FORMAT LAMA
            |--------------------------------------------------------------------------
            | Logika pengambilan material sebelumnya dipertahankan.
            */

            $engine = DB::table('m_engines')
                ->whereRaw(
                    'LOWER(TRIM(name)) = ?',
                    ['large format']
                )
                ->whereRaw(
                    'LOWER(TRIM(status)) = ?',
                    ['active']
                )
                ->first();

            if (!$engine) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mesin Large Format tidak ditemukan atau tidak aktif.',
                ], 422);
            }

            $materials = DB::table('m_materials as m')

                ->join(
                    'm_categories as c',
                    'c.id',
                    '=',
                    'm.category_id'
                )

                ->join(
                    'm_production_costs as pc',
                    'pc.engine_id',
                    '=',
                    DB::raw($engine->id)
                )

                ->join(
                    'm_production_cost_locations as pcl',
                    'pcl.production_cost_id',
                    '=',
                    'pc.id'
                )

                ->join(
                    'm_production_cost_details as pcd',
                    'pcd.production_cost_id',
                    '=',
                    'pc.id'
                )

                ->where(
                    'pcl.location_id',
                    $validated['location_id']
                )

                ->where(
                    'm.category_id',
                    $validated['category_id']
                )

                ->where(
                    'pcd.material_id',
                    '=',
                    DB::raw('m.id')
                );

            if ($isOutsourcing) {
                $materials->where(
                    'pcd.vendor_id',
                    $validated['vendor_id']
                );
            }

            $materials = $materials
                ->select([
                    'm.id',
                    'm.material_name',
                ])
                ->distinct()
                ->orderBy('m.material_name', 'asc')
                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | 6. RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'data' => $materials,
        ]);
    }

    public function getUserMaterialSizes(Request $request)
    {
        $validated = $request->validate([
            'location_id' => [
                'required',
                'integer',
                'exists:m_locations,id',
            ],
            'category_id' => [
                'required',
                'integer',
                'exists:m_categories,id',
            ],
            'material_id' => [
                'required',
                'integer',
                'exists:m_materials,id',
            ],
            'vendor_id' => [
                'nullable',
                'integer',
                'exists:m_vendors,id',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | 1. CEK LOKASI
        |--------------------------------------------------------------------------
        */

        $location = DB::table('m_locations')
            ->where(
                'id',
                $validated['location_id']
            )
            ->first();

        if (!$location) {
            return response()->json([
                'success' => false,
                'message' => 'Lokasi tidak ditemukan.',
            ], 422);
        }

        $isOutsourcing =
            strtolower(trim($location->name)) === 'outsourcing';


        /*
        |--------------------------------------------------------------------------
        | 2. VALIDASI VENDOR UNTUK OUTSOURCING
        |--------------------------------------------------------------------------
        */

        if (
            $isOutsourcing &&
            empty($validated['vendor_id'])
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor wajib dipilih untuk lokasi Outsourcing.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | 3. AMBIL ENGINE LARGE FORMAT
        |--------------------------------------------------------------------------
        */

        $engine = DB::table('m_engines')
            ->whereRaw(
                'LOWER(TRIM(name)) = ?',
                ['large format']
            )
            ->whereRaw(
                'LOWER(TRIM(status)) = ?',
                ['active']
            )
            ->first();

        if (!$engine) {
            return response()->json([
                'success' => false,
                'message' => 'Mesin Large Format tidak ditemukan atau tidak aktif.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | 4. AMBIL MATERIAL SIZE
        |--------------------------------------------------------------------------
        */

        $materialSizes = DB::table(
            'm_production_cost_detail_widths as pcdw'
        )

            // Material Size
            ->join(
                'm_material_sizes as ms',
                'ms.id',
                '=',
                'pcdw.material_size_id'
            )

            // Production Cost Detail
            ->join(
                'm_production_cost_details as pcd',
                'pcd.id',
                '=',
                'pcdw.production_cost_detail_id'
            )

            // Production Cost Header
            ->join(
                'm_production_costs as pc',
                'pc.id',
                '=',
                'pcd.production_cost_id'
            )

            // Production Cost Location
            ->join(
                'm_production_cost_locations as pcl',
                'pcl.production_cost_id',
                '=',
                'pc.id'
            )

            // Material
            ->join(
                'm_materials as m',
                'm.id',
                '=',
                'pcd.material_id'
            )

            ->where(
                'pc.engine_id',
                $engine->id
            )

            ->where(
                'pcl.location_id',
                $validated['location_id']
            )

            ->where(
                'm.category_id',
                $validated['category_id']
            )

            ->where(
                'm.id',
                $validated['material_id']
            );


        /*
        |--------------------------------------------------------------------------
        | 5. FILTER VENDOR KHUSUS OUTSOURCING
        |--------------------------------------------------------------------------
        */

        if ($isOutsourcing) {
            $materialSizes->where(
                'pcd.vendor_id',
                $validated['vendor_id']
            );
        }


        /*
        |--------------------------------------------------------------------------
        | 6. HASIL MATERIAL SIZE
        |--------------------------------------------------------------------------
        */

        $materialSizes = $materialSizes
            ->select([
                'ms.id',
                'ms.width',
                'ms.unit',
            ])
            ->distinct()
            ->orderBy(
                'ms.width',
                'asc'
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | 7. RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'success' => true,
            'data' => $materialSizes,
        ]);
    }

    public function getUserLaminations(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:m_locations,id',
            'category_id' => 'required|exists:m_categories,id',
        ]);

        try {
            // Ambil Engine Large Format yang aktif
            $engine = DB::table('m_engines')
                ->whereRaw('LOWER(TRIM(name)) = ?', ['large format'])
                ->where('status', 'Active')
                ->first();

            if (!$engine) {
                return response()->json([
                    'success' => false,
                    'message' => 'Engine Large Format tidak ditemukan atau tidak aktif.',
                ], 404);
            }

            $laminations = DB::table('m_lamination_production_cost_details as lpcd')
                ->join('m_production_costs as pc', 'pc.id', '=', 'lpcd.production_cost_id')
                ->join('m_production_cost_locations as pcl', 'pcl.production_cost_id', '=', 'pc.id')
                ->join('m_production_cost_categories as pcc', 'pcc.production_cost_id', '=', 'pc.id')
                ->join('m_laminations as l', 'l.id', '=', 'lpcd.lamination_id')
                ->where('pc.engine_id', $engine->id)
                ->where('pcl.location_id', $request->location_id)
                ->where('pcc.category_id', $request->category_id)
                ->where('l.status', 'Active')
                ->select(
                    'l.id',
                    'l.name'
                )
                ->distinct()
                ->orderBy('l.name')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $laminations,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data laminasi.',
            ], 500);
        }
    }

    public function getUserLaminationSizes(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:m_locations,id',
            'category_id' => 'required|exists:m_categories,id',
            'lamination_id' => 'required|exists:m_laminations,id',
        ]);

        try {
            // Ambil Engine Large Format yang aktif
            $engine = DB::table('m_engines')
                ->whereRaw('LOWER(TRIM(name)) = ?', ['large format'])
                ->where('status', 'Active')
                ->first();

            if (!$engine) {
                return response()->json([
                    'success' => false,
                    'message' => 'Engine Large Format tidak ditemukan atau tidak aktif.',
                ], 404);
            }

            $sizes = DB::table('m_lamination_production_cost_detail_sizes as lpcds')
                ->join(
                    'm_lamination_production_cost_details as lpcd',
                    'lpcd.id',
                    '=',
                    'lpcds.lamination_production_cost_detail_id'
                )
                ->join(
                    'm_production_costs as pc',
                    'pc.id',
                    '=',
                    'lpcd.production_cost_id'
                )
                ->join(
                    'm_production_cost_locations as pcl',
                    'pcl.production_cost_id',
                    '=',
                    'pc.id'
                )
                ->join(
                    'm_production_cost_categories as pcc',
                    'pcc.production_cost_id',
                    '=',
                    'pc.id'
                )
                ->join(
                    'm_lamination_sizes as ls',
                    'ls.id',
                    '=',
                    'lpcds.lamination_size_id'
                )
                ->where('pc.engine_id', $engine->id)
                ->where('pcl.location_id', $request->location_id)
                ->where('pcc.category_id', $request->category_id)
                ->where('lpcd.lamination_id', $request->lamination_id)
                ->select(
                    'ls.id',
                    'ls.width',
                    'ls.length',
                    'ls.unit'
                )
                ->distinct()
                ->orderBy('ls.width')
                ->orderBy('ls.length')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $sizes,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil ukuran laminasi.',
            ], 500);
        }
    }
}
