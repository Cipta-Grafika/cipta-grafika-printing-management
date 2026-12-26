<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CatalogChatService
{
    private const SESSION_TTL_DAYS = 7;
    private const CONFIDENCE_THRESHOLD = 45.0;

    /**
     * Retrieve or create an active isolated chat session (Sliding 7 Days)
     * and return its conversation history.
     */
    public function getSessionHistory(string $visitorUuid, ?string $sessionToken, ?string $pageUrl, array $clientMeta): array
    {
        $session = $this->findValidSession($visitorUuid, $sessionToken);

        if ($session) {
            DB::table('catalog_chat_sessions')
                ->where('id', $session->id)
                ->update([
                    'current_page_url' => $this->truncateUrl($pageUrl) ?: $session->current_page_url,
                    'updated_at' => now(),
                ]);

            $messages = DB::table('catalog_chat_messages')
                ->where('session_id', $session->id)
                ->orderBy('id')
                ->get()
                ->map(fn ($m) => [
                    'id' => 'db-' . $m->id,
                    'role' => $m->role,
                    'text' => $m->message_text,
                    'products' => json_decode($m->recommended_products ?? '[]', true) ?: [],
                    'quickReplies' => json_decode($m->quick_replies ?? '[]', true) ?: [],
                    'waUrl' => $m->is_unmatched ? $this->buildWaUrl($this->findPreviousUserMessage($session->id, $m->id)) : null,
                ])
                ->values()
                ->all();

            return [
                'session_token' => $session->session_token,
                'last_topic_key' => $session->last_topic_key,
                'messages' => $messages,
            ];
        }

        return [
            'session_token' => null,
            'last_topic_key' => null,
            'messages' => [],
        ];
    }

    /**
     * Process a user chat message, match against dataset intents or live catalog,
     * enforce confidence threshold, and log unmatched questions cleanly.
     */
    public function handleMessage(string $visitorUuid, ?string $sessionToken, string $rawMessage, ?string $pageUrl, array $clientMeta): array
    {
        $cleanMessage = trim(preg_replace('/\s+/', ' ', $rawMessage));
        $session = $this->findOrCreateSession($visitorUuid, $sessionToken, $pageUrl, $clientMeta);
        $now = now();

        // Save user message
        DB::table('catalog_chat_messages')->insert([
            'session_id' => $session->id,
            'role' => 'user',
            'message_text' => $cleanMessage,
            'page_url' => $this->truncateUrl($pageUrl),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // Resolve reply
        $resolution = $this->resolveReply($cleanMessage, $session->last_topic_key);

        $botText = $resolution['text'];
        $matchedTopicKey = $resolution['topic_key'];
        $confidence = $resolution['confidence'];
        $isUnmatched = $resolution['is_unmatched'];
        $products = $resolution['products'];
        $quickReplies = $resolution['quick_replies'];
        $waUrl = $isUnmatched ? $this->buildWaUrl($cleanMessage) : null;

        if ($isUnmatched) {
            $this->logUnmatchedQuestion($cleanMessage, $resolution['normalized'], $session->last_topic_key, $clientMeta['ip'] ?? null);
        }

        // Save bot message
        DB::table('catalog_chat_messages')->insert([
            'session_id' => $session->id,
            'role' => 'bot',
            'message_text' => $botText,
            'matched_topic_key' => $matchedTopicKey,
            'confidence_score' => $confidence,
            'is_unmatched' => $isUnmatched,
            'recommended_products' => json_encode($products, JSON_UNESCAPED_UNICODE),
            'quick_replies' => json_encode($quickReplies, JSON_UNESCAPED_UNICODE),
            'page_url' => $this->truncateUrl($pageUrl),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Update session sliding window & counters
        DB::table('catalog_chat_sessions')
            ->where('id', $session->id)
            ->update([
                'current_page_url' => $this->truncateUrl($pageUrl) ?: $session->current_page_url,
                'last_topic_key' => $matchedTopicKey ?: $session->last_topic_key,
                'message_count' => (int) $session->message_count + 2,
                'has_unmatched' => $session->has_unmatched || $isUnmatched,
                'last_activity_at' => now(),
                'updated_at' => now(),
            ]);

        return [
            'session_token' => $session->session_token,
            'reply' => [
                'text' => $botText,
                'products' => $products,
                'quickReplies' => $quickReplies,
                'waUrl' => $waUrl,
                'matched_topic_key' => $matchedTopicKey,
                'confidence' => $confidence,
            ],
        ];
    }

    /**
     * Start a fresh session token for the visitor without deleting historical sessions.
     */
    public function resetSession(string $visitorUuid, ?string $pageUrl, array $clientMeta): string
    {
        $session = $this->createSession($visitorUuid, $pageUrl, $clientMeta);
        return $session->session_token;
    }

    private function findValidSession(string $visitorUuid, ?string $sessionToken): ?object
    {
        if (!$sessionToken) {
            return null;
        }

        $cutoff = now()->subDays(self::SESSION_TTL_DAYS);

        return DB::table('catalog_chat_sessions')
            ->where('visitor_uuid', $visitorUuid)
            ->where('session_token', $sessionToken)
            ->where(function ($q) use ($cutoff) {
                $q->where('last_activity_at', '>=', $cutoff)
                    ->orWhere(function ($q2) use ($cutoff) {
                        $q2->whereNull('last_activity_at')->where('created_at', '>=', $cutoff);
                    });
            })
            ->first();
    }

    private function findOrCreateSession(string $visitorUuid, ?string $sessionToken, ?string $pageUrl, array $clientMeta): object
    {
        $existing = $this->findValidSession($visitorUuid, $sessionToken);
        if ($existing) {
            return $existing;
        }

        return $this->createSession($visitorUuid, $pageUrl, $clientMeta);
    }

    private function createSession(string $visitorUuid, ?string $pageUrl, array $clientMeta): object
    {
        $ip = $clientMeta['ip'] ?? null;
        $ua = $clientMeta['user_agent'] ?? '';
        $parsed = $this->parseUserAgent($ua);
        $region = $this->resolveRegionCity($ip);
        $now = now();
        $token = Str::random(48);

        $row = [
            'visitor_uuid' => $visitorUuid,
            'session_token' => $token,
            'ip_address' => $ip ? Str::limit($ip, 45, '') : null,
            'region_city' => $region,
            'device_type' => $parsed['device'],
            'os_name' => $parsed['os'],
            'browser_name' => $parsed['browser'],
            'user_agent' => Str::limit($ua, 500, ''),
            'entry_page_url' => $this->truncateUrl($pageUrl),
            'current_page_url' => $this->truncateUrl($pageUrl),
            'last_topic_key' => null,
            'message_count' => 0,
            'has_unmatched' => false,
            'last_activity_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        $id = DB::table('catalog_chat_sessions')->insertGetId($row);
        $row['id'] = $id;

        return (object) $row;
    }

    private function resolveReply(string $rawMessage, ?string $lastTopicKey): array
    {
        $normalized = $this->normalizeText($rawMessage);
        $rawWords = $normalized === '' ? [] : explode(' ', $normalized);
        $tokens = $this->tokenize($normalized);

        // 0. Fast Out-of-Scope Guard for clearly non-printing domains
        if ($this->isClearlyNonPrintingQuery($normalized, $rawWords)) {
            return $this->buildOutOfScopeResponse($normalized, 0.0);
        }

        // 1. Score active intents from DB (pre-compiled & cached)
        $intents = $this->getActiveIntents();
        $bestIntent = null;
        $bestScore = 0.0;

        foreach ($intents as $intent) {
            $score = $this->scoreIntent($normalized, $rawWords, $tokens, $intent);
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestIntent = $intent;
            }
        }

        if ($bestIntent && $bestScore >= self::CONFIDENCE_THRESHOLD) {
            $products = $this->findMatchingProducts($bestIntent['product_keywords_list'] ?? [], 3);

            return [
                'text' => $bestIntent['answer_text'],
                'topic_key' => $bestIntent['topic_key'],
                'confidence' => round(min(100, $bestScore), 2),
                'is_unmatched' => false,
                'products' => $products,
                'quick_replies' => $bestIntent['quick_replies_list'] ?? [],
                'normalized' => $normalized,
            ];
        }

        // 2. Fallback to direct live catalog product search (only if strong match)
        $directProducts = $this->searchLiveCatalogDirectly($normalized, $tokens);
        if (!empty($directProducts)) {
            $names = collect($directProducts)->pluck('title')->implode(', ');
            return [
                'text' => "Untuk kebutuhan Anda, produk yang paling mendekati di katalog kami adalah **{$names}**. Silakan klik produk di bawah ini untuk memilih bahan, ukuran, dan melihat estimasi harganya langsung:",
                'topic_key' => $lastTopicKey,
                'confidence' => 60.0,
                'is_unmatched' => false,
                'products' => $directProducts,
                'quick_replies' => [
                    ['label' => 'Cara pesan & bayar', 'query' => 'bagaimana cara pesan dan pembayarannya'],
                    ['label' => 'Minimal order', 'query' => 'berapa minimal order'],
                ],
                'normalized' => $normalized,
            ];
        }

        // 3. Clear Out-of-Scope / Unmatched Handover (Never force an unrelated or ambiguous answer)
        return $this->buildOutOfScopeResponse($normalized, $bestScore);
    }

    private function buildOutOfScopeResponse(string $normalized, float $bestScore): array
    {
        return [
            'text' => "Mohon maaf, saya khusus membantu informasi seputar produk cetak, bahan, estimasi harga, dan pemesanan di **Cipta Grafika**.\n\nJika pertanyaan Anda berkaitan dengan kebutuhan cetak khusus atau di luar informasi katalog, Anda dapat langsung menghubungi tim admin kami via WhatsApp (teks pertanyaan Anda sudah otomatis disiapkan), atau pilih topik panduan di bawah ini:",
            'topic_key' => null,
            'confidence' => round($bestScore, 2),
            'is_unmatched' => true,
            'products' => [],
            'quick_replies' => [
                ['label' => 'Daftar semua produk', 'query' => 'produk apa saja yang tersedia di cipta grafika'],
                ['label' => 'Menu kafe tahan air', 'query' => 'mau bikin buku menu kafe yang tahan air'],
                ['label' => 'Stiker label kemasan', 'query' => 'mau cetak stiker label kemasan tahan air'],
                ['label' => 'Cara pesan & bayar', 'query' => 'bagaimana cara pesan dan pembayarannya'],
            ],
            'normalized' => $normalized,
        ];
    }

    private function isClearlyNonPrintingQuery(string $normalized, array $rawWords): bool
    {
        if ($normalized === '') {
            return true;
        }

        // Strong printing product/service terms override non-printing guard
        $strongPrintingTerms = [
            'stiker', 'sticker', 'banner', 'spanduk', 'baliho', 'brosur', 'flyer',
            'kalender', 'kartu nama', 'nota', 'kwitansi', 'faktur', 'lanyard',
            'id card', 'name tag', 'plakat', 'mug', 'akrilik', 'gantungan kunci',
            'skripsi', 'makalah', 'map folder', 'menu resto', 'buku menu', 'poster',
            'a3', 'art carton', 'art paper', 'laminasi', 'ncr', 'cipta grafika',
            'canva', 'cmyk', 'dpi', 'cdr', 'estimasi', 'penawaran', 'cetakia',
        ];
        foreach ($strongPrintingTerms as $term) {
            if ($this->hasWholePhraseMatch($normalized, $term)) {
                return false;
            }
        }

        $nonPrintingPatterns = [
            'service hp', 'servis hp', 'lcd pecah', 'ganti lcd', 'laptop gaming',
            'resep', 'nastar', 'masak', 'goreng', 'bioskop', 'jadwal film',
            'cuaca', 'hujan', 'gempa', 'presiden', 'politik', 'coding', 'laravel',
            'javascript', 'python', 'uang palsu', 'saham', 'crypto', 'bitcoin',
            'obat', 'penyakit', 'dokter', 'jadwal bola', 'skor bola',
        ];
        foreach ($nonPrintingPatterns as $pattern) {
            if ($this->hasWholePhraseMatch($normalized, $pattern)) {
                return true;
            }
        }

        return false;
    }

    private function getActiveIntents(): array
    {
        return Cache::remember('catalog_chat_active_intents_v2', 3600, function () {
            return DB::table('m_catalog_chat_intents')
                ->where('is_active', true)
                ->orderByDesc('priority')
                ->get()
                ->map(function ($row) {
                    $rawKeywords = json_decode($row->keywords_synonyms ?? '[]', true) ?: [];
                    $compiledKeywords = [];
                    foreach ($rawKeywords as $kw) {
                        $normKw = $this->normalizeText((string) $kw);
                        if ($normKw === '') {
                            continue;
                        }
                        $rawKwWords = array_values(array_filter(explode(' ', $normKw), fn ($w) => $w !== ''));
                        $compiledKeywords[] = [
                            'norm' => $normKw,
                            'words' => $rawKwWords,
                            'is_multi' => count($rawKwWords) >= 2,
                        ];
                    }

                    return [
                        'id' => (int) $row->id,
                        'topic_key' => (string) $row->topic_key,
                        'category' => (string) $row->category,
                        'title' => (string) $row->title,
                        'answer_text' => (string) $row->answer_text,
                        'priority' => (int) $row->priority,
                        'keywords_list' => $rawKeywords,
                        'compiled_keywords' => $compiledKeywords,
                        'product_keywords_list' => json_decode($row->product_match_keywords ?? '[]', true) ?: [],
                        'quick_replies_list' => json_decode($row->quick_replies ?? '[]', true) ?: [],
                    ];
                })
                ->all();
        });
    }

    private function scoreIntent(string $normalized, array $rawWords, array $tokens, array $intent): float
    {
        $compiledKeywords = $intent['compiled_keywords'] ?? [];
        if (empty($compiledKeywords) || $normalized === '') {
            return 0.0;
        }

        $maxKeywordScore = 0.0;
        $hitCount = 0;

        foreach ($compiledKeywords as $kwItem) {
            $normKw = $kwItem['norm'] ?? '';
            $kwWords = $kwItem['words'] ?? [];
            $isMulti = (bool) ($kwItem['is_multi'] ?? false);
            if ($normKw === '' || empty($kwWords)) {
                continue;
            }

            // Whole-word / whole-phrase boundary match (prevents e.g. "ai" matching inside "bagaimana")
            if ($this->hasWholePhraseMatch($normalized, $normKw)) {
                $lenBonus = min(25, mb_strlen($normKw) * 1.4) + ($isMulti ? 6.0 : 0.0);
                $score = 65.0 + $lenBonus;
                $maxKeywordScore = max($maxKeywordScore, $score);
                $hitCount++;
                continue;
            }

            // Token overlap & strict fuzzy typo tolerance (use raw words for multi-word keywords so stopwords like "dari"/"cetak" are not dropped)
            $targetWords = $isMulti ? $rawWords : $tokens;
            if (empty($targetWords)) {
                continue;
            }

            $matchedKwTokens = 0.0;
            foreach ($kwWords as $kt) {
                $bestTokenSim = 0.0;
                foreach ($targetWords as $ut) {
                    if ($ut === $kt) {
                        $bestTokenSim = 1.0;
                        break;
                    }
                    if (mb_strlen($kt) >= 5 && mb_strlen($ut) >= 5) {
                        similar_text($kt, $ut, $pct);
                        if ($pct >= 84.0) {
                            $bestTokenSim = max($bestTokenSim, $pct / 100.0);
                        }
                    }
                }
                $matchedKwTokens += $bestTokenSim;
            }

            $ratio = $matchedKwTokens / count($kwWords);
            if ($ratio >= 0.80) {
                $score = 50.0 * $ratio;
                $maxKeywordScore = max($maxKeywordScore, $score);
                $hitCount++;
            }
        }

        if ($maxKeywordScore <= 0) {
            return 0.0;
        }

        $multiHitBonus = min(15.0, max(0, $hitCount - 1) * 5.0);
        $priorityBonus = min(10.0, ((int) ($intent['priority'] ?? 0)) * 0.25);

        return min(100.0, $maxKeywordScore + $multiHitBonus + $priorityBonus);
    }

    private function findMatchingProducts(array $keywords, int $limit = 3): array
    {
        if (empty($keywords)) {
            return [];
        }

        $catalog = $this->getLiveCatalogIndex();
        $matches = [];

        foreach ($catalog as $prod) {
            $hay = $this->normalizeText($prod['title'] . ' ' . $prod['category_name']);
            foreach ($keywords as $kw) {
                $normKw = $this->normalizeText((string) $kw);
                if ($normKw !== '' && str_contains($hay, $normKw)) {
                    $matches[$prod['url']] = $prod;
                    break;
                }
            }
            if (count($matches) >= $limit) {
                break;
            }
        }

        return array_values($matches);
    }

    private function searchLiveCatalogDirectly(string $normalized, array $tokens): array
    {
        $genericExclusions = [
            'custom', 'cetak', 'produk', 'mini', 'ukuran', 'warna', 'bahan',
            'hari', 'kota', 'daerah', 'harga', 'pesan', 'order', 'besar', 'kecil',
            'standar', 'paket', 'lembar', 'kertas', 'indoor', 'outdoor',
        ];
        $meaningfulTokens = array_values(array_filter(
            $tokens,
            fn ($t) => mb_strlen($t) >= 4 && !in_array($t, $genericExclusions, true)
        ));
        if (empty($meaningfulTokens)) {
            return [];
        }

        $catalog = $this->getLiveCatalogIndex();
        $scored = [];

        foreach ($catalog as $prod) {
            $hay = $this->normalizeText($prod['title'] . ' ' . $prod['category_name']);
            $hits = 0;
            foreach ($meaningfulTokens as $tok) {
                if ($this->hasWholePhraseMatch($hay, $tok)) {
                    $hits++;
                }
            }
            if ($hits > 0) {
                $scored[] = ['prod' => $prod, 'hits' => $hits];
            }
        }

        usort($scored, fn ($a, $b) => $b['hits'] <=> $a['hits']);

        return collect($scored)
            ->take(3)
            ->pluck('prod')
            ->values()
            ->all();
    }

    private function hasWholePhraseMatch(string $haystack, string $needle): bool
    {
        if ($haystack === '' || $needle === '') {
            return false;
        }
        $pattern = '/(?<![\p{L}\p{N}])' . preg_quote($needle, '/') . '(?![\p{L}\p{N}])/u';
        return (bool) preg_match($pattern, $haystack);
    }

    private function getLiveCatalogIndex(): array
    {
        return Cache::remember('catalog_chat_live_products_v1', 600, function () {
            $items = [];

            // 1. Sample products (custom multi-category)
            $sampleProducts = DB::table('m_sample_products as sp')
                ->join('m_engines as e', 'e.id', '=', 'sp.engine_id')
                ->where('sp.status', 'Active')
                ->where('e.status', 'Active')
                ->select('sp.id', 'sp.engine_id', 'sp.title', 'e.name as engine_name')
                ->get();

            $spIds = $sampleProducts->pluck('id')->all();
            $spCats = !empty($spIds)
                ? DB::table('m_sample_product_categories as spc')
                    ->join('m_categories as c', 'c.id', '=', 'spc.category_id')
                    ->whereIn('spc.sample_product_id', $spIds)
                    ->orderBy('spc.id')
                    ->select('spc.sample_product_id', 'c.id as category_id', 'c.name as category_name')
                    ->get()
                    ->groupBy('sample_product_id')
                : collect();

            foreach ($sampleProducts as $sp) {
                $cats = $spCats->get($sp->id, collect());
                $firstCat = $cats->first();
                $catNames = $cats->pluck('category_name')->implode(', ');
                $items[] = [
                    'title' => trim((string) $sp->title) ?: ($catNames ?: 'Produk Custom'),
                    'category_name' => $sp->engine_name . ($catNames ? ' · ' . $catNames : ''),
                    'url' => route('user_product_details', [
                        'type' => 'gallery',
                        'sample_product_id' => (int) $sp->id,
                        'engine_id' => (int) $sp->engine_id,
                        'category_id' => $firstCat ? (int) $firstCat->category_id : 0,
                    ]),
                ];
            }

            // 2. Display & Merchandise products (with Akrilik UV & Gantungan Kunci split)
            $displayRows = DB::table('m_display_products as p')
                ->join('m_categories as c', 'c.id', '=', 'p.category_id')
                ->where('p.status', 'Active')
                ->select('p.id', 'p.display_name', 'c.name as category_name')
                ->get();

            foreach ($displayRows as $row) {
                $lower = strtolower($row->display_name);
                if (str_contains($lower, 'akrilik') && str_contains($lower, 'gantungan')) {
                    $items[] = [
                        'title' => 'Akrilik UV',
                        'category_name' => 'Souvenir · Standee & Cetak Akrilik UV',
                        'url' => route('user_product_details', [
                            'type' => 'display',
                            'id' => (int) $row->id,
                            'variant_group' => 'akrilik',
                        ]),
                    ];
                    $items[] = [
                        'title' => 'Gantungan Kunci Custom',
                        'category_name' => 'Souvenir · Acrylic 1/2 Muka & Plastik',
                        'url' => route('user_product_details', [
                            'type' => 'display',
                            'id' => (int) $row->id,
                            'variant_group' => 'ganci',
                        ]),
                    ];
                    continue;
                }

                $items[] = [
                    'title' => $row->display_name,
                    'category_name' => $row->category_name,
                    'url' => route('user_product_details', [
                        'type' => 'display',
                        'id' => (int) $row->id,
                    ]),
                ];
            }

            return $items;
        });
    }

    private function logUnmatchedQuestion(string $rawMessage, string $normalized, ?string $lastTopicKey, ?string $ip): void
    {
        $existing = DB::table('catalog_chat_unmatched_logs')
            ->where('normalized_message', $normalized)
            ->first();

        if ($existing) {
            DB::table('catalog_chat_unmatched_logs')
                ->where('id', $existing->id)
                ->update([
                    'hit_count' => (int) $existing->hit_count + 1,
                    'last_topic_key' => $lastTopicKey ?: $existing->last_topic_key,
                    'updated_at' => now(),
                ]);
            return;
        }

        DB::table('catalog_chat_unmatched_logs')->insert([
            'user_message' => $rawMessage,
            'normalized_message' => $normalized,
            'last_topic_key' => $lastTopicKey,
            'hit_count' => 1,
            'is_resolved' => false,
            'ip_address' => $ip ? Str::limit($ip, 45, '') : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function findPreviousUserMessage(int $sessionId, int $botMessageId): string
    {
        return (string) DB::table('catalog_chat_messages')
            ->where('session_id', $sessionId)
            ->where('role', 'user')
            ->where('id', '<', $botMessageId)
            ->orderByDesc('id')
            ->value('message_text');
    }

    private function buildWaUrl(string $question): string
    {
        $text = "Halo Admin Cipta Grafika,\nSaya ingin konsultasi mengenai:\n\"" . trim($question) . '"';
        return 'https://wa.me/6285212821022?text=' . rawurlencode($text);
    }

    private function normalizeText(string $text): string
    {
        $s = mb_strtolower($text, 'UTF-8');
        // Normalize common printing typos & colloquial variants
        $replacements = [
            'aklirik' => 'akrilik',
            'acrylic' => 'akrilik',
            'kalnder' => 'kalender',
            'kalendar' => 'kalender',
            'flayer' => 'flyer',
            'sticker' => 'stiker',
            'xbanner' => 'x banner',
            'x-banner' => 'x banner',
            'rollup' => 'roll up',
            'ganci' => 'gantungan kunci',
            'cafe' => 'kafe',
        ];
        $s = strtr($s, $replacements);
        $s = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $s);
        return trim(preg_replace('/\s+/', ' ', $s));
    }

    private function tokenize(string $normalized): array
    {
        if ($normalized === '') {
            return [];
        }
        $stopWords = [
            'yang', 'untuk', 'buat', 'mau', 'bikin', 'cetak', 'ada', 'bisa', 'gak', 'nggak',
            'tidak', 'apa', 'saya', 'aku', 'kami', 'dan', 'atau', 'di', 'ke', 'dari', 'ini',
            'itu', 'ya', 'dong', 'kak', 'min', 'admin', 'cipta', 'grafika', 'tersedia', 'saja',
        ];
        $parts = explode(' ', $normalized);
        return array_values(array_filter($parts, fn ($w) => $w !== '' && !in_array($w, $stopWords, true)));
    }

    private function parseUserAgent(string $ua): array
    {
        $lower = strtolower($ua);

        $device = 'Desktop';
        if (str_contains($lower, 'ipad') || str_contains($lower, 'tablet')) {
            $device = 'Tablet';
        } elseif (str_contains($lower, 'mobile') || str_contains($lower, 'android') || str_contains($lower, 'iphone')) {
            $device = 'Mobile';
        }

        $os = 'Lainnya';
        if (str_contains($lower, 'windows')) $os = 'Windows';
        elseif (str_contains($lower, 'android')) $os = 'Android';
        elseif (str_contains($lower, 'iphone') || str_contains($lower, 'ipad')) $os = 'iOS';
        elseif (str_contains($lower, 'mac os') || str_contains($lower, 'macintosh')) $os = 'macOS';
        elseif (str_contains($lower, 'linux')) $os = 'Linux';

        $browser = 'Lainnya';
        if (str_contains($lower, 'edg/')) $browser = 'Edge';
        elseif (str_contains($lower, 'opr/') || str_contains($lower, 'opera')) $browser = 'Opera';
        elseif (str_contains($lower, 'chrome/')) $browser = 'Chrome';
        elseif (str_contains($lower, 'firefox/')) $browser = 'Firefox';
        elseif (str_contains($lower, 'safari/')) $browser = 'Safari';

        return compact('device', 'os', 'browser');
    }

    private function resolveRegionCity(?string $ip): string
    {
        if (!$ip || $ip === '127.0.0.1' || $ip === '::1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return 'Lokal / Purwakarta';
        }

        if (Cache::has('geoip_circuit_open')) {
            return 'Tidak Diketahui';
        }

        return Cache::remember('geoip_city_' . md5($ip), 86400, function () use ($ip) {
            try {
                $res = Http::connectTimeout(0.5)->timeout(0.8)->get("http://ip-api.com/json/{$ip}?fields=status,city,regionName");
                if ($res->successful()) {
                    $data = $res->json();
                    if (($data['status'] ?? '') === 'success') {
                        $parts = array_filter([$data['city'] ?? null, $data['regionName'] ?? null]);
                        if (!empty($parts)) {
                            return Str::limit(implode(', ', $parts), 120, '');
                        }
                    }
                } elseif ($res->status() === 429 || $res->serverError()) {
                    Cache::put('geoip_circuit_open', true, 600);
                }
            } catch (\Throwable $e) {
                // Open circuit briefly under network/timeout issues so high traffic never stalls
                Cache::put('geoip_circuit_open', true, 300);
            }
            return 'Tidak Diketahui';
        });
    }

    private function truncateUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }
        return Str::limit(trim($url), 500, '');
    }
}
