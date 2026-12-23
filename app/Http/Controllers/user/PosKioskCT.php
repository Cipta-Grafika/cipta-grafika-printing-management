<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Controllers\admin\CetakiaQuotationCT;
use App\Services\CetakiaApiService;
use App\Support\A3PlusImposition;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class PosKioskCT extends Controller
{
    protected CetakiaApiService $cetakiaService;

    public function __construct(CetakiaApiService $cetakiaService)
    {
        $this->cetakiaService = $cetakiaService;
    }
    /**
     * Render the standalone touchscreen POS Self-Order Kiosk view
     * populated with live database products and their sample gallery images.
     */
    public function index(): Response
    {
        return response()
            ->view('pos.index', $this->buildKioskPayload())
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    /**
     * Return fresh POS catalog, pricing masters, sales users, and CSRF token
     * so kiosk staff can refresh data in-place without exiting fullscreen.
     */
    public function refreshData(): JsonResponse
    {
        return response()->json(array_merge([
            'success' => true,
            'csrf_token' => csrf_token(),
        ], $this->buildKioskPayload()));
    }

    /**
     * Build live POS catalog, categories, pricing masters, and Cetakia sales users.
     */
    private function buildKioskPayload(): array
    {
        // 1. Fetch all active display/merchandise/corporate/form products
        $displayRows = DB::table('m_display_products as p')
            ->join('m_categories as c', 'c.id', '=', 'p.category_id')
            ->leftJoin('m_display_product_configurations as pc', 'pc.display_product_id', '=', 'p.id')
            ->leftJoin('m_engines as e', 'e.id', '=', 'pc.engine_id')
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
            ->orderBy('p.display_name', 'asc')
            ->orderBy('p.id', 'asc')
            ->get();

        $displayIds = $displayRows->pluck('id')->all();
        $displayImagesByProduct = [];
        if (!empty($displayIds)) {
            $imgRows = DB::table('m_display_product_images')
                ->whereIn('display_product_id', $displayIds)
                ->orderByDesc('is_primary')
                ->orderBy('id')
                ->get(['id', 'display_product_id']);

            foreach ($imgRows as $img) {
                $displayImagesByProduct[$img->display_product_id][] = route('user_display_image', $img->id);
            }
        }

        $displayItems = $displayRows->flatMap(function ($row) use ($displayImagesByProduct) {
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

            if ($isCorporateId) {
                $posCat = 'corporate';
                $tag = 'Identitas Korporat';
                $icon = 'bi-person-vcard-fill';
            } elseif ($isAdministrativeForm) {
                $posCat = 'form';
                $tag = 'Formulir Administrasi';
                $icon = 'bi-journal-text';
            } elseif ($isMerchandise) {
                $posCat = 'merch';
                $tag = 'Souvenir';
                $icon = 'bi-gift-fill';
            } else {
                $posCat = 'display';
                $tag = 'Display';
                $icon = 'bi-easel2-fill';
            }

            $merchType = null;
            $displayEngineType = null;
            if (str_contains($nameLower, 'lanyard')) {
                $merchType = 'lanyard';
            } elseif (str_contains($nameLower, 'papan nama') || str_contains($nameLower, 'name tag')) {
                $merchType = 'nametag';
            } elseif (str_contains($nameLower, 'plakat')) {
                $merchType = 'plakat';
            } elseif (str_contains($nameLower, 'nota')) {
                $merchType = 'nota';
            } elseif (str_contains($nameLower, 'mug')) {
                $merchType = 'mug';
            } elseif (str_contains($nameLower, 'pvc') || str_contains($nameLower, 'kta')) {
                $merchType = 'pvccard';
            } elseif ((str_contains($nameLower, 'akrilik') && str_contains($nameLower, 'uv')) || str_contains($nameLower, 'gantungan kunci')) {
                $merchType = 'akrilikuv';
            } elseif ($posCat === 'display') {
                if (str_contains($nameLower, 'brosur') || str_contains($nameLower, 'flyer')) {
                    $displayEngineType = 'brochure';
                } elseif (str_contains($nameLower, 'kalender')) {
                    $displayEngineType = 'calendar';
                } elseif (strtolower(trim($row->engine_name ?? '')) === 'digital print a3+') {
                    $displayEngineType = 'display_a3';
                } else {
                    $displayEngineType = 'display_lf';
                }
            }

            $akrilikGroup = null;
            if ($merchType === 'akrilikuv') {
                if (str_contains($nameLower, 'akrilik') && str_contains($nameLower, 'gantungan')) {
                    $imgs = $displayImagesByProduct[$row->id] ?? [];
                    $baseItem = [
                        'source_type' => 'display',
                        'display_id' => (int) $row->id,
                        'engine_id' => $row->engine_id !== null ? (int) $row->engine_id : null,
                        'category_id' => (int) $row->category_id,
                        'category' => 'merch',
                        'merch_type' => 'akrilikuv',
                        'display_engine_type' => null,
                        'package_qty' => (int) ($row->package_qty ?? 1),
                        'package_unit' => $row->package_unit ?: 'pcs',
                        'tag' => 'Souvenir',
                        'icon' => 'bi-gift-fill',
                        'images' => $imgs,
                    ];

                    return [
                        array_merge($baseItem, [
                            'id' => 'display-' . $row->id . '-akrilik',
                            'akrilik_group' => 'akrilik',
                            'name' => 'Akrilik UV',
                            'desc' => 'Souvenir · Standee & Cetak Akrilik UV',
                            'detail_url' => route('user_product_details', [
                                'type' => 'display',
                                'id' => (int) $row->id,
                                'variant_group' => 'akrilik',
                            ]),
                        ]),
                        array_merge($baseItem, [
                            'id' => 'display-' . $row->id . '-ganci',
                            'akrilik_group' => 'ganci',
                            'name' => 'Gantungan Kunci Custom',
                            'desc' => 'Souvenir · Acrylic 1/2 Muka & Plastik',
                            'detail_url' => route('user_product_details', [
                                'type' => 'display',
                                'id' => (int) $row->id,
                                'variant_group' => 'ganci',
                            ]),
                        ]),
                    ];
                }
                $akrilikGroup = str_contains($nameLower, 'gantungan') ? 'ganci' : 'akrilik';
            }

            return [[
                'id' => 'display-' . $row->id,
                'source_type' => 'display',
                'display_id' => (int) $row->id,
                'engine_id' => $row->engine_id !== null ? (int) $row->engine_id : null,
                'category_id' => (int) $row->category_id,
                'category' => $posCat,
                'merch_type' => $merchType,
                'akrilik_group' => $akrilikGroup,
                'display_engine_type' => $displayEngineType,
                'package_qty' => (int) ($row->package_qty ?? 1),
                'package_unit' => $row->package_unit ?: 'pcs',
                'tag' => $tag,
                'name' => $row->display_name,
                'desc' => $desc,
                'icon' => $icon,
                'images' => $displayImagesByProduct[$row->id] ?? [],
                'detail_url' => route('user_product_details', [
                    'type' => 'display',
                    'id' => (int) $row->id,
                ]),
            ]];
        });

        // 2. Fetch all active custom sample products (multi-category support) and their gallery images
        $sampleProductRows = DB::table('m_sample_products as sp')
            ->join('m_engines as e', 'e.id', '=', 'sp.engine_id')
            ->where('e.status', 'Active')
            ->where('sp.status', 'Active')
            ->select(
                'sp.id as sample_product_id',
                'sp.engine_id',
                'sp.title',
                'sp.disable_cutting',
                'e.name as engine_name'
            )
            ->orderBy('sp.title', 'asc')
            ->orderBy('e.name', 'asc')
            ->get();

        $spIds = $sampleProductRows->pluck('sample_product_id')->all();
        $spCats = !empty($spIds)
            ? DB::table('m_sample_product_categories as spc')
                ->join('m_categories as c', 'c.id', '=', 'spc.category_id')
                ->whereIn('spc.sample_product_id', $spIds)
                ->orderBy('spc.id')
                ->select('spc.sample_product_id', 'c.id as category_id', 'c.name as category_name')
                ->get()
                ->groupBy('sample_product_id')
            : collect();

        $galleryBySampleProduct = !empty($spIds)
            ? DB::table('m_sample_galleries')
                ->whereIn('sample_product_id', $spIds)
                ->orderByDesc('is_primary')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'sample_product_id'])
                ->groupBy('sample_product_id')
            : collect();

        $galleryItems = $sampleProductRows->map(function ($sp) use ($spCats, $galleryBySampleProduct) {
            $cats = $spCats->get($sp->sample_product_id, collect());
            $firstCat = $cats->first();
            $catIds = $cats->pluck('category_id')->map(fn ($id) => (int) $id)->values()->all();
            $catNames = $cats->pluck('category_name')->values()->all();
            $primaryCatId = $firstCat ? (int) $firstCat->category_id : 0;
            $categoryLabel = !empty($catNames) ? implode(', ', $catNames) : 'Custom';
            $title = trim((string) ($sp->title ?? '')) !== '' ? trim((string) $sp->title) : $categoryLabel;

            $imgRows = $galleryBySampleProduct->get($sp->sample_product_id, collect());
            if ($imgRows->isEmpty() && !empty($catIds)) {
                $imgRows = DB::table('m_sample_galleries')
                    ->where('engine_id', $sp->engine_id)
                    ->whereIn('category_id', $catIds)
                    ->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get(['id']);
            }
            $images = $imgRows->map(fn ($img) => route('user_gallery_image', $img->id))->values()->all();

            $engineLower = strtolower($sp->engine_name ?? '');
            $isA3 = str_contains($engineLower, 'a3') || str_contains($engineLower, 'digital print');
            $posCat = $isA3 ? 'a3plus' : 'lf';
            $icon = $isA3 ? 'bi-printer-fill' : 'bi-aspect-ratio-fill';

            $isSticker = str_contains(strtolower($title . ' ' . $categoryLabel), 'stiker') ||
                str_contains(strtolower($title . ' ' . $categoryLabel), 'sticker') ||
                in_array(221, $catIds, true);
            $isBw = $cats->contains(fn ($c) => strtoupper(trim($c->category_name ?? '')) === 'BW');

            return [
                'id' => 'sample-' . $sp->sample_product_id,
                'sample_product_id' => (int) $sp->sample_product_id,
                'source_type' => 'gallery',
                'display_id' => null,
                'engine_id' => (int) $sp->engine_id,
                'category_id' => $primaryCatId,
                'category_ids' => $catIds,
                'categories' => $cats->map(fn ($c) => [
                    'id' => (int) $c->category_id,
                    'name' => $c->category_name,
                ])->values()->all(),
                'category_name' => $categoryLabel,
                'disable_cutting' => (bool) ($sp->disable_cutting ?? false),
                'category' => $posCat,
                'merch_type' => null,
                'display_engine_type' => $isA3 ? 'a3plus_sheet' : 'lf_roll',
                'is_sticker' => $isSticker,
                'is_bw' => $isBw,
                'tag' => $sp->engine_name ?: 'Large Format',
                'name' => $title,
                'desc' => 'Contoh hasil cetak ' . $title . ' dengan ' . $sp->engine_name . '.',
                'icon' => $icon,
                'images' => $images,
                'detail_url' => route('user_product_details', [
                    'type' => 'gallery',
                    'sample_product_id' => (int) $sp->sample_product_id,
                    'engine_id' => (int) $sp->engine_id,
                    'category_id' => $primaryCatId,
                ]),
            ];
        });

        $products = $displayItems
            ->concat($galleryItems)
            ->sortBy(fn ($item) => mb_strtolower($item['name'] . ' ' . ($item['tag'] ?? '')))
            ->values()
            ->all();

        $categories = [
            ['id' => 'all', 'name' => 'Semua Produk', 'icon' => 'bi-grid-fill'],
            ['id' => 'a3plus', 'name' => 'Cetak Lembaran (A3+)', 'icon' => 'bi-printer-fill'],
            ['id' => 'lf', 'name' => 'Spanduk & Format Besar', 'icon' => 'bi-aspect-ratio-fill'],
            ['id' => 'display', 'name' => 'Display Promosi', 'icon' => 'bi-easel2-fill'],
            ['id' => 'corporate', 'name' => 'Identitas Korporat', 'icon' => 'bi-person-vcard-fill'],
            ['id' => 'form', 'name' => 'Formulir Administrasi', 'icon' => 'bi-journal-text'],
            ['id' => 'merch', 'name' => 'Souvenir & Merchandise', 'icon' => 'bi-gift-fill'],
        ];

        $merchPricing = [
            'lanyard' => DB::table('m_lanyard_pricings')
                ->where('status', 'active')
                ->orderBy('width_type', 'asc')
                ->orderBy('package_type', 'asc')
                ->orderBy('min_qty', 'asc')
                ->get(),
            'nametag' => DB::table('m_name_tag_pricings')
                ->where('status', 'active')
                ->orderBy('id', 'asc')
                ->get(),
            'plakat' => DB::table('m_plakat_pricings')
                ->where('status', 'active')
                ->orderBy('material_type', 'asc')
                ->orderBy('thickness', 'asc')
                ->orderBy('base_type', 'asc')
                ->get(),
            'nota' => DB::table('m_nota_pricings')
                ->where('status', 'active')
                ->orderBy('paper_type', 'asc')
                ->orderBy('ply_count', 'asc')
                ->orderBy('ink_count', 'asc')
                ->get(),
            'mug' => DB::table('m_mug_pricings')
                ->where('status', 'active')
                ->orderBy('min_qty', 'asc')
                ->get(),
            'pvccard' => DB::table('m_pvc_card_pricings')
                ->where('status', 'active')
                ->orderBy('min_qty', 'asc')
                ->get(),
            'akrilikuv' => DB::table('m_akrilik_uv_pricings')
                ->where('status', 'active')
                ->orderBy('min_qty', 'asc')
                ->orderBy('id', 'asc')
                ->get(),
        ];

        $purwakarta = DB::table('m_locations')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['purwakarta'])
            ->first();

        $displayMasterData = [
            'location_id' => $purwakarta ? (int) $purwakarta->id : 54,
            'brochureProducts' => DB::table('m_offset_products')
                ->whereIn('product_name', ['Brosur A5', 'Brosur A4'])
                ->orderBy('id', 'desc')
                ->get(),
            'brochureMaterials' => DB::table('m_offset_plano_materials')
                ->whereRaw('LOWER(status) = ?', ['active'])
                ->orderBy('id')
                ->get(),
            'calendarProducts' => DB::table('m_calendar_products')
                ->where('status', 'active')
                ->orderBy('calendar_type', 'asc')
                ->orderBy('id', 'asc')
                ->get(),
            'calendarMaterials' => DB::table('m_calendar_materials')
                ->where('status', 'active')
                ->orderBy('id', 'asc')
                ->get(),
        ];

        $salesUsers = [];
        try {
            $salesUsers = $this->cetakiaService->filterAllowedPublicSalesUsers(
                $this->cetakiaService->getSalesUsers()
            );
        } catch (\Throwable $e) {
            $salesUsers = [];
        }

        return [
            'posProducts' => $products,
            'posCategories' => $categories,
            'merchPricing' => $merchPricing,
            'displayMasterData' => $displayMasterData,
            'salesUsers' => $salesUsers,
        ];
    }

    /**
     * Return Digital Print A3+ master options (materials, laminations, cuttings)
     * scoped to the selected gallery category/categories & engine at Purwakarta location.
     */
    public function a3PlusOptions(Request $request): JsonResponse
    {
        $categoryId = $request->integer('category_id') ?: null;
        $engineId = $request->integer('engine_id') ?: null;
        $sampleProductId = $request->integer('sample_product_id') ?: null;

        $categoryIds = collect(explode(',', (string) $request->input('category_ids', '')))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v > 0)
            ->values();

        if ($sampleProductId && $categoryIds->isEmpty()) {
            $categoryIds = DB::table('m_sample_product_categories')
                ->where('sample_product_id', $sampleProductId)
                ->orderBy('id')
                ->pluck('category_id')
                ->map(fn ($id) => (int) $id)
                ->values();
        }

        if ($categoryIds->isEmpty() && $categoryId) {
            $categoryIds = collect([(int) $categoryId]);
        }

        $purwakarta = DB::table('m_locations')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['purwakarta'])
            ->first();
        $purwakartaId = $purwakarta ? (int) $purwakarta->id : 54;

        $hasBwCategory = false;
        if ($categoryIds->isNotEmpty()) {
            $hasBwCategory = DB::table('m_categories')
                ->whereIn('id', $categoryIds->all())
                ->whereRaw('UPPER(TRIM(name)) = ?', ['BW'])
                ->exists();
        }

        $baseMaterialQuery = DB::table('m_materials as m')
            ->join('m_categories as c', 'c.id', '=', 'm.category_id')
            ->join('m_digital_production_cost_details as d', 'd.material_id', '=', 'm.id')
            ->join('m_digital_production_costs as pc', 'pc.id', '=', 'd.digital_production_cost_id')
            ->where('pc.location_id', $purwakartaId)
            ->where('m.status', 'Active');

        if (!$hasBwCategory) {
            $baseMaterialQuery->whereRaw('LOWER(TRIM(c.name)) != ?', ['bw']);
        }

        $materials = (clone $baseMaterialQuery)
            ->when($categoryIds->isNotEmpty(), fn ($q) => $q->whereIn('m.category_id', $categoryIds->all()))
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

        $categories = $materials
            ->groupBy('category_id')
            ->map(function ($group, $catId) {
                $first = $group->first();
                return [
                    'id' => (int) $catId,
                    'name' => $first->category_name ?? 'Kategori',
                    'count' => $group->count(),
                ];
            })
            ->values();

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
            ->get()
            ->flatMap(function ($lam) {
                return [
                    ['value' => $lam->id . '_1', 'label' => $lam->name . ' (1 Sisi)'],
                    ['value' => $lam->id . '_2', 'label' => $lam->name . ' (2 Sisi)'],
                ];
            })
            ->values();

        $cuttings = collect();
        if ($categoryIds->isNotEmpty()) {
            $cuttingItems = DB::table('m_cuttings as c')
                ->join('m_digital_cutting_production_cost_details as d', 'd.cutting_id', '=', 'c.id')
                ->join('m_digital_cutting_production_costs as pc', 'pc.id', '=', 'd.digital_cutting_production_cost_id')
                ->where('c.status', 'Active')
                ->whereIn('d.category_id', $categoryIds->all())
                ->when($engineId, fn ($q) => $q->where('pc.engine_id', $engineId))
                ->when($purwakartaId, fn ($q) => $q->where('pc.location_id', $purwakartaId))
                ->select('c.id', 'c.name')
                ->distinct()
                ->get();

            if ($cuttingItems->isEmpty()) {
                $cuttingItems = DB::table('m_cuttings as c')
                    ->join('m_digital_cutting_production_cost_details as d', 'd.cutting_id', '=', 'c.id')
                    ->join('m_digital_cutting_production_costs as pc', 'pc.id', '=', 'd.digital_cutting_production_cost_id')
                    ->where('c.status', 'Active')
                    ->whereIn('d.category_id', $categoryIds->all())
                    ->when($engineId, fn ($q) => $q->where('pc.engine_id', $engineId))
                    ->select('c.id', 'c.name')
                    ->distinct()
                    ->get();
            }

            $hasPotong = DB::table('m_digital_potong_production_cost_categories as pc_cat')
                ->join('m_digital_potong_production_costs as pc', 'pc.id', '=', 'pc_cat.digital_potong_production_cost_id')
                ->whereIn('pc_cat.category_id', $categoryIds->all())
                ->when($engineId, fn ($q) => $q->where('pc.engine_id', $engineId))
                ->when($purwakartaId, fn ($q) => $q->where('pc.location_id', $purwakartaId))
                ->exists();

            if (!$hasPotong) {
                $hasPotong = DB::table('m_digital_potong_production_cost_categories as pc_cat')
                    ->join('m_digital_potong_production_costs as pc', 'pc.id', '=', 'pc_cat.digital_potong_production_cost_id')
                    ->whereIn('pc_cat.category_id', $categoryIds->all())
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

        if ($cuttings->isEmpty()) {
            $cuttings = DB::table('m_cuttings')
                ->where('status', 'Active')
                ->orderBy('name', 'asc')
                ->get(['id', 'name']);
        }

        $formattedCuttings = $cuttings->map(function ($cut) {
            $lower = strtolower(trim($cut->name));
            $isPotong = $lower === 'potong';
            $desc = '';
            if ($isPotong) {
                $desc = ' Lurus (Guillotine)';
            } elseif (str_contains($lower, 'kiss')) {
                $desc = ' (Stiker Setengah Putus)';
            } elseif (str_contains($lower, 'die')) {
                $desc = ' (Stiker Putus)';
            } elseif (str_contains($lower, 'perforasi')) {
                $desc = ' (Garis Cacah)';
            }

            return [
                'value' => $isPotong ? 'potong' : (string) $cut->id,
                'label' => $cut->name . $desc,
                'raw_name' => $cut->name,
                'gap_cm' => $isPotong ? 0.0 : A3PlusImposition::gapCmFromName($cut->name),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'materials' => $materials,
            'categories' => $categories,
            'laminations' => $laminations,
            'cuttings' => $formattedCuttings,
        ]);
    }

    /**
     * Return paginated/searchable Cetakia customers for POS receipt/quotation form.
     */
    public function cetakiaCustomers(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->input('page', 1));
        $limit = max(1, min(100, (int) $request->input('limit', 30)));
        $keyword = (string) ($request->input('keyword') ?? $request->input('q') ?? '');

        return response()->json($this->cetakiaService->getCustomersPaginated($page, $limit, $keyword));
    }

    /**
     * Dispatch POS multi-item cart to Cetakia Quotation via shared CetakiaQuotationCT::store().
     */
    public function sendQuotation(Request $request): JsonResponse
    {
        return app(CetakiaQuotationCT::class)->store($request);
    }

    /**
     * Refresh CSRF token for long-running POS kiosk tabs to prevent HTTP 419 mismatches.
     */
    public function csrfToken(): JsonResponse
    {
        return response()->json([
            'token' => csrf_token(),
        ]);
    }
}
