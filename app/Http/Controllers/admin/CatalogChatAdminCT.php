<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogChatAdminCT extends Controller
{
    public function index(Request $request)
    {
        $stats = [
            'total_sessions' => DB::table('catalog_chat_sessions')->count(),
            'sessions_today' => DB::table('catalog_chat_sessions')
                ->whereDate('created_at', now()->toDateString())
                ->count(),
            'total_messages' => DB::table('catalog_chat_messages')->count(),
            'unresolved_unmatched' => DB::table('catalog_chat_unmatched_logs')
                ->where('is_resolved', false)
                ->count(),
            'active_intents' => DB::table('m_catalog_chat_intents')
                ->where('is_active', true)
                ->count(),
            'total_intents' => DB::table('m_catalog_chat_intents')->count(),
        ];

        $deviceBreakdown = DB::table('catalog_chat_sessions')
            ->selectRaw("COALESCE(NULLIF(TRIM(device_type), ''), 'Tidak Diketahui') as label, COUNT(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $regionBreakdown = DB::table('catalog_chat_sessions')
            ->selectRaw("COALESCE(NULLIF(TRIM(region_city), ''), 'Tidak Diketahui') as label, COUNT(*) as total")
            ->groupBy('label')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $sessions = DB::table('catalog_chat_sessions')
            ->orderByDesc('last_activity_at')
            ->orderByDesc('id')
            ->limit(50)
            ->get();

        $unmatchedLogs = DB::table('catalog_chat_unmatched_logs')
            ->orderBy('is_resolved', 'asc')
            ->orderByDesc('hit_count')
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        $intents = DB::table('m_catalog_chat_intents')
            ->orderByDesc('is_active')
            ->orderByDesc('priority')
            ->orderBy('title')
            ->get()
            ->map(function ($row) {
                $row->keywords_list = json_decode($row->keywords_synonyms ?? '[]', true) ?: [];
                $row->product_keywords_list = json_decode($row->product_match_keywords ?? '[]', true) ?: [];
                $row->quick_replies_list = json_decode($row->quick_replies ?? '[]', true) ?: [];
                return $row;
            });

        return view('admin.catalog-chat.index', compact(
            'stats',
            'deviceBreakdown',
            'regionBreakdown',
            'sessions',
            'unmatchedLogs',
            'intents'
        ));
    }

    public function sessionMessages($id): JsonResponse
    {
        $session = DB::table('catalog_chat_sessions')->where('id', (int) $id)->first();
        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan.'], 404);
        }

        $messages = DB::table('catalog_chat_messages')
            ->where('session_id', $session->id)
            ->orderBy('id')
            ->get()
            ->map(function ($m) {
                $m->recommended_products_list = json_decode($m->recommended_products ?? '[]', true) ?: [];
                return $m;
            });

        return response()->json([
            'success' => true,
            'session' => $session,
            'messages' => $messages,
        ]);
    }

    public function storeIntent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'topic_key' => ['nullable', 'string', 'max:100'],
            'category' => ['required', 'string', 'in:product_recommendation,material_guide,order_flow,general'],
            'keywords_raw' => ['required', 'string', 'max:2000'],
            'answer_text' => ['required', 'string', 'max:4000'],
            'product_keywords_raw' => ['nullable', 'string', 'max:1000'],
            'quick_replies_raw' => ['nullable', 'string', 'max:2000'],
            'priority' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $baseKey = Str::slug(($validated['topic_key'] ?? '') ?: $validated['title'], '_');
        if ($baseKey === '') {
            $baseKey = 'intent_' . time();
        }
        $topicKey = $baseKey;
        $suffix = 1;
        while (DB::table('m_catalog_chat_intents')->where('topic_key', $topicKey)->exists()) {
            $topicKey = $baseKey . '_' . (++$suffix);
        }

        $keywords = $this->parseCommaList($validated['keywords_raw']);
        if (empty($keywords)) {
            return response()->json(['success' => false, 'message' => 'Minimal isi 1 kata kunci / sinonim.'], 422);
        }

        $productKeywords = $this->parseCommaList($validated['product_keywords_raw'] ?? '');
        $quickReplies = $this->parseQuickReplies($validated['quick_replies_raw'] ?? '');
        $actor = Auth::user()?->name ?? 'Administrator';
        $now = now();

        $id = DB::table('m_catalog_chat_intents')->insertGetId([
            'topic_key' => $topicKey,
            'category' => $validated['category'],
            'title' => trim($validated['title']),
            'keywords_synonyms' => json_encode($keywords, JSON_UNESCAPED_UNICODE),
            'answer_text' => trim($validated['answer_text']),
            'product_match_keywords' => json_encode($productKeywords, JSON_UNESCAPED_UNICODE),
            'quick_replies' => json_encode($quickReplies, JSON_UNESCAPED_UNICODE),
            'priority' => (int) ($validated['priority'] ?? 15),
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'created_by' => $actor,
            'updated_by' => $actor,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Cache::forget('catalog_chat_active_intents_v2');

        return response()->json([
            'success' => true,
            'message' => 'Intent baru berhasil ditambahkan.',
            'id' => $id,
        ]);
    }

    public function updateIntent(Request $request, $id): JsonResponse
    {
        $intent = DB::table('m_catalog_chat_intents')->where('id', (int) $id)->first();
        if (!$intent) {
            return response()->json(['success' => false, 'message' => 'Intent tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'in:product_recommendation,material_guide,order_flow,general'],
            'keywords_raw' => ['required', 'string', 'max:2000'],
            'answer_text' => ['required', 'string', 'max:4000'],
            'product_keywords_raw' => ['nullable', 'string', 'max:1000'],
            'quick_replies_raw' => ['nullable', 'string', 'max:2000'],
            'priority' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $keywords = $this->parseCommaList($validated['keywords_raw']);
        if (empty($keywords)) {
            return response()->json(['success' => false, 'message' => 'Minimal isi 1 kata kunci / sinonim.'], 422);
        }

        $productKeywords = $this->parseCommaList($validated['product_keywords_raw'] ?? '');
        $quickReplies = $this->parseQuickReplies($validated['quick_replies_raw'] ?? '');

        DB::table('m_catalog_chat_intents')
            ->where('id', $intent->id)
            ->update([
                'category' => $validated['category'],
                'title' => trim($validated['title']),
                'keywords_synonyms' => json_encode($keywords, JSON_UNESCAPED_UNICODE),
                'answer_text' => trim($validated['answer_text']),
                'product_match_keywords' => json_encode($productKeywords, JSON_UNESCAPED_UNICODE),
                'quick_replies' => json_encode($quickReplies, JSON_UNESCAPED_UNICODE),
                'priority' => (int) ($validated['priority'] ?? 15),
                'is_active' => (bool) ($validated['is_active'] ?? true),
                'updated_by' => Auth::user()?->name ?? 'Administrator',
                'updated_at' => now(),
            ]);

        Cache::forget('catalog_chat_active_intents_v2');

        return response()->json([
            'success' => true,
            'message' => 'Intent berhasil diperbarui.',
        ]);
    }

    public function toggleIntent($id): JsonResponse
    {
        $intent = DB::table('m_catalog_chat_intents')->where('id', (int) $id)->first();
        if (!$intent) {
            return response()->json(['success' => false, 'message' => 'Intent tidak ditemukan.'], 404);
        }

        $newState = !$intent->is_active;
        DB::table('m_catalog_chat_intents')
            ->where('id', $intent->id)
            ->update([
                'is_active' => $newState,
                'updated_by' => Auth::user()?->name ?? 'Administrator',
                'updated_at' => now(),
            ]);

        Cache::forget('catalog_chat_active_intents_v2');

        return response()->json([
            'success' => true,
            'is_active' => $newState,
            'message' => $newState ? 'Intent diaktifkan.' : 'Intent dinonaktifkan.',
        ]);
    }

    public function destroyIntent($id): JsonResponse
    {
        $deleted = DB::table('m_catalog_chat_intents')->where('id', (int) $id)->delete();
        if (!$deleted) {
            return response()->json(['success' => false, 'message' => 'Intent tidak ditemukan.'], 404);
        }

        Cache::forget('catalog_chat_active_intents_v2');

        return response()->json([
            'success' => true,
            'message' => 'Intent berhasil dihapus.',
        ]);
    }

    public function resolveUnmatched($id): JsonResponse
    {
        $updated = DB::table('catalog_chat_unmatched_logs')
            ->where('id', (int) $id)
            ->update([
                'is_resolved' => true,
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return response()->json(['success' => false, 'message' => 'Log tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pertanyaan ditandai selesai.',
        ]);
    }

    private function parseCommaList(string $raw): array
    {
        return collect(preg_split('/[,\n]+/', $raw))
            ->map(fn ($v) => trim((string) $v))
            ->filter(fn ($v) => $v !== '')
            ->unique()
            ->values()
            ->all();
    }

    private function parseQuickReplies(string $raw): array
    {
        return collect(preg_split('/\r?\n/', $raw))
            ->map(fn ($line) => trim((string) $line))
            ->filter(fn ($line) => $line !== '')
            ->map(function ($line) {
                $parts = explode('|', $line, 2);
                $label = trim($parts[0]);
                $query = isset($parts[1]) && trim($parts[1]) !== '' ? trim($parts[1]) : $label;
                return ['label' => $label, 'query' => $query];
            })
            ->values()
            ->all();
    }
}
