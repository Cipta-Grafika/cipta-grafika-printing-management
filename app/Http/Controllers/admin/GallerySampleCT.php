<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GallerySampleCT extends Controller
{
    private const MAX_GALLERY_IMAGE_BYTES = 1048576;

    private function saveGalleryImageAsWebp(
        UploadedFile $image,
        string $destination
    ): void {
        if (!function_exists('imagewebp')) {
            throw new \RuntimeException(
                'Ekstensi GD dengan dukungan WebP belum tersedia.'
            );
        }

        $imageContents = file_get_contents(
            $image->getRealPath()
        );

        if ($imageContents === false) {
            throw new \RuntimeException(
                'File gambar galeri tidak dapat dibaca.'
            );
        }

        $sourceImage = @imagecreatefromstring(
            $imageContents
        );

        if ($sourceImage === false) {
            throw new \RuntimeException(
                'File gambar galeri tidak dapat diproses.'
            );
        }

        $workingImage = $sourceImage;

        try {
            $quality = 85;

            for ($attempt = 0; $attempt < 100; $attempt++) {
                ob_start();
                try {
                    $encoded = imagewebp(
                        $workingImage,
                        null,
                        $quality
                    );
                } finally {
                    $webpContents = ob_get_clean();
                }

                if (!$encoded || $webpContents === false) {
                    throw new \RuntimeException(
                        'Gambar galeri gagal dikonversi ke WebP.'
                    );
                }

                if (strlen($webpContents) <= self::MAX_GALLERY_IMAGE_BYTES) {
                    $bytesWritten = file_put_contents(
                        $destination,
                        $webpContents
                    );

                    if ($bytesWritten !== strlen($webpContents)) {
                        if (file_exists($destination)) {
                            @unlink($destination);
                        }

                        throw new \RuntimeException(
                            'File WebP galeri gagal disimpan secara utuh.'
                        );
                    }

                    return;
                }

                if ($quality > 40) {
                    $quality = max(40, $quality - 10);
                    continue;
                }

                $width = imagesx($workingImage);
                $height = imagesy($workingImage);

                if ($width <= 1 && $height <= 1) {
                    throw new \RuntimeException(
                        'Ukuran gambar galeri tidak dapat dikurangi hingga maksimal 1 MB.'
                    );
                }

                $newWidth = max(1, (int) floor($width * 0.85));
                $newHeight = max(1, (int) floor($height * 0.85));
                $resizedImage = imagecreatetruecolor(
                    $newWidth,
                    $newHeight
                );

                if ($resizedImage === false) {
                    throw new \RuntimeException(
                        'Memori untuk mengubah ukuran gambar galeri tidak cukup.'
                    );
                }

                imagealphablending($resizedImage, false);
                imagesavealpha($resizedImage, true);
                $transparent = imagecolorallocatealpha(
                    $resizedImage,
                    0,
                    0,
                    0,
                    127
                );
                imagefill(
                    $resizedImage,
                    0,
                    0,
                    $transparent
                );
                $resized = imagecopyresampled(
                    $resizedImage,
                    $workingImage,
                    0,
                    0,
                    0,
                    0,
                    $newWidth,
                    $newHeight,
                    $width,
                    $height
                );

                if (!$resized) {
                    imagedestroy($resizedImage);

                    throw new \RuntimeException(
                        'Gambar galeri gagal diubah ukurannya.'
                    );
                }

                if ($workingImage !== $sourceImage) {
                    imagedestroy($workingImage);
                }

                $workingImage = $resizedImage;
                $quality = 80;
            }

            throw new \RuntimeException(
                'Gambar galeri tidak dapat dikompres hingga maksimal 1 MB.'
            );
        } finally {
            if ($workingImage !== $sourceImage) {
                imagedestroy($workingImage);
            }

            imagedestroy($sourceImage);
        }
    }

    public function index()
    {
        $data['engines'] = DB::table('m_engines')->orderBy('name')->get();
        $data['categories'] = DB::table('m_categories')->where('name', '!=', 'Display')->orderBy('name')->get();

        $this->cleanTemporary();
        return view('admin.galery-sample.index')->with($data);
    }

    public function create()
    {
        $data['engines'] = DB::table('m_engines')
            ->where('status', 'Active')
            ->orderBy('name')
            ->get();

        $data['categories'] = DB::table('m_categories')->where('name', '!=', 'Display')->orderBy('name')->get();

        return view('admin.galery-sample.create')->with($data);
    }

    public function store(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

        $validated = $request->validate([
            'engine_id' => [
                'required',
                'integer',
                'exists:m_engines,id',
            ],

            'category_id' => [
                'nullable',
                'integer',
                'exists:m_categories,id',
            ],

            'category_ids' => [
                'nullable',
                'array',
                'min:1',
            ],

            'category_ids.*' => [
                'integer',
                'exists:m_categories,id',
            ],

            'title_alias' => [
                'nullable',
                'string',
                'max:255',
            ],

            'disable_cutting' => [
                'nullable',
                'boolean',
            ],

            'images' => [
                'nullable',
                'array',
                'max:10',
            ],

            'images.*' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'image_is_primary' => [
                'nullable',
                'array',
            ],

            'image_is_primary.*' => [
                'required',
                'in:0,1',
            ],
        ]);

        $engineId = (int) $validated['engine_id'];
        $categoryIds = collect($validated['category_ids'] ?? [])
            ->when(!empty($validated['category_id']), fn ($c) => $c->push((int) $validated['category_id']))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (empty($categoryIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih minimal satu kategori material.',
            ], 422);
        }

        $categoryId = $categoryIds[0];
        $disableCutting = (bool) $request->boolean('disable_cutting');

        /*
    |--------------------------------------------------------------------------
    | IMAGE DATA
    |--------------------------------------------------------------------------
    */

        $images = $request->file('images', []);

        $primaryFlags = $request->input('image_is_primary', []);

        /*
    |--------------------------------------------------------------------------
    | HARUS TEPAT SATU GAMBAR UTAMA (DALAM KIRIMAN INI)
    |--------------------------------------------------------------------------
    */

        $primaryIndexes = [];

        foreach ($images as $index => $image) {
            if (
                isset($primaryFlags[$index]) &&
                (int) $primaryFlags[$index] === 1
            ) {
                $primaryIndexes[] = $index;
            }
        }

        if (count($images) > 0 && count($primaryIndexes) !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Harus terdapat tepat satu gambar utama.',
            ], 422);
        }

        $primaryIndex = $primaryIndexes[0] ?? 0;

        /*
    |--------------------------------------------------------------------------
    | CHECK DUPLICATE IMAGE
    |--------------------------------------------------------------------------
    |
    | Duplikat berdasarkan:
    | engine_id + category_id + isi file (hash SHA-256)
    |
    | 1. Duplikat di dalam kiriman yang sama
    | 2. Duplikat dengan data yang sudah tersimpan
    |
    */

        $imageHashes = [];

        $seenHashes = [];

        foreach ($images as $index => $image) {

            $hash = hash_file('sha256', $image->getRealPath());

            /* DUPLIKAT DI DALAM KIRIMAN */
            if (isset($seenHashes[$hash])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gambar "' . $seenHashes[$hash] .
                        '" dan "' . $image->getClientOriginalName() .
                        '" memiliki isi yang sama.',
                ], 422);
            }

            $seenHashes[$hash] = $image->getClientOriginalName();

            $imageHashes[$index] = $hash;
        }

        $existingHashes = [];

        if (!empty($existingHashes)) {

            foreach ($images as $index => $image) {
                if (in_array($imageHashes[$index], $existingHashes, true)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gambar "' . $image->getClientOriginalName() .
                            '" sudah ada pada mesin dan kategori tersebut.',
                    ], 422);
                }
            }
        }

        /*
    |--------------------------------------------------------------------------
    | IMAGE STORAGE PATH
    |--------------------------------------------------------------------------
    */

        $storedFiles = [];

        $uploadPath = public_path('images/gallery-samples');

        if (!is_dir($uploadPath)) {
            if (!mkdir($uploadPath, 0755, true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Folder penyimpanan gambar tidak dapat dibuat.',
                ], 500);
            }
        }

        try {

            DB::beginTransaction();

            /*
        |--------------------------------------------------------------------------
        | ACTOR
        |--------------------------------------------------------------------------
        */

            $actor = Auth::user()->name;
            $titleAlias = $request->filled('title_alias') ? trim($request->input('title_alias')) : null;

            /*
        |--------------------------------------------------------------------------
        | GAMBAR UTAMA BARU MENGGANTIKAN YANG LAMA
        |--------------------------------------------------------------------------
        | Reset flag utama pada kombinasi mesin + kategori yang sama.
        |--------------------------------------------------------------------------
        */

            DB::table('m_sample_galleries')
                ->where('engine_id', $engineId)
                ->where('category_id', $categoryId)
                ->update([
                    'title_alias' => $titleAlias,
                ]);

            DB::table('m_sample_galleries')
                ->where('engine_id', $engineId)
                ->where('category_id', $categoryId)
                ->where('is_primary', true)
                ->update([
                    'is_primary' => false,
                    'updated_by' => $actor,
                    'updated_at' => now(),
                ]);

            /*
        |--------------------------------------------------------------------------
        | URUTAN BERIKUTNYA
        |--------------------------------------------------------------------------
        */

            $nextOrder = (int) DB::table('m_sample_galleries')
                ->where('engine_id', $engineId)
                ->where('category_id', $categoryId)
                ->max('sort_order');

            /*
        |--------------------------------------------------------------------------
        | INSERT GALLERY IMAGES
        |--------------------------------------------------------------------------
        */

            $firstCat = DB::table('m_categories')->where('id', $categoryId)->first();
            $productTitle = $titleAlias ?: ($firstCat ? $firstCat->name : 'Produk Kustom');

            $sampleProductId = DB::table('m_sample_products')->insertGetId([
                'engine_id'       => $engineId,
                'title'           => $productTitle,
                'disable_cutting' => $disableCutting,
                'status'          => 'Active',
                'created_by'      => $actor,
                'updated_by'      => $actor,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            foreach ($categoryIds as $cid) {
                DB::table('m_sample_product_categories')->insert([
                    'sample_product_id' => $sampleProductId,
                    'category_id'       => $cid,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            foreach ($images as $index => $image) {
                $fileName =
                    'gallery_sample_' .
                    $engineId .
                    '_' .
                    $categoryId .
                    '_' .
                    uniqid() .
                    '.webp';

                $filePath = $uploadPath . DIRECTORY_SEPARATOR . $fileName;
                $storedFiles[] = $filePath;
                $this->saveGalleryImageAsWebp($image, $filePath);

                DB::table('m_sample_galleries')->insert([
                    'sample_product_id' => $sampleProductId,
                    'engine_id'         => $engineId,
                    'category_id'       => $categoryId,
                    'title_alias'       => $productTitle,
                    'image_path'        => 'images/gallery-samples/' . $fileName,
                    'image_name'        => $image->getClientOriginalName(),
                    'image_hash'        => $imageHashes[$index],
                    'is_primary'        => $index === $primaryIndex,
                    'sort_order'        => $nextOrder + $index + 1,
                    'created_by'        => $actor,
                    'created_at'        => now(),
                    'updated_by'        => $actor,
                    'updated_at'        => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Galeri sampel berhasil disimpan.',
            ]);
        } catch (\Throwable $e) {

            /*
        |--------------------------------------------------------------------------
        | ROLLBACK DATABASE
        |--------------------------------------------------------------------------
        */

            DB::rollBack();

            /*
        |--------------------------------------------------------------------------
        | DELETE UPLOADED FILES
        |--------------------------------------------------------------------------
        */

            foreach ($storedFiles as $filePath) {
                if (file_exists($filePath)) {
                    if (!@unlink($filePath)) {
                        Log::warning(
                            'Gagal membersihkan file galeri yang baru diunggah.',
                            ['file_path' => $filePath]
                        );
                    }
                }
            }

            Log::error('Gagal menyimpan Galeri Sampel.', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan galeri sampel.',
            ], 500);
        }
    }

    public function data(Request $request)
    {
        /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

        $validated = $request->validate([
            'search'      => ['nullable', 'string', 'max:100'],
            'engine_id'   => ['nullable', 'integer'],
            'category_id' => ['nullable', 'integer'],
            'page'        => ['nullable', 'integer', 'min:1'],
        ]);

        /*
    |--------------------------------------------------------------------------
    | COVER IMAGE (SUBQUERY)
    |--------------------------------------------------------------------------
    |
    | Gambar utama lebih dulu. Kalau kombinasi tidak punya gambar utama,
    | pakai gambar dengan sort_order terkecil.
    |
    */

        $cover = DB::table('m_sample_galleries as g2')
            ->select('g2.id')
            ->whereColumn('g2.sample_product_id', 'sp.id')
            ->orderByDesc('g2.is_primary')
            ->orderBy('g2.sort_order')
            ->orderBy('g2.id')
            ->limit(1);

        $imageCountSub = DB::table('m_sample_galleries as g3')
            ->selectRaw('COUNT(g3.id)')
            ->whereColumn('g3.sample_product_id', 'sp.id');

        $query = DB::table('m_sample_products as sp')
            ->join('m_engines as e', 'e.id', '=', 'sp.engine_id')
            ->select(
                'sp.id as sample_product_id',
                'sp.engine_id',
                'sp.title as title_alias',
                'sp.disable_cutting',
                'e.name as engine_name'
            )
            ->selectSub($imageCountSub, 'image_count')
            ->selectSub($cover, 'cover_image_id');

        if (!empty($validated['engine_id'])) {
            $query->where('sp.engine_id', $validated['engine_id']);
        }

        if (!empty($validated['category_id'])) {
            $catFilterId = (int) $validated['category_id'];
            $query->whereExists(function ($sub) use ($catFilterId) {
                $sub->select(DB::raw(1))
                    ->from('m_sample_product_categories as spc_f')
                    ->whereColumn('spc_f.sample_product_id', 'sp.id')
                    ->where('spc_f.category_id', $catFilterId);
            });
        }

        if (!empty($validated['search'])) {
            $keyword = '%' . str_replace(
                ['\\', '%', '_'],
                ['\\\\', '\%', '\_'],
                trim($validated['search'])
            ) . '%';

            $query->where(function ($q) use ($keyword) {
                $q->whereRaw('e.name ILIKE ?', [$keyword])
                    ->orWhereRaw('sp.title ILIKE ?', [$keyword])
                    ->orWhereExists(function ($sub) use ($keyword) {
                        $sub->select(DB::raw(1))
                            ->from('m_sample_product_categories as spc_s')
                            ->join('m_categories as c_s', 'c_s.id', '=', 'spc_s.category_id')
                            ->whereColumn('spc_s.sample_product_id', 'sp.id')
                            ->whereRaw('c_s.name ILIKE ?', [$keyword]);
                    });
            });
        }

        $paginator = $query
            ->orderBy('e.name')
            ->orderBy('sp.title')
            ->paginate(12);

        $productIds = $paginator->getCollection()->pluck('sample_product_id')->all();
        $catRows = !empty($productIds)
            ? DB::table('m_sample_product_categories as spc')
                ->join('m_categories as c', 'c.id', '=', 'spc.category_id')
                ->whereIn('spc.sample_product_id', $productIds)
                ->orderBy('spc.id')
                ->select('spc.sample_product_id', 'c.id as category_id', 'c.name as category_name')
                ->get()
                ->groupBy('sample_product_id')
            : collect();

        $items = $paginator->getCollection()->map(function ($row) use ($catRows) {
            $cats = $catRows->get($row->sample_product_id, collect());
            $catIds = $cats->pluck('category_id')->map(fn ($id) => (int) $id)->values()->all();
            $catNames = $cats->pluck('category_name')->values()->all();

            return [
                'sample_product_id' => (int) $row->sample_product_id,
                'engine_id'         => (int) $row->engine_id,
                'category_id'       => $catIds[0] ?? 0,
                'category_ids'      => $catIds,
                'engine_name'       => $row->engine_name,
                'category_name'     => !empty($catNames) ? implode(', ', $catNames) : '-',
                'category_names'    => $catNames,
                'title_alias'       => $row->title_alias,
                'disable_cutting'   => (bool) $row->disable_cutting,
                'image_count'       => (int) $row->image_count,
                'cover_url'         => $row->cover_image_id
                    ? route('admin_gallery_sample_image', $row->cover_image_id)
                    : null,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'data'    => $items,
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'from'         => $paginator->firstItem(),
                'to'           => $paginator->lastItem(),
            ],
        ]);
    }

    public function editProduct($sampleProductId)
    {
        $sampleProduct = DB::table('m_sample_products')->where('id', $sampleProductId)->first();
        if (!$sampleProduct) {
            abort(404);
        }

        $engine = DB::table('m_engines')->where('id', $sampleProduct->engine_id)->first();
        if (!$engine) {
            abort(404);
        }

        $selectedCategoryIds = DB::table('m_sample_product_categories')
            ->where('sample_product_id', $sampleProductId)
            ->orderBy('id')
            ->pluck('category_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $category = !empty($selectedCategoryIds)
            ? DB::table('m_categories')->where('id', $selectedCategoryIds[0])->first()
            : null;

        $galleryImages = DB::table('m_sample_galleries')
            ->where('sample_product_id', $sampleProductId)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $engines = DB::table('m_engines')->orderBy('name')->get();
        $categories = DB::table('m_categories')->where('name', '!=', 'Display')->orderBy('name')->get();
        $titleAlias = $sampleProduct->title;
        $disableCutting = (bool) $sampleProduct->disable_cutting;

        return view(
            'admin.galery-sample.edit',
            compact(
                'sampleProduct',
                'engine',
                'category',
                'selectedCategoryIds',
                'titleAlias',
                'disableCutting',
                'galleryImages',
                'engines',
                'categories'
            )
        );
    }

    public function edit($engineId, $categoryId)
    {
        $engine = DB::table('m_engines')
            ->where('id', $engineId)
            ->first();

        if (!$engine) {
            abort(404);
        }

        $category = DB::table('m_categories')
            ->where('id', $categoryId)
            ->first();

        if (!$category) {
            abort(404);
        }

        $galleryImages = DB::table('m_sample_galleries')
            ->where('engine_id', $engineId)
            ->where('category_id', $categoryId)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($galleryImages->isEmpty()) {
            abort(404);
        }

        $engines = DB::table('m_engines')
            ->orderBy('name')
            ->get();

        $categories = DB::table('m_categories')
            ->where('name', '!=', 'Display')
            ->orderBy('name')
            ->get();

        $titleAlias = $galleryImages->first()?->title_alias;

        return view(
            'admin.galery-sample.edit',
            compact(
                'engine',
                'category',
                'titleAlias',
                'galleryImages',
                'engines',
                'categories'
            )
        );
    }

    public function image($id)
    {
        $galleryImage = DB::table('m_sample_galleries')
            ->where('id', $id)
            ->first();

        if (!$galleryImage) {
            abort(404);
        }

        $sourcePath = public_path('images/gallery-samples');

        $sourceFile = $sourcePath
            . DIRECTORY_SEPARATOR
            . basename($galleryImage->image_path);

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

    public function cleanTemporary()
    {
        $sessionKey = hash(
            'sha256',
            session()->getId()
        );

        $temporaryPath = public_path(
            'temporary-files/gallery-samples/' . $sessionKey
        );

        if (!is_dir($temporaryPath)) {
            return response()->json([
                'success' => true,
                'message' => 'Temporary file sudah bersih.'
            ]);
        }

        $files = glob(
            $temporaryPath . DIRECTORY_SEPARATOR . '*'
        );

        foreach ($files as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }

        @rmdir($temporaryPath);

        return response()->json([
            'success' => true,
            'message' => 'Temporary file berhasil dibersihkan.'
        ]);
    }

    public function destroy(Request $request)
    {
        if ($request->filled('sample_product_id')) {
            $sampleProductId = (int) $request->input('sample_product_id');
            $sampleProduct = DB::table('m_sample_products')->where('id', $sampleProductId)->first();
            if (!$sampleProduct) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk sampel tidak ditemukan.',
                ], 404);
            }

            $galleries = DB::table('m_sample_galleries')
                ->where('sample_product_id', $sampleProductId)
                ->get();

            try {
                DB::beginTransaction();
                DB::table('m_sample_galleries')->where('sample_product_id', $sampleProductId)->delete();
                DB::table('m_sample_product_categories')->where('sample_product_id', $sampleProductId)->delete();
                DB::table('m_sample_products')->where('id', $sampleProductId)->delete();
                DB::commit();
            } catch (\Throwable $e) {
                if (DB::transactionLevel() > 0) DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Produk sampel gagal dihapus.',
                ], 500);
            }

            foreach ($galleries as $gallery) {
                if (!empty($gallery->image_path)) {
                    $filePath = public_path('images/gallery-samples/' . basename($gallery->image_path));
                    if (file_exists($filePath)) @unlink($filePath);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk sampel berhasil dihapus.',
            ]);
        }

        /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

        $validated = $request->validate([
            'engine_id' => [
                'required',
                'integer',
                'exists:m_engines,id',
            ],

            'category_id' => [
                'required',
                'integer',
                'exists:m_categories,id',
            ],
        ]);

        $engineId = $validated['engine_id'];
        $categoryId = $validated['category_id'];

        /*
    |--------------------------------------------------------------------------
    | GET GALLERY DATA
    |--------------------------------------------------------------------------
    |
    | Satu kombinasi mesin + kategori dapat memiliki beberapa gambar.
    | Semua gambar pada kombinasi tersebut akan dihapus.
    |
    */

        $galleries = DB::table('m_sample_galleries')
            ->where('engine_id', $engineId)
            ->where('category_id', $categoryId)
            ->get();

        if ($galleries->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Gallery sample tidak ditemukan.',
            ], 404);
        }

        try {
            DB::beginTransaction();

            DB::table('m_sample_galleries')
                ->where('engine_id', $engineId)
                ->where('category_id', $categoryId)
                ->delete();

            DB::commit();
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            Log::error('Gagal menghapus Gallery Sampel.', [
                'engine_id' => $engineId,
                'category_id' => $categoryId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gallery sample gagal dihapus.',
            ], 500);
        }

        $fileCleanupIncomplete = false;

        foreach ($galleries as $gallery) {
            if (empty($gallery->image_path)) {
                continue;
            }

            $filePath = public_path(
                'images/gallery-samples/' .
                basename($gallery->image_path)
            );

            if (file_exists($filePath) && !@unlink($filePath)) {
                $fileCleanupIncomplete = true;
                Log::warning(
                    'Record Gallery Sampel dihapus, tetapi file fisik gagal dihapus.',
                    [
                        'engine_id' => $engineId,
                        'category_id' => $categoryId,
                        'file_path' => $filePath,
                    ]
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => $fileCleanupIncomplete
                ? 'Data galeri sampel berhasil dihapus, tetapi file fisik belum seluruhnya terhapus.'
                : 'Gallery sample berhasil dihapus.',
        ]);
    }

    public function updateProduct(Request $request, $sampleProductId)
    {
        $sampleProduct = DB::table('m_sample_products')->where('id', $sampleProductId)->first();
        if (!$sampleProduct) {
            return response()->json([
                'success' => false,
                'message' => 'Produk sampel tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'engine_id'                 => ['required', 'integer', 'exists:m_engines,id'],
            'category_id'               => ['nullable', 'integer', 'exists:m_categories,id'],
            'category_ids'              => ['nullable', 'array', 'min:1'],
            'category_ids.*'            => ['integer', 'exists:m_categories,id'],
            'title_alias'               => ['nullable', 'string', 'max:255'],
            'disable_cutting'           => ['nullable', 'boolean'],
            'existing_image_ids'        => ['nullable', 'array'],
            'existing_image_ids.*'      => ['integer'],
            'deleted_image_ids'         => ['nullable', 'array'],
            'deleted_image_ids.*'       => ['integer'],
            'images'                    => ['nullable', 'array', 'max:10'],
            'images.*'                  => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_is_primary'          => ['nullable', 'array'],
            'image_is_primary.*'        => ['required', 'in:0,1'],
            'primary_existing_image_id' => ['nullable', 'integer'],
            'primary_new_image_index'   => ['nullable', 'integer', 'min:0'],
            'primary_image'             => ['nullable', 'string', 'regex:/^(existing|new):\d+$/'],
        ]);

        $targetEngineId = (int) $validated['engine_id'];
        $categoryIds = collect($validated['category_ids'] ?? [])
            ->when(!empty($validated['category_id']), fn ($c) => $c->push((int) $validated['category_id']))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();

        if (empty($categoryIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih minimal satu kategori material.',
            ], 422);
        }

        $targetCategoryId = $categoryIds[0];
        $titleAlias = $request->filled('title_alias') ? trim($request->input('title_alias')) : null;
        $firstCat = DB::table('m_categories')->where('id', $targetCategoryId)->first();
        $productTitle = $titleAlias ?: ($firstCat ? $firstCat->name : $sampleProduct->title);
        $disableCutting = (bool) $request->boolean('disable_cutting');

        $galleryImages = DB::table('m_sample_galleries')
            ->where('sample_product_id', $sampleProductId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $existingImageIds = array_map('intval', $request->input('existing_image_ids', []));
        $deletedImageIds = array_map('intval', $request->input('deleted_image_ids', []));
        $images = array_values($request->file('images', []));
        $primaryFlags = $request->input('image_is_primary', []);

        $remainingExistingIds = $galleryImages->pluck('id')->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => !in_array($id, $deletedImageIds, true))
            ->values()->all();

        $primaryType = null;
        $primaryTarget = null;
        if (!empty($validated['primary_image'])) {
            [$primaryType, $primaryValue] = explode(':', $validated['primary_image']);
            $primaryTarget = (int) $primaryValue;
        } elseif (!empty($validated['primary_existing_image_id'])) {
            $primaryType = 'existing';
            $primaryTarget = (int) $validated['primary_existing_image_id'];
        } elseif (isset($validated['primary_new_image_index'])) {
            $primaryType = 'new';
            $primaryTarget = (int) $validated['primary_new_image_index'];
        } else {
            foreach ($images as $idx => $img) {
                if (isset($primaryFlags[$idx]) && (int) $primaryFlags[$idx] === 1) {
                    $primaryType = 'new';
                    $primaryTarget = $idx;
                    break;
                }
            }
            if ($primaryType === null && !empty($remainingExistingIds)) {
                $existingPrimary = $galleryImages->first(fn ($g) => (bool) $g->is_primary && in_array((int) $g->id, $remainingExistingIds, true));
                $primaryType = 'existing';
                $primaryTarget = $existingPrimary ? (int) $existingPrimary->id : $remainingExistingIds[0];
            } elseif ($primaryType === null && count($images) > 0) {
                $primaryType = 'new';
                $primaryTarget = 0;
            }
        }

        $uploadPath = public_path('images/gallery-samples');
        if (!file_exists($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $actor = Auth::user()->name ?? 'Admin';
        $storedFiles = [];

        try {
            DB::beginTransaction();

            DB::table('m_sample_products')->where('id', $sampleProductId)->update([
                'engine_id'       => $targetEngineId,
                'title'           => $productTitle,
                'disable_cutting' => $disableCutting,
                'updated_by'      => $actor,
                'updated_at'      => now(),
            ]);

            DB::table('m_sample_product_categories')->where('sample_product_id', $sampleProductId)->delete();
            foreach ($categoryIds as $cid) {
                DB::table('m_sample_product_categories')->insert([
                    'sample_product_id' => $sampleProductId,
                    'category_id'       => $cid,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            $filesToDelete = [];
            if (!empty($deletedImageIds)) {
                $filesToDelete = $galleryImages->whereIn('id', $deletedImageIds)->pluck('image_path')->filter()->all();
                DB::table('m_sample_galleries')
                    ->where('sample_product_id', $sampleProductId)
                    ->whereIn('id', $deletedImageIds)
                    ->delete();
            }

            DB::table('m_sample_galleries')
                ->where('sample_product_id', $sampleProductId)
                ->update([
                    'engine_id'   => $targetEngineId,
                    'category_id' => $targetCategoryId,
                    'title_alias' => $productTitle,
                    'is_primary'  => false,
                    'updated_by'  => $actor,
                    'updated_at'  => now(),
                ]);

            if ($primaryType === 'existing' && $primaryTarget) {
                DB::table('m_sample_galleries')
                    ->where('sample_product_id', $sampleProductId)
                    ->where('id', $primaryTarget)
                    ->update(['is_primary' => true]);
            }

            $sortOrder = (int) DB::table('m_sample_galleries')->where('sample_product_id', $sampleProductId)->max('sort_order');
            foreach ($images as $index => $image) {
                $hash = hash_file('sha256', $image->getRealPath());
                $fileName = 'gallery_sample_' . $targetEngineId . '_' . $targetCategoryId . '_' . uniqid() . '.webp';
                $filePath = $uploadPath . DIRECTORY_SEPARATOR . $fileName;
                $storedFiles[] = $filePath;
                $this->saveGalleryImageAsWebp($image, $filePath);

                DB::table('m_sample_galleries')->insert([
                    'sample_product_id' => $sampleProductId,
                    'engine_id'         => $targetEngineId,
                    'category_id'       => $targetCategoryId,
                    'title_alias'       => $productTitle,
                    'image_path'        => 'images/gallery-samples/' . $fileName,
                    'image_name'        => $image->getClientOriginalName(),
                    'image_hash'        => $hash,
                    'is_primary'        => ($primaryType === 'new' && $primaryTarget === $index),
                    'sort_order'        => $sortOrder + $index + 1,
                    'created_by'        => $actor,
                    'created_at'        => now(),
                    'updated_by'        => $actor,
                    'updated_at'        => now(),
                ]);
            }

            DB::commit();

            foreach ($filesToDelete as $relPath) {
                $full = public_path('images/gallery-samples/' . basename($relPath));
                if (file_exists($full)) @unlink($full);
            }

            return response()->json([
                'success' => true,
                'message' => 'Produk sampel berhasil diperbarui.',
            ]);
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) DB::rollBack();
            foreach ($storedFiles as $fp) {
                if (file_exists($fp)) @unlink($fp);
            }
            Log::error('Gagal memperbarui Produk Sampel.', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui produk sampel.',
            ], 500);
        }
    }

    public function update(Request $request, $engineId, $categoryId)
    {
        /*
    |--------------------------------------------------------------------------
    | VALIDATION
    |--------------------------------------------------------------------------
    */

        $validated = $request->validate([
            'engine_id' => [
                'required',
                'integer',
                'exists:m_engines,id',
            ],

            'category_id' => [
                'required',
                'integer',
                'exists:m_categories,id',
            ],

            'title_alias' => [
                'nullable',
                'string',
                'max:255',
            ],

            'existing_image_ids' => [
                'nullable',
                'array',
            ],

            'existing_image_ids.*' => [
                'integer',
            ],

            'deleted_image_ids' => [
                'nullable',
                'array',
            ],

            'deleted_image_ids.*' => [
                'integer',
            ],

            'images' => [
                'nullable',
                'array',
                'max:10',
            ],

            'images.*' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'image_is_primary' => [
                'nullable',
                'array',
            ],

            'image_is_primary.*' => [
                'required',
                'in:0,1',
            ],

            'primary_existing_image_id' => [
                'nullable',
                'integer',
            ],

            'primary_new_image_index' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'primary_image' => [
                'nullable',
                'string',
                'regex:/^(existing|new):\d+$/',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | TARGET ENGINE & CATEGORY
        |--------------------------------------------------------------------------
        */

        $targetEngineId =
            (int) $validated['engine_id'];

        $targetCategoryId =
            (int) $validated['category_id'];

        $titleAlias = $request->filled('title_alias') ? trim($request->input('title_alias')) : null;


        /*
        |--------------------------------------------------------------------------
        | CHECK TARGET GALLERY
        |--------------------------------------------------------------------------
        */

        $targetGalleryExists = DB::table('m_sample_galleries')
            ->where('engine_id', $targetEngineId)
            ->where('category_id', $targetCategoryId)
            ->exists();

        if (
            $targetGalleryExists &&
            (
                $targetEngineId !== (int) $engineId ||
                $targetCategoryId !== (int) $categoryId
            )
        ) {
            return response()->json([
                'success' => false,
                'message' =>
                'Galeri sampel untuk mesin dan kategori tujuan sudah ada.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | EXISTING GALLERY
        |--------------------------------------------------------------------------
        */

        $galleryImages = DB::table('m_sample_galleries')
            ->where('engine_id', $engineId)
            ->where('category_id', $categoryId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($galleryImages->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Galeri sampel tidak ditemukan.',
            ], 404);
        }

        /*
    |--------------------------------------------------------------------------
    | IMAGE DATA
    |--------------------------------------------------------------------------
    */

        $existingImageIds = array_map(
            'intval',
            $request->input('existing_image_ids', [])
        );

        $deletedImageIds = array_map(
            'intval',
            $request->input('deleted_image_ids', [])
        );

        $images = array_values(
            $request->file('images', [])
        );

        $primaryFlags = $request->input(
            'image_is_primary',
            []
        );

        /*
    |--------------------------------------------------------------------------
    | VALIDATE EXISTING IMAGE IDS
    |--------------------------------------------------------------------------
    */

        $galleryImageIds = $galleryImages
            ->pluck('id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->all();

        foreach ($existingImageIds as $imageId) {

            if (!in_array($imageId, $galleryImageIds, true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data gambar existing tidak valid.',
                ], 422);
            }
        }

        foreach ($deletedImageIds as $imageId) {

            if (!in_array($imageId, $galleryImageIds, true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data gambar yang akan dihapus tidak valid.',
                ], 422);
            }
        }

        /*
    |--------------------------------------------------------------------------
    | CHECK CONFLICT EXISTING / DELETED
    |--------------------------------------------------------------------------
    */

        $conflictingImageIds = array_intersect(
            $existingImageIds,
            $deletedImageIds
        );

        if (!empty($conflictingImageIds)) {
            return response()->json([
                'success' => false,
                'message' => 'Terdapat gambar yang ditandai untuk dipertahankan sekaligus dihapus.',
            ], 422);
        }

        /*
    |--------------------------------------------------------------------------
    | ACTIVE EXISTING IMAGES
    |--------------------------------------------------------------------------
    */

        $activeExistingImages = $galleryImages->filter(function ($image) use (
            $deletedImageIds
        ) {
            return !in_array(
                (int) $image->id,
                $deletedImageIds,
                true
            );
        });

        /*
    |--------------------------------------------------------------------------
    | IMAGE COUNT
    |--------------------------------------------------------------------------
    */

        $activeImageCount =
            $activeExistingImages->count() +
            count($images);

        if ($activeImageCount < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Galeri sampel harus memiliki minimal satu gambar.',
            ], 422);
        }

        if ($activeImageCount > 10) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah gambar maksimal 10.',
            ], 422);
        }

        /*
    |--------------------------------------------------------------------------
    | PRIMARY IMAGE
    |--------------------------------------------------------------------------
    |
    | Untuk sementara kita membaca primary dari:
    |
    | existing_image_primary_{id}
    | image_is_primary[index]
    |
    */

        $primaryExistingIds = [];
        $primaryNewIndexes = [];

        if (isset($validated['primary_image'])) {
            [$primaryImageType, $primaryImageValue] = explode(
                ':',
                $validated['primary_image'],
                2
            );

            if ($primaryImageType === 'existing') {
                $primaryExistingImageId = (int) $primaryImageValue;

                $isActiveExistingImage = $activeExistingImages->contains(
                    fn($image) => (int) $image->id === $primaryExistingImageId
                );

                if (!$isActiveExistingImage) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gambar utama yang dipilih tidak valid.',
                    ], 422);
                }

                $primaryExistingIds[] = $primaryExistingImageId;
            } else {
                $primaryNewImageIndex = (int) $primaryImageValue;

                if (!array_key_exists($primaryNewImageIndex, $images)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gambar utama yang dipilih tidak valid.',
                    ], 422);
                }

                $primaryNewIndexes[] = $primaryNewImageIndex;
            }
        } elseif ($request->hasAny([
            'primary_existing_image_id',
            'primary_new_image_index',
        ])) {
            $primaryExistingImageId =
                $validated['primary_existing_image_id'] ?? null;

            $primaryNewImageIndex =
                $validated['primary_new_image_index'] ?? null;

            if (
                ($primaryExistingImageId === null) ===
                ($primaryNewImageIndex === null)
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Harus terdapat tepat satu gambar utama.',
                ], 422);
            }

            if ($primaryExistingImageId !== null) {
                $primaryExistingImageId = (int) $primaryExistingImageId;

                $isActiveExistingImage = $activeExistingImages->contains(
                    fn($image) => (int) $image->id === $primaryExistingImageId
                );

                if (!$isActiveExistingImage) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gambar utama yang dipilih tidak valid.',
                    ], 422);
                }

                $primaryExistingIds[] = $primaryExistingImageId;
            } else {
                $primaryNewImageIndex = (int) $primaryNewImageIndex;

                if (!array_key_exists($primaryNewImageIndex, $images)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gambar utama yang dipilih tidak valid.',
                    ], 422);
                }

                $primaryNewIndexes[] = $primaryNewImageIndex;
            }
        } else {
            // Accept the previous form payload while an older page is still open.
            foreach ($activeExistingImages as $image) {
                $fieldName =
                    'existing_image_is_primary_' .
                    $image->id;

                if ((int) $request->input($fieldName, 0) === 1) {
                    $primaryExistingIds[] = (int) $image->id;
                }
            }

            foreach ($images as $index => $image) {
                if (
                    isset($primaryFlags[$index]) &&
                    (int) $primaryFlags[$index] === 1
                ) {
                    $primaryNewIndexes[] = $index;
                }
            }
        }

        $totalPrimary =
            count($primaryExistingIds) +
            count($primaryNewIndexes);

        if ($totalPrimary !== 1) {
            return response()->json([
                'success' => false,
                'message' => 'Harus terdapat tepat satu gambar utama.',
            ], 422);
        }

        /*
    |--------------------------------------------------------------------------
    | IMAGE HASH
    |--------------------------------------------------------------------------
    */

        $imageHashes = [];

        $seenHashes = [];

        foreach ($images as $index => $image) {

            $hash = hash_file(
                'sha256',
                $image->getRealPath()
            );

            /*
        |--------------------------------------------------------------------------
        | DUPLICATE DALAM UPLOAD YANG SAMA
        |--------------------------------------------------------------------------
        */

            if (isset($seenHashes[$hash])) {

                return response()->json([
                    'success' => false,
                    'message' =>
                    'Gambar "' .
                        $seenHashes[$hash] .
                        '" dan "' .
                        $image->getClientOriginalName() .
                        '" memiliki isi yang sama.',
                ], 422);
            }

            $seenHashes[$hash] =
                $image->getClientOriginalName();

            $imageHashes[$index] = $hash;
        }

        /*
    |--------------------------------------------------------------------------
    | EXISTING HASH
    |--------------------------------------------------------------------------
    |
    | Hanya gambar existing yang tetap dipertahankan
    | yang digunakan untuk pengecekan duplicate.
    |
    */

        $existingActiveHashes = $activeExistingImages
            ->pluck('image_hash')
            ->filter()
            ->all();

        foreach ($images as $index => $image) {

            if (
                in_array(
                    $imageHashes[$index],
                    $existingActiveHashes,
                    true
                )
            ) {
                return response()->json([
                    'success' => false,
                    'message' =>
                    'Gambar "' .
                        $image->getClientOriginalName() .
                        '" sudah ada pada galeri tersebut.',
                ], 422);
            }
        }

        /*
    |--------------------------------------------------------------------------
    | IMAGE STORAGE PATH
    |--------------------------------------------------------------------------
    */

        $storedFiles = [];

        $uploadPath = public_path('images/gallery-samples');

        if ($uploadPath && !is_dir($uploadPath)) {

            if (!mkdir($uploadPath, 0755, true)) {

                return response()->json([
                    'success' => false,
                    'message' =>
                    'Folder penyimpanan gambar tidak dapat dibuat.',
                ], 500);
            }
        }

        $deletedFilePaths = [];

        foreach ($galleryImages as $galleryImage) {
            if (
                in_array(
                    (int) $galleryImage->id,
                    $deletedImageIds,
                    true
                ) &&
                !empty($galleryImage->image_path)
            ) {
                $deletedFilePaths[] =
                    public_path(
                        'images/gallery-samples/' .
                        basename($galleryImage->image_path)
                    );
            }
        }

        /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

        try {

            DB::beginTransaction();

            /*
        |--------------------------------------------------------------------------
        | ACTOR
        |--------------------------------------------------------------------------
        */

            $actor = Auth::user()->name;

            /*
        |--------------------------------------------------------------------------
        | DELETE EXISTING DATABASE RECORDS
        |--------------------------------------------------------------------------
        */

            if (!empty($deletedImageIds)) {

                DB::table('m_sample_galleries')
                    ->where('engine_id', $engineId)
                    ->where('category_id', $categoryId)
                    ->whereIn('id', $deletedImageIds)
                    ->delete();
            }

            /*
|--------------------------------------------------------------------------
| MOVE EXISTING GALLERY TO TARGET
|--------------------------------------------------------------------------
*/

            if (
                $targetEngineId !== (int) $engineId ||
                $targetCategoryId !== (int) $categoryId
            ) {

                DB::table('m_sample_galleries')
                    ->where('engine_id', $engineId)
                    ->where('category_id', $categoryId)
                    ->update([
                        'engine_id' =>
                        $targetEngineId,

                        'category_id' =>
                        $targetCategoryId,

                        'updated_by' =>
                        $actor,

                        'updated_at' =>
                        now(),
                    ]);
            }

            /*
        |--------------------------------------------------------------------------
        | UPDATE TITLE ALIAS & RESET PRIMARY
        |--------------------------------------------------------------------------
        */

            DB::table('m_sample_galleries')
                ->where('engine_id', $targetEngineId)
                ->where('category_id', $targetCategoryId)
                ->update([
                    'title_alias' => $titleAlias,
                    'is_primary' => false,
                    'updated_by' => $actor,
                    'updated_at' => now(),
                ]);

            /*
        |--------------------------------------------------------------------------
        | UPDATE EXISTING PRIMARY
        |--------------------------------------------------------------------------
        */

            if (!empty($primaryExistingIds)) {

                DB::table('m_sample_galleries')
                    ->where('id', $primaryExistingIds[0])
                    ->update([
                        'is_primary' => true,
                        'updated_by' => $actor,
                        'updated_at' => now(),
                    ]);
            }

            /*
        |--------------------------------------------------------------------------
        | NEXT SORT ORDER
        |--------------------------------------------------------------------------
        */

            $nextOrder = (int) DB::table(
                'm_sample_galleries'
            )
                ->where('engine_id', $targetEngineId)
                ->where('category_id', $targetCategoryId)
                ->max('sort_order');

            /*
        |--------------------------------------------------------------------------
        | INSERT NEW IMAGES
        |--------------------------------------------------------------------------
        */

            foreach ($images as $index => $image) {
                $fileName =
                    'gallery_sample_' .
                    $targetEngineId  .
                    '_' .
                    $targetCategoryId  .
                    '_' .
                    uniqid() .
                    '.webp';

                $filePath =
                    $uploadPath .
                    DIRECTORY_SEPARATOR .
                    $fileName;

                $storedFiles[] = $filePath;
                $this->saveGalleryImageAsWebp($image, $filePath);

                DB::table('m_sample_galleries')->insert([
                    'engine_id' =>
                    $targetEngineId,

                    'category_id' =>
                    $targetCategoryId,

                    'title_alias' =>
                    $titleAlias,

                    'image_path' =>
                    'images/gallery-samples/' .
                        $fileName,

                    'image_name' =>
                    $image->getClientOriginalName(),

                    'image_hash' =>
                    $imageHashes[$index],

                    'is_primary' =>
                    in_array(
                        $index,
                        $primaryNewIndexes,
                        true
                    ),

                    'sort_order' =>
                    $nextOrder +
                        $index +
                        1,

                    'created_by' =>
                    $actor,

                    'created_at' =>
                    now(),

                    'updated_by' =>
                    $actor,

                    'updated_at' =>
                    now(),
                ]);
            }

            DB::commit();

            $fileCleanupIncomplete = false;

            foreach ($deletedFilePaths as $filePath) {
                if (
                    file_exists($filePath) &&
                    !@unlink($filePath)
                ) {
                    $fileCleanupIncomplete = true;
                    Log::warning(
                        'Record gambar Gallery Sampel dihapus, tetapi file fisik gagal dihapus.',
                        [
                            'engine_id' => $engineId,
                            'category_id' => $categoryId,
                            'file_path' => $filePath,
                        ]
                    );
                }
            }

            return response()->json([
                'success' => true,
                'message' => $fileCleanupIncomplete
                    ? 'Galeri sampel berhasil diperbarui, tetapi file fisik yang dihapus belum seluruhnya terhapus.'
                    : 'Galeri sampel berhasil diperbarui.',
            ]);
        } catch (\Throwable $e) {

            DB::rollBack();

            /*
        |--------------------------------------------------------------------------
        | DELETE NEWLY UPLOADED FILES
        |--------------------------------------------------------------------------
        */

            foreach ($storedFiles as $filePath) {

                if (file_exists($filePath)) {
                    if (!@unlink($filePath)) {
                        Log::warning(
                            'Gagal membersihkan file galeri yang baru diunggah.',
                            [
                                'engine_id' => $engineId,
                                'category_id' => $categoryId,
                                'file_path' => $filePath,
                            ]
                        );
                    }
                }
            }

            Log::error(
                'Gagal memperbarui Galeri Sampel.',
                [
                    'error' =>
                    $e->getMessage(),

                    'trace' =>
                    $e->getTraceAsString(),
                ]
            );

            return response()->json([
                'success' => false,
                'message' =>
                'Terjadi kesalahan saat memperbarui galeri sampel.',
            ], 500);
        }
    }

    public function detailsProduct($sampleProductId)
    {
        $sampleProduct = DB::table('m_sample_products')->where('id', $sampleProductId)->first();
        if (!$sampleProduct) {
            abort(404);
        }

        $engine = DB::table('m_engines')->where('id', $sampleProduct->engine_id)->first();
        if (!$engine) {
            abort(404);
        }

        $categories = DB::table('m_sample_product_categories as spc')
            ->join('m_categories as c', 'c.id', '=', 'spc.category_id')
            ->where('spc.sample_product_id', $sampleProductId)
            ->orderBy('spc.id')
            ->select('c.*')
            ->get();

        $category = $categories->first();
        if (!$category) {
            $category = (object) ['id' => 0, 'name' => '-'];
        } else {
            $category = (object) ['id' => $category->id, 'name' => $categories->pluck('name')->implode(', ')];
        }

        $galleryImages = DB::table('m_sample_galleries')
            ->where('sample_product_id', $sampleProductId)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $titleAlias = $sampleProduct->title;

        return view(
            'admin.galery-sample.details',
            compact(
                'sampleProduct',
                'engine',
                'category',
                'titleAlias',
                'galleryImages'
            )
        );
    }

    public function details($engineId, $categoryId)
    {
        /*
    |--------------------------------------------------------------------------
    | ENGINE
    |--------------------------------------------------------------------------
    */

        $engine = DB::table('m_engines')
            ->where('id', $engineId)
            ->first();

        if (!$engine) {
            abort(404);
        }

        /*
    |--------------------------------------------------------------------------
    | CATEGORY
    |--------------------------------------------------------------------------
    */

        $category = DB::table('m_categories')
            ->where('id', $categoryId)
            ->first();

        if (!$category) {
            abort(404);
        }

        /*
    |--------------------------------------------------------------------------
    | GALLERY IMAGES
    |--------------------------------------------------------------------------
    */

        $galleryImages = DB::table('m_sample_galleries')
            ->where('engine_id', $engineId)
            ->where('category_id', $categoryId)
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($galleryImages->isEmpty()) {
            abort(404);
        }

        /*
    |--------------------------------------------------------------------------
    | RETURN VIEW
    |--------------------------------------------------------------------------
    */

        $titleAlias = $galleryImages->first()?->title_alias;

        return view(
            'admin.galery-sample.details',
            compact(
                'engine',
                'category',
                'titleAlias',
                'galleryImages'
            )
        );
    }
}
