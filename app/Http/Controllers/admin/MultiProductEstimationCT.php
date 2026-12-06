<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Services\CetakiaApiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MultiProductEstimationCT extends Controller
{
    public function create()
    {
        // =================================================================
        // 1. DATA GLOBAL (INFORMASI PELANGGAN & LOKASI)
        // =================================================================
        $locations = DB::table('m_locations')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('name', 'asc')
            ->get();

        $data['locations'] = $locations;
        $defaultLocationId = $locations->first()->id ?? null;

        $cetakiaService = app(CetakiaApiService::class);
        $data['customers'] = $cetakiaService->getCustomers();
        $data['salesUsers'] = $cetakiaService->getSalesUsers();

        // Ambil mapping Unit Cetakia (Lembar, Pcs, Meter, dll.)
        $cetakiaUnits = $cetakiaService->getUnits();
        $lembarUnitId = '019b8a5f-486a-7779-a895-9cbfce459ae8';
        foreach ($cetakiaUnits as $u) {
            $uName = strtolower(trim($u['unit_name'] ?? ''));
            $uCode = strtolower(trim($u['unit_code'] ?? ''));
            if ($uName === 'lembar' || $uCode === 'lbr') {
                $lembarUnitId = $u['id'];
                break;
            }
        }
        $data['cetakiaLembarUnitId'] = $lembarUnitId;

        $pcsUnitId = '019b8a5f-0400-77c0-aeac-3f9eeaed8889';
        $rimUnitId = '019b8a5f-2942-7383-be6b-a7984193d8ab';
        $m2UnitId  = $lembarUnitId;
        foreach ($cetakiaUnits as $u) {
            $uName = strtolower(trim($u['unit_name'] ?? ''));
            $uCode = strtolower(trim($u['unit_code'] ?? ''));
            if ($uName === 'pcs' || $uCode === 'pcs') {
                $pcsUnitId = $u['id'];
            } elseif ($uName === 'rim' || $uCode === 'rim') {
                $rimUnitId = $u['id'];
            } elseif (in_array($uName, ['meter', 'm2', 'meter persegi'], true) || in_array($uCode, ['m', 'm2'], true)) {
                $m2UnitId = $u['id'];
            }
        }
        $data['cetakiaUnitMap'] = [
            'lbr' => $lembarUnitId,
            'pcs' => $pcsUnitId,
            'rim' => $rimUnitId,
            'm2'  => $m2UnitId,
        ];

        // =================================================================
        // 2. DATA MODUL: DIGITAL PRINT A3+
        // =================================================================
        // Kecualikan kategori khusus Large Format
        $lfCategoryIds = DB::table('m_categories as c')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('m_materials as m')
                    ->join('m_production_cost_details as pcd', 'pcd.material_id', '=', 'm.id')
                    ->join('m_production_costs as pc', 'pc.id', '=', 'pcd.production_cost_id')
                    ->join('m_engines as e', 'e.id', '=', 'pc.engine_id')
                    ->whereColumn('m.category_id', 'c.id')
                    ->where('e.name', 'ILIKE', '%large format%');
            })
            ->pluck('id')
            ->toArray();

        $data['categories'] = DB::table('m_categories as c')
            ->whereNotIn('c.id', $lfCategoryIds)
            ->orderBy('c.name', 'asc')
            ->get();

        $data['laminations'] = DB::table('m_laminations as l')
            ->leftJoin('m_digital_lamination_production_cost_details as d', 'd.lamination_id', '=', 'l.id')
            ->leftJoin('m_digital_lamination_production_costs as pc', 'pc.id', '=', 'd.digital_lamination_production_cost_id')
            ->whereRaw('LOWER(TRIM(l.status)) = ?', ['active'])
            ->where(function ($q) {
                $q->whereRaw('LOWER(l.name) LIKE ?', ['%a3+%'])
                    ->orWhereNotNull('d.id');
            })
            ->select(
                'l.id',
                'l.name',
                'd.paper_cost',
                'd.click_cost',
                'd.single_print_cost',
                'd.double_print_cost',
                'pc.location_id'
            )
            ->distinct()
            ->orderBy('l.name', 'asc')
            ->get();

        $data['cuttings'] = DB::table('m_cuttings')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('name', 'asc')
            ->get();

        // Price List A3+ (Lembaran & Paket Display) langsung memanggil method internal controller ini
        $data['digitalPriceList'] = $this->buildDigitalPriceListData($defaultLocationId);
        $data['displayPriceList'] = $this->buildDisplayPriceListData($defaultLocationId);


        // large format
        // =================================================================
        // 3. DATA MODUL: LARGE FORMAT
        // =================================================================
        $data['vendors'] = DB::table('m_vendors')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('name', 'asc')
            ->get();

        $data['lfPriceList'] = $this->buildLargeFormatPriceListData($defaultLocationId);
        $data['lfDisplayPriceList'] = $this->buildDisplayPriceListData($defaultLocationId, 'large format');

        // =================================================================
        // 4. DATA MODUL: BROSUR & FLAYER (OFFSET & DIGITAL A3+)
        // =================================================================
        $data['offsetProducts'] = DB::table('m_offset_products')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('product_name', 'asc')
            ->get();

        $data['planoMaterials'] = DB::table('m_offset_plano_materials')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('material_name', 'asc')
            ->get();

        $pricingRule = DB::table('m_offset_pricing_rules')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->first();
        if (!$pricingRule) {
            $pricingRule = DB::table('m_offset_pricing_rules')->first();
        }
        $data['pricingRule'] = $pricingRule;

        // =================================================================
        // 5. DATA MODUL: KALENDER (DINDING & MEJA)
        // =================================================================
        $data['calendarProducts'] = DB::table('m_calendar_products')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('id', 'asc')
            ->get();

        $data['calendarMaterials'] = DB::table('m_calendar_materials')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('id', 'asc')
            ->get();

        // =================================================================
        // 6. DATA MODUL: MERCHANDISE, IDENTITAS & FORM ADMINISTRASI
        // =================================================================
        $data['lanyardTiers'] = DB::table('m_lanyard_pricings')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('width_type', 'asc')
            ->orderBy('package_type', 'asc')
            ->orderBy('min_qty', 'asc')
            ->get();

        $data['nameTagItems'] = DB::table('m_name_tag_pricings')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('id', 'asc')
            ->get();

        $data['plakatItems'] = DB::table('m_plakat_pricings')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('material_type', 'asc')
            ->orderBy('thickness', 'asc')
            ->orderBy('base_type', 'asc')
            ->orderBy('box_type', 'asc')
            ->get();

        $data['notaItems'] = DB::table('m_nota_pricings')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('paper_type', 'asc')
            ->orderBy('ply_count', 'asc')
            ->orderBy('ink_count', 'asc')
            ->get();

        $data['mugItems'] = DB::table('m_mug_pricings')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('min_qty', 'asc')
            ->get();

        $data['pvcCardItems'] = DB::table('m_pvc_card_pricings')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('min_qty', 'asc')
            ->get();

        $data['akrilikUvItems'] = DB::table('m_akrilik_uv_pricings')
            ->whereRaw('LOWER(TRIM(status)) = ?', ['active'])
            ->orderBy('id', 'asc')
            ->get();
        return view('admin.estimation.multi-product.create', $data);
    }

    /**
     * Endpoint AJAX untuk mengambil data Price List Digital Print A3+
     */
    public function getPriceListA3plus(Request $request)
    {
        $locationId = $request->query('location_id');
        $data = $this->buildDigitalPriceListData($locationId);
        $data['display'] = $this->buildDisplayPriceListData($locationId);

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    /**
     * Helper untuk mengambil dan menyusun data Price List Digital Print A3+
     */
    private function buildDigitalPriceListData($locationId = null)
    {
        $query = DB::table('m_digital_production_costs as pc')
            ->join('m_engines as e', 'e.id', '=', 'pc.engine_id')
            ->whereRaw('LOWER(TRIM(e.name)) = ?', ['digital print a3+']);

        if (!empty($locationId)) {
            $cost = (clone $query)->where('pc.location_id', $locationId)->select('pc.id', 'pc.location_id')->first();
            if (!$cost) {
                $cost = $query->select('pc.id', 'pc.location_id')->first();
            }
        } else {
            $cost = $query->select('pc.id', 'pc.location_id')->first();
        }

        if (!$cost) {
            return [
                'tierLabels' => [],
                'priceGroups' => [],
                'categories' => [],
                'categoryMarkups' => [],
                'details' => [],
            ];
        }

        $costDetails = DB::table('m_digital_production_cost_details as d')
            ->join('m_materials as m', 'm.id', '=', 'd.material_id')
            ->join('m_categories as c', 'c.id', '=', 'm.category_id')
            ->where('d.digital_production_cost_id', $cost->id)
            ->where('m.status', 'Active')
            ->select(
                'd.id',
                'd.material_id',
                'm.material_name',
                'c.id as category_id',
                'c.name as category_name',
                'd.paper_cost',
                'd.click_cost',
                'd.single_print_cost',
                'd.double_print_cost'
            )
            ->orderBy('c.name', 'asc')
            ->orderBy('m.material_name', 'asc')
            ->get();

        $costPrices = DB::table('m_digital_production_cost_prices')
            ->whereIn('digital_production_cost_detail_id', $costDetails->pluck('id'))
            ->select(
                'digital_production_cost_detail_id',
                'price_type',
                'print_type',
                'quantity_tier',
                'markup_percentage',
                'selling_price'
            )
            ->get()
            ->groupBy('digital_production_cost_detail_id');

        $materialSizes = DB::table('m_material_sizes')
            ->whereIn('material_id', $costDetails->pluck('material_id')->unique()->values())
            ->orderBy('id')
            ->get()
            ->groupBy('material_id');

        $tierLabels = [
            'tier_1' => '1 lbr',
            'tier_2_5' => '2-5 lbr',
            'tier_6_50' => '6-50 lbr',
            'tier_100' => '100 lbr',
            'tier_300' => '300 lbr',
            'tier_500' => '500 lbr',
        ];

        $priceGroups = [
            'general_single' => ['general', 'single', 'Harga Umum · Print 1 Muka'],
            'general_double' => ['general', 'double', 'Harga Umum · Print 2 Muka'],
            'division_single' => ['division', 'single', 'Harga Divisi · Print 1 Muka'],
            'division_double' => ['division', 'double', 'Harga Divisi · Print 2 Muka'],
        ];

        $formatNum = function ($val) {
            return rtrim(rtrim(number_format((float) $val, 2, '.', ''), '0'), '.');
        };

        $categoryMarkups = [];

        $costDetails->each(function ($detail) use ($costPrices, $priceGroups, $tierLabels, $materialSizes, $formatNum, &$categoryMarkups) {
            $detailPrices = ($costPrices->get($detail->id) ?? collect())->keyBy(function ($p) {
                return $p->price_type . '|' . $p->print_type . '|' . $p->quantity_tier;
            });

            $detail->size_label = ($materialSizes->get($detail->material_id) ?? collect())
                ->map(function ($s) use ($formatNum) {
                    return $formatNum($s->width) . ' x ' . $formatNum($s->length) . ' ' . $s->unit;
                })
                ->implode(', ');

            $detail->prices = [];

            foreach ($priceGroups as $gKey => [$pType, $prType]) {
                foreach (array_keys($tierLabels) as $t) {
                    $p = $detailPrices->get($pType . '|' . $prType . '|' . $t);
                    $detail->prices[$gKey][$t] = $p ? (float) $p->selling_price : null;

                    if (!isset($categoryMarkups[$detail->category_name][$gKey][$t]) && $p) {
                        $categoryMarkups[$detail->category_name][$gKey][$t] = $formatNum($p->markup_percentage) . '%';
                    }
                }
            }
        });

        foreach ($costDetails->pluck('category_name')->unique() as $catName) {
            foreach (array_keys($priceGroups) as $gKey) {
                foreach (array_keys($tierLabels) as $t) {
                    if (!isset($categoryMarkups[$catName][$gKey][$t])) {
                        $categoryMarkups[$catName][$gKey][$t] = '-';
                    }
                }
            }
        }

        return [
            'tierLabels' => $tierLabels,
            'priceGroups' => $priceGroups,
            'categories' => $costDetails->pluck('category_name')->unique()->values()->toArray(),
            'categoryMarkups' => $categoryMarkups,
            'details' => $costDetails->values()->toArray(),
        ];
    }

    /**
     * Helper untuk mengambil dan menyusun data Price List Produk Display (Digital Print A3+ & Large Format)
     */
    private function buildDisplayPriceListData($locationId = null, $engineKeyword = 'digital print')
    {
        $engine = DB::table('m_engines')
            ->where('name', 'ILIKE', '%' . $engineKeyword . '%')
            ->first();

        if (!$engine) {
            return [
                'products' => [],
                'details' => [],
            ];
        }

        $query = DB::table('m_display_product_configurations as dpcfg')
            ->join('m_display_products as dp', 'dp.id', '=', 'dpcfg.display_product_id')
            ->join('m_display_product_component_prices as cpp', 'cpp.configuration_id', '=', 'dpcfg.id')
            ->join('m_display_product_components as dpc', 'dpc.id', '=', 'cpp.component_id')
            ->leftJoin('m_materials as m', 'm.id', '=', 'dpc.material_id')
            ->leftJoin('m_laminations as lam', 'lam.id', '=', 'dpc.lamination_id')
            ->leftJoin('m_locations as l', 'l.id', '=', 'dpcfg.location_id')
            ->where('dpcfg.engine_id', $engine->id)
            ->where('dpc.component_type', '<>', 'frame')
            ->selectRaw("
                dpcfg.id AS configuration_id,
                dpcfg.location_id,
                l.name AS location_name,
                dp.id AS product_id,
                dp.display_name,
                dp.length,
                dp.width,
                dp.package_qty,
                dp.package_unit,
                dpcfg.sheet_qty,
                dpcfg.cost_rangka,
                dpcfg.cost_finishing,
                dpc.id AS component_id,
                dpc.component_type,
                m.material_name,
                lam.name AS lamination_name,
                CASE
                    WHEN dpc.material_id IS NOT NULL AND dpc.lamination_id IS NOT NULL THEN
                        CONCAT(m.material_name, ' + ', 
                            CASE 
                                WHEN (lam.name ILIKE '%doff%' OR lam.name ILIKE '%glossy%') AND '{$engineKeyword}' = 'digital print'
                                THEN 'Laminasi Doff / Glossy A3+'
                                ELSE lam.name
                            END
                        )
                    WHEN dpc.material_id IS NOT NULL THEN m.material_name
                    WHEN dpc.lamination_id IS NOT NULL THEN lam.name
                    ELSE '-'
                END AS component_name,
                cpp.general_price,
                cpp.general_price_2_side,
                cpp.division_price,
                cpp.division_price_2_side,
                cpp.plain_price
            ")
            ->orderBy('dp.display_name', 'asc')
            ->orderBy('m.material_name', 'asc')
            ->orderBy('lam.name', 'asc');

        if (!empty($locationId)) {
            $locRows = (clone $query)->where('dpcfg.location_id', $locationId)->get();
            if ($locRows->isNotEmpty()) {
                $rows = $locRows;
            } else {
                $rows = $query->get();
            }
        } else {
            $rows = $query->get();
        }

        $products = $rows->pluck('display_name')->unique()->values()->toArray();

        $framePrices = DB::table('m_display_product_prices')
            ->whereIn('display_product_id', $rows->pluck('product_id')->unique()->toArray())
            ->get()
            ->keyBy('display_product_id');

        $details = collect();
        $groupedByProduct = $rows->groupBy('product_id');

        foreach ($groupedByProduct as $prodId => $prodRows) {
            $firstRow = $prodRows->first();
            $len = rtrim(rtrim(number_format((float) $firstRow->length, 2, '.', ''), '0'), '.');
            $wid = rtrim(rtrim(number_format((float) $firstRow->width, 2, '.', ''), '0'), '.');
            $sizeStr = ($len && $wid) ? "{$len} × {$wid} cm" : '-';
            $pkgStr = "{$firstRow->package_qty} pcs / " . ($firstRow->package_unit ?: 'Pcs');

            if (isset($framePrices[$prodId])) {
                $fp = $framePrices[$prodId];
                if ((float) $fp->general_price > 0 || (float) $fp->division_price > 0) {
                    $details->push([
                        'configuration_id' => $firstRow->configuration_id,
                        'product_id' => $prodId,
                        'display_name' => $firstRow->display_name,
                        'component_name' => 'Rangka / Standing Saja (Tanpa Cetak)',
                        'material_name' => 'Rangka Display',
                        'lamination_name' => '-',
                        'is_frame' => true,
                        'size_label' => $sizeStr,
                        'package_label' => $pkgStr,
                        'sheet_qty' => null,
                        'sheet_label' => '-',
                        'general_price' => (float) $fp->general_price,
                        'general_price_2_side' => null,
                        'division_price' => (float) $fp->division_price,
                        'division_price_2_side' => null,
                        'plain_price' => (float) $fp->plain_price,
                        'cost_rangka' => (float) $firstRow->cost_rangka,
                        'cost_finishing' => 0,
                        'location_id' => $firstRow->location_id,
                        'location_name' => $firstRow->location_name,
                    ]);
                }
            }

            foreach ($prodRows as $r) {
                $sheetStr = $r->sheet_qty ? "{$r->sheet_qty} lbr" . ($engineKeyword === 'digital print' ? ' A3+' : '') : '-';

                $details->push([
                    'configuration_id' => $r->configuration_id,
                    'product_id' => $r->product_id,
                    'display_name' => $r->display_name,
                    'component_name' => $r->component_name,
                    'material_name' => $r->material_name ?? '-',
                    'lamination_name' => $r->lamination_name ?? '-',
                    'is_frame' => false,
                    'size_label' => $sizeStr,
                    'package_label' => $pkgStr,
                    'sheet_qty' => $r->sheet_qty,
                    'sheet_label' => $sheetStr,
                    'general_price' => (float) $r->general_price,
                    'general_price_2_side' => (float) $r->general_price_2_side,
                    'division_price' => (float) $r->division_price,
                    'division_price_2_side' => (float) $r->division_price_2_side,
                    'plain_price' => (float) $r->plain_price,
                    'cost_rangka' => (float) $r->cost_rangka,
                    'cost_finishing' => (float) $r->cost_finishing,
                    'location_id' => $r->location_id,
                    'location_name' => $r->location_name,
                ]);
            }
        }

        return [
            'products' => $products,
            'details' => $details->values()->toArray(),
        ];
    }

    /**
     * Helper untuk mengambil dan menyusun data Price List Large Format
     */
    private function buildLargeFormatPriceListData($locationId = null)
    {
        $engine = DB::table('m_engines')
            ->whereRaw('LOWER(TRIM(name)) = ?', ['large format'])
            ->first();

        if (!$engine) {
            return [
                'categories' => [],
                'details' => [],
            ];
        }

        $pcQuery = DB::table('m_production_costs as pc')
            ->join('m_production_cost_locations as pcl', 'pcl.production_cost_id', '=', 'pc.id')
            ->where('pc.engine_id', $engine->id);

        if (!empty($locationId)) {
            $locPcIds = (clone $pcQuery)->where('pcl.location_id', $locationId)->pluck('pc.id')->toArray();
            if (empty($locPcIds)) {
                $locPcIds = $pcQuery->pluck('pc.id')->toArray();
            }
        } else {
            $locPcIds = $pcQuery->pluck('pc.id')->toArray();
        }

        if (empty($locPcIds)) {
            return [
                'categories' => [],
                'details' => [],
            ];
        }

        $details = DB::table('m_production_cost_details as pcd')
            ->join('m_materials as m', 'm.id', '=', 'pcd.material_id')
            ->join('m_categories as c', 'c.id', '=', 'm.category_id')
            ->leftJoin('m_vendors as v', 'v.id', '=', 'pcd.vendor_id')
            ->whereIn('pcd.production_cost_id', $locPcIds)
            ->select(
                'pcd.id',
                'pcd.production_cost_id',
                'c.id as category_id',
                'c.name as category_name',
                'pcd.material_id',
                'm.material_name',
                'pcd.vendor_id',
                'v.name as vendor_name',
                'pcd.vendor_price',
                'pcd.price_per_meter',
                'pcd.production_cost',
                'pcd.finishing_cost',
                'pcd.total_cost',
                'pcd.general_price',
                'pcd.division_price',
                'pcd.plain_price'
            )
            ->orderBy('c.name')
            ->orderBy('m.material_name')
            ->get();

        $detailIds = $details->pluck('id')->toArray();
        $widthsGrouped = collect();

        if (!empty($detailIds)) {
            $widths = DB::table('m_production_cost_detail_widths as pcdw')
                ->join('m_material_sizes as ms', 'ms.id', '=', 'pcdw.material_size_id')
                ->whereIn('pcdw.production_cost_detail_id', $detailIds)
                ->select('pcdw.production_cost_detail_id', 'ms.width', 'ms.unit')
                ->orderBy('ms.width')
                ->get();
            $widthsGrouped = $widths->groupBy('production_cost_detail_id');
        }

        $categories = $details->pluck('category_name')->unique()->values()->toArray();

        $formattedDetails = [];
        foreach ($details as $d) {
            $wList = [];
            if (isset($widthsGrouped[$d->id])) {
                foreach ($widthsGrouped[$d->id] as $w) {
                    $val = (float) $w->width;
                    $wList[] = $val . ' ' . $w->unit;
                }
            }

            $formattedDetails[] = [
                'id' => $d->id,
                'category_id' => $d->category_id,
                'category_name' => $d->category_name,
                'material_id' => $d->material_id,
                'material_name' => $d->material_name,
                'vendor_name' => $d->vendor_name,
                'vendor_price' => (float) $d->vendor_price,
                'price_per_meter' => (float) $d->price_per_meter,
                'production_cost' => (float) $d->production_cost,
                'finishing_cost' => (float) $d->finishing_cost,
                'total_cost' => (float) $d->total_cost,
                'general_price' => (float) $d->general_price,
                'division_price' => (float) $d->division_price,
                'plain_price' => (float) $d->plain_price,
                'widths' => $wList,
                'widths_label' => !empty($wList) ? implode(', ', $wList) : '-',
            ];
        }

        return [
            'categories' => $categories,
            'details' => $formattedDetails,
        ];
    }
}
