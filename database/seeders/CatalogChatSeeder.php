<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CatalogChatSeeder extends Seeder
{
    /**
     * Mengisi dataset lengkap (30+ topik) untuk Chat Assistant Web Katalog Publik
     * mencakup produk, fungsi bahan, estimasi, alur pesan, & percakapan natural.
     * Idempoten: aman dijalankan berulang kali tanpa duplikasi.
     */
    public function run(): void
    {
        $now = now();

        $intents = [
            // =========================================================
            // 1. PERCAPAKAN NATURAL (SAPAAN & PENUTUP)
            // =========================================================
            [
                'topic_key' => 'sapaan_awal',
                'category' => 'general',
                'title' => 'Sapaan Pembuka Pelanggan',
                'keywords_synonyms' => [
                    'halo', 'hallo', 'hai', 'hi', 'hey', 'permisi', 'assalamualaikum',
                    'selamat pagi', 'selamat siang', 'selamat sore', 'selamat malam', 'pagi min', 'siang min',
                ],
                'answer_text' => "Halo! Selamat datang di **Cipta Grafika**.\nSaya siap membantu Anda memilih produk cetak, bahan yang tepat, minimal order, hingga cara cek estimasi harga. Sedang berencana cetak apa hari ini?",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Menu kafe tahan air', 'query' => 'mau bikin buku menu kafe yang tahan air'],
                    ['label' => 'Stiker label kemasan', 'query' => 'mau cetak stiker label kemasan tahan air'],
                    ['label' => 'Banner berdiri acara', 'query' => 'banner berdiri buat acara'],
                    ['label' => 'Daftar semua produk', 'query' => 'produk apa saja yang tersedia di cipta grafika'],
                ],
                'priority' => 25,
            ],
            [
                'topic_key' => 'terima_kasih_penutup',
                'category' => 'general',
                'title' => 'Ucapan Terima Kasih & Penutup',
                'keywords_synonyms' => [
                    'terima kasih', 'terimakasih', 'makasih', 'thanks', 'thank you', 'oke siap', 'sip', 'baik min', 'ok min',
                ],
                'answer_text' => 'Sama-sama! Jika masih ada pertanyaan seputar produk cetak, pemilihan bahan, atau estimasi harga, silakan tanyakan lagi kapan saja ya.',
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Cara pesan & bayar', 'query' => 'bagaimana cara pesan dan pembayarannya'],
                    ['label' => 'Lihat semua produk', 'query' => 'produk apa saja yang tersedia di cipta grafika'],
                ],
                'priority' => 22,
            ],
            [
                'topic_key' => 'daftar_semua_produk',
                'category' => 'product_recommendation',
                'title' => 'Daftar Lengkap Produk & Kategori Katalog',
                'keywords_synonyms' => [
                    'produk apa saja', 'produk apa aja', 'produk yang tersedia', 'produk yang ada',
                    'produk tersedia', 'ada produk apa', 'ada produk', 'produk apa',
                    'tersedia apa saja', 'ada apa saja', 'daftar produk',
                    'jual apa saja', 'layanan apa saja', 'katalog lengkap', 'bisa cetak apa saja',
                    'kategori produk', 'semua produk',
                ],
                'answer_text' => "Katalog **Cipta Grafika** mencakup **6 kategori layanan**:\n1. **Cetak Lembaran (A3+)**: Kartu Nama, Cetak Foto Studio HD, Poster, Menu Resto, Map Folder, Stiker & Label, Print Dokumen BW.\n2. **Spanduk & Format Besar**: Spanduk/Baliho Outdoor & Indoor, Stiker Roll.\n3. **Display Promosi**: X-Banner, Roll Up Banner, Door Frame, Brosur & Flyer, Kalender Dinding & Meja.\n4. **Identitas Korporat**: Tali Lanyard, Kartu PVC (ID Card & KTA), Papan Nama Dada.\n5. **Formulir Administrasi**: Buku Nota (NCR & HVS).\n6. **Souvenir & Merchandise**: Plakat (Akrilik UV & Kayu), Mug Sublimasi, Akrilik UV (Standee), Gantungan Kunci Custom.",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Panduan bahan kertas', 'query' => 'bedanya art paper dan art carton'],
                    ['label' => 'Cara pesan & bayar', 'query' => 'bagaimana cara pesan dan pembayarannya'],
                ],
                'priority' => 24,
            ],

            // =========================================================
            // 2. PRODUK A3+, OFFSET & PANDUAN KERTAS / STIKER
            // =========================================================
            [
                'topic_key' => 'menu_resto_tahan_air',
                'category' => 'product_recommendation',
                'title' => 'Buku / Lembar Menu Resto & Kafe Tahan Air',
                'keywords_synonyms' => [
                    'menu resto', 'menu kafe', 'menu cafe', 'buku menu', 'daftar menu',
                    'menu tahan air', 'menu anti air', 'menu makanan', 'menu minuman', 'lembar menu',
                ],
                'answer_text' => 'Untuk menu kafe/resto agar awet, kaku, dan tahan cipratan air, kami rekomendasikan produk **Menu Resto** dengan bahan **Art Carton** (260–310 gsm) ditambah **Finishing Laminasi Doff** (elegan & tidak silau) atau **Laminasi Glossy** (mengkilap & warna lebih cerah).',
                'product_match_keywords' => ['Menu Resto'],
                'quick_replies' => [
                    ['label' => 'Bedanya Doff vs Glossy?', 'query' => 'apa bedanya laminasi doff dan glossy'],
                    ['label' => 'Cara cek estimasi harga', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 24,
            ],
            [
                'topic_key' => 'stiker_label_kemasan',
                'category' => 'product_recommendation',
                'title' => 'Stiker Label Kemasan (Chromo vs Vinyl Tahan Air)',
                'keywords_synonyms' => [
                    'stiker', 'stiker kemasan', 'label kemasan', 'stiker makanan', 'stiker minuman',
                    'stiker botol', 'stiker tahan air', 'stiker anti air', 'stiker chromo', 'stiker vinyl',
                    'stiker transparan', 'stiker a3', 'label produk',
                ],
                'answer_text' => "Untuk stiker label kemasan di A3+, sesuaikan bahannya dengan kondisi produk Anda:\n• **Stiker Chromo**: Bahan kertas mengkilap yang ekonomis, cocok untuk kemasan kering (dus kue, snack, kotak makanan).\n• **Stiker Vinyl / Transparan**: Bahan plastik tahan air & tidak mudah sobek, paling cocok untuk botol minuman dingin, frozen food, atau produk yang sering terkena air.\nTersedia juga opsi **Kiss Cut** (setengah putus) dan **Die Cut** (putus per bentuk).",
                'product_match_keywords' => ['Stiker', 'Sticker'],
                'quick_replies' => [
                    ['label' => 'Bedanya Kiss Cut vs Die Cut?', 'query' => 'bedanya kiss cut dan die cut'],
                    ['label' => 'Cara hitung muat per lembar', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 22,
            ],
            [
                'topic_key' => 'stiker_cutting_kiss_vs_die',
                'category' => 'material_guide',
                'title' => 'Perbedaan Cutting Kiss Cut vs Die Cut & Perforasi',
                'keywords_synonyms' => [
                    'kiss cut', 'die cut', 'perforasi', 'bedanya kiss cut dan die cut',
                    'potong stiker', 'jasa potong stiker', 'cutting stiker',
                ],
                'answer_text' => "Perbedaan jenis cutting pada cetak lembaran A3+:\n• **Kiss Cut**: Potong setengah putus mengikuti pola stiker, sehingga stiker masih menempel di lembaran alasnya dan tinggal dikelupas.\n• **Die Cut**: Potong putus total menembus alas mengikuti bentuk desain, jadi stiker langsung terpisah per pcs.\n• **Perforasi**: Garis cacah putus-putus agar mudah disobek (sering untuk kupon/tiket).",
                'product_match_keywords' => ['Stiker', 'Sticker'],
                'quick_replies' => [
                    ['label' => 'Pilih stiker tahan air', 'query' => 'stiker kemasan minuman tahan air'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'kartu_nama_eksklusif',
                'category' => 'product_recommendation',
                'title' => 'Cetak Kartu Nama (Art Carton, Fancy Paper & Photo)',
                'keywords_synonyms' => [
                    'kartu nama', 'name card', 'kartu bisnis', 'cetak kartu nama', 'kartu nama fancy',
                ],
                'answer_text' => 'Untuk **Kartu Nama**, tersedia pilihan bahan **Art Carton** (260–310 gsm, bisa ditambah laminasi Doff/Glossy agar lebih awet), **Fancy Paper** (bertekstur seperti Concord/Linen untuk kesan eksklusif), dan **Photo & KN**. Anda bisa pilih mode **Hitung Layout** untuk menghitung otomatis jumlah pcs per lembar A3+.',
                'product_match_keywords' => ['Kartu Nama'],
                'quick_replies' => [
                    ['label' => 'Bedanya Art Carton vs Fancy?', 'query' => 'bedanya art paper dan art carton'],
                    ['label' => 'Bedanya Doff vs Glossy?', 'query' => 'apa bedanya laminasi doff dan glossy'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'cetak_foto_hd',
                'category' => 'product_recommendation',
                'title' => 'Cetak Foto Studio HD & Pas Foto',
                'keywords_synonyms' => [
                    'cetak foto', 'foto studio', 'pas foto', 'foto hd', 'cetak polaroid', 'photo paper',
                ],
                'answer_text' => 'Untuk **Cetak Foto Studio HD**, tersedia pilihan bahan **Photo & KN** (kertas foto khusus hasil tajam & warna hidup) maupun **Art Carton**. Anda bisa langsung masukkan ukuran foto (misal 3×4, 4×6, atau 4R) di mode **Hitung Layout** untuk melihat estimasi otomatisnya.',
                'product_match_keywords' => ['Cetak Foto Studio HD'],
                'quick_replies' => [
                    ['label' => 'Format file siap cetak', 'query' => 'format file desain apa yang diterima'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'map_folder_dokumen',
                'category' => 'product_recommendation',
                'title' => 'Cetak Map Folder Dokumen Perusahaan',
                'keywords_synonyms' => [
                    'map folder', 'map dokumen', 'stopmap', 'map perusahaan', 'cover jilid',
                ],
                'answer_text' => 'Untuk kebutuhan arsip atau presentasi profesional, tersedia produk **Map Folder** dengan bahan **Art Carton** yang tebal dan kokoh, serta opsi laminasi Doff/Glossy agar lebih tahan lama.',
                'product_match_keywords' => ['Map Folder'],
                'quick_replies' => [
                    ['label' => 'Bedanya Doff vs Glossy?', 'query' => 'apa bedanya laminasi doff dan glossy'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'cetak_poster_a3',
                'category' => 'product_recommendation',
                'title' => 'Cetak Poster Promosi (A3+)',
                'keywords_synonyms' => [
                    'cetak poster', 'poster a3', 'poster promosi', 'poster dinding', 'poster acara',
                ],
                'answer_text' => 'Untuk cetak **Poster A3+**, Anda bisa memilih bahan **Art Carton** (tebal & kaku untuk ditempel/pajang) atau **Art Paper** (lebih tipis & licin), lengkap dengan opsi laminasi Doff/Glossy.',
                'product_match_keywords' => ['Cetak Poster', 'Menu Resto'],
                'quick_replies' => [
                    ['label' => 'Poster ukuran besar (> A3)', 'query' => 'mau cetak spanduk atau banner besar'],
                ],
                'priority' => 18,
            ],
            [
                'topic_key' => 'print_dokumen_bw',
                'category' => 'product_recommendation',
                'title' => 'Print Dokumen, Makalah & Buku Skripsi (BW)',
                'keywords_synonyms' => [
                    'skripsi', 'makalah', 'print hitam putih', 'cetak bw', 'print bw',
                    'buku panduan', 'modul ajar', 'jilid skripsi', 'tugas akhir', 'print dokumen',
                ],
                'answer_text' => 'Untuk cetak dokumen hitam-putih seperti skripsi, makalah, modul, atau buku bacaan, pilih produk **Print Dokumen, Makalah & Buku Skripsi (BW)**. Tersedia kertas **HVS** (putih standar), **Book Paper** (lebih ringan & nyaman dibaca untuk buku), serta **Art Carton** untuk cover-nya.',
                'product_match_keywords' => ['Print Dokumen'],
                'quick_replies' => [
                    ['label' => 'Bedanya HVS vs Book Paper?', 'query' => 'bedanya kertas hvs dan book paper'],
                    ['label' => 'Format file siap cetak', 'query' => 'format file desain apa yang diterima'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'brosur_flyer',
                'category' => 'product_recommendation',
                'title' => 'Cetak Brosur & Flyer Promosi',
                'keywords_synonyms' => [
                    'brosur', 'flyer', 'flayer', 'pamflet', 'selebaran', 'brosur a4', 'brosur a5', 'cetak per rim',
                ],
                'answer_text' => 'Untuk sebaran promosi seperti **Brosur & Flyer**, kalkulator kami otomatis memilihkan rute paling hemat (**Digital Print A3+** untuk qty kecil/cepat atau **Mesin Offset** untuk qty massal/per rim). Bahan yang tersedia: **Art Paper 120/150 gsm** (licin mengkilap) atau **HVS** (ekonomis & mudah ditulis), cetak 1 atau 2 sisi.',
                'product_match_keywords' => ['Brosur'],
                'quick_replies' => [
                    ['label' => 'Bedanya Art Paper 120 vs 150?', 'query' => 'bedanya art paper dan art carton'],
                    ['label' => 'Cara cek estimasi harga', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'kalender_dinding_meja',
                'category' => 'product_recommendation',
                'title' => 'Cetak Kalender Dinding & Kalender Meja',
                'keywords_synonyms' => [
                    'kalender', 'kalender dinding', 'kalender meja', 'kalender duduk',
                    'jepit kaleng', 'spiral kalender', 'kalender custom', 'cetak kalender',
                ],
                'answer_text' => 'Kami melayani cetak **Kalender Dinding** (finishing jepit kaleng, spiral hanger, atau mata itik) dan **Kalender Meja** (dudukan karton boot kokoh, pilihan Art Paper Full Color atau Hardcover Linen Hitam Polos) dengan opsi 1 hingga 13 lembar + preview mockup halaman langsung di halaman produk.',
                'product_match_keywords' => ['Kalender'],
                'quick_replies' => [
                    ['label' => 'Bahan kertas kalender', 'query' => 'bedanya art paper dan art carton'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'panduan_kertas_art_paper_vs_carton',
                'category' => 'material_guide',
                'title' => 'Fungsi & Perbedaan Art Paper, Art Carton, Matt Paper & Fancy Paper',
                'keywords_synonyms' => [
                    'art paper', 'art carton', 'matt paper', 'fancy paper', 'kertas tebal', 'kertas tipis',
                    'bedanya art paper dan art carton', 'kertas licin', 'kertas bertekstur', 'gramatur kertas',
                ],
                'answer_text' => "Panduan memilih jenis kertas di **Cipta Grafika**:\n• **Art Paper (120–150 gsm)**: Kertas tipis-sedang & licin mengkilap 2 sisi. Cocok untuk **brosur, flyer, isi kalender dinding**.\n• **Art Carton (210–360 gsm)**: Karton tebal & kaku. Cocok untuk **kartu nama, menu resto, map folder, poster, kalender meja, cover buku**.\n• **Matt Paper (100–150 gsm)**: Halus namun tidak silau (*matte*), terkesan elegan untuk **company profile & katalog**.\n• **Fancy Paper (Concord, Linen, dll.)**: Kertas bertekstur khusus, cocok untuk **kartu nama eksklusif & sertifikat**.",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Bedanya Doff vs Glossy?', 'query' => 'apa bedanya laminasi doff dan glossy'],
                    ['label' => 'Bedanya HVS vs Book Paper?', 'query' => 'bedanya kertas hvs dan book paper'],
                ],
                'priority' => 22,
            ],
            [
                'topic_key' => 'panduan_kertas_hvs_vs_bookpaper',
                'category' => 'material_guide',
                'title' => 'Perbedaan Kertas HVS vs Book Paper',
                'keywords_synonyms' => [
                    'bedanya hvs dan book paper', 'book paper', 'kertas hvs', 'kertas novel', 'kertas buku',
                    'kertas mudah ditulis',
                ],
                'answer_text' => "• **Kertas HVS (70–80 gsm)**: Berwarna putih bersih, permukaan doff tidak licin, dan mudah ditulis pulpen/spidol. Cocok untuk **skripsi, makalah, formulir, dan brosur ekonomis**.\n• **Book Paper (70–90 gsm)**: Berwarna sedikit krem/hangat dan bobotnya lebih ringan, sehingga nyaman di mata untuk membaca lama. Paling cocok untuk **buku bacaan, novel, dan modul**.",
                'product_match_keywords' => ['Print Dokumen'],
                'quick_replies' => [
                    ['label' => 'Print dokumen BW', 'query' => 'cetak skripsi hitam putih'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'panduan_laminasi',
                'category' => 'material_guide',
                'title' => 'Fungsi & Perbedaan Laminasi Doff vs Glossy',
                'keywords_synonyms' => [
                    'laminasi', 'doff', 'glossy', 'laminating', 'bedanya doff dan glossy',
                    'lapisan pelindung', 'anti gores', 'anti pudar',
                ],
                'answer_text' => "Laminasi adalah lapisan pelindung tipis agar hasil cetak lebih awet, tahan cipratan air, dan tidak mudah tergores:\n• **Laminasi Doff (Matte)**: Permukaan halus & tidak memantulkan cahaya, memberi kesan mewah/elegan (favorit untuk **menu resto, kartu nama, map folder**).\n• **Laminasi Glossy**: Permukaan mengkilap & membuat warna terlihat lebih cerah/kontras (favorit untuk **foto, stiker label, brosur**).",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Rekomendasi menu kafe', 'query' => 'mau bikin buku menu kafe yang tahan air'],
                ],
                'priority' => 20,
            ],

            // =========================================================
            // 3. LARGE FORMAT & DISPLAY PROMOSI
            // =========================================================
            [
                'topic_key' => 'banner_berdiri_acara',
                'category' => 'product_recommendation',
                'title' => 'Banner Berdiri / Display Promosi Acara',
                'keywords_synonyms' => [
                    'banner berdiri', 'standing banner', 'x banner', 'x-banner', 'roll up', 'roll up banner',
                    'door frame', 'stand banner', 'banner acara', 'booth pameran', 'display promosi',
                    'banner tiang', 'banner ada tiangnya', 'tiangnya', 'banner kaki', 'banner depan toko',
                ],
                'answer_text' => 'Untuk banner berdiri di acara, pameran, atau depan toko, pilih kategori **Display Promosi**: tersedia **X-Banner** (ringan & ekonomis), **Roll Up Banner** (lebih kokoh & praktis digulung ke dalam casing), dan **Door Frame**. Anda tinggal pilih ukuran dan bahannya di halaman produk.',
                'product_match_keywords' => ['Banner', 'Door Frame', 'Roll Up'],
                'quick_replies' => [
                    ['label' => 'Bahan Indoor vs Outdoor', 'query' => 'apa bedanya bahan indoor dan outdoor'],
                    ['label' => 'Spanduk gantung / lebar', 'query' => 'mau cetak spanduk outdoor'],
                ],
                'priority' => 24,
            ],
            [
                'topic_key' => 'spanduk_outdoor',
                'category' => 'product_recommendation',
                'title' => 'Spanduk, Baliho & Cetak Format Besar',
                'keywords_synonyms' => [
                    'spanduk', 'baliho', 'banner besar', 'banner toko', 'cetak meteran',
                    'large format', 'stiker roll', 'spanduk outdoor', 'backdrop acara',
                ],
                'answer_text' => 'Untuk cetak ukuran besar seperti **Spanduk**, **Baliho**, **Backdrop**, atau **Stiker Meteran**, pilih kategori **Spanduk & Format Besar**. Anda bisa memasukkan ukuran panjang × lebar custom (bahkan menggabungkan beberapa ukuran sekaligus dalam 1 roll bahan).',
                'product_match_keywords' => ['Outdoor', 'Indoor'],
                'quick_replies' => [
                    ['label' => 'Bahan Indoor vs Outdoor', 'query' => 'apa bedanya bahan indoor dan outdoor'],
                    ['label' => 'Cara cek estimasi harga', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'panduan_bahan_indoor_vs_outdoor',
                'category' => 'material_guide',
                'title' => 'Perbedaan Bahan Large Format Indoor vs Outdoor',
                'keywords_synonyms' => [
                    'bedanya indoor dan outdoor', 'bahan indoor', 'bahan outdoor', 'albatros',
                    'flexy', 'luster', 'tahan hujan', 'tahan panas',
                ],
                'answer_text' => "Pemilihan bahan **Large Format** berdasarkan lokasi pasang:\n• **Outdoor (Flexy / Banner Luar Ruang)**: Bahan vinyl berserat kuat yang **tahan panas matahari & hujan**, cocok untuk **spanduk jalan, baliho, dan papan nama toko**.\n• **Indoor (Albatros, Luster, Sticker Indoor)**: Permukaan lebih halus dan hasil cetak lebih tajam untuk jarak pandang dekat, paling cocok untuk **X-Banner, Roll Up Banner, dan poster dalam ruangan**.",
                'product_match_keywords' => ['Outdoor', 'Indoor'],
                'quick_replies' => [
                    ['label' => 'Banner berdiri acara', 'query' => 'banner berdiri buat acara'],
                ],
                'priority' => 20,
            ],

            // =========================================================
            // 4. IDENTITAS KORPORAT & FORMULIR ADMINISTRASI
            // =========================================================
            [
                'topic_key' => 'lanyard_id_card',
                'category' => 'product_recommendation',
                'title' => 'Tali Lanyard & Paket Set ID Card',
                'keywords_synonyms' => [
                    'lanyard', 'tali lanyard', 'tali id card', 'gantungan id card', 'kalung id card', 'tali panitia',
                ],
                'answer_text' => 'Untuk **Tali Lanyard**, tersedia lebar **2.0 cm** (standar populer) dan **2.5 cm** (lebih lebar & lega) berbahan **Tissue Polyester** lembut cetak full color 2 sisi. Bisa pesan **Hanya Tali Saja** (dengan stopper & kait logam) atau **1 Set Lengkap** (tali + holder casing + kartu PVC).',
                'product_match_keywords' => ['Lanyard'],
                'quick_replies' => [
                    ['label' => 'Cetak Kartu PVC saja', 'query' => 'cetak id card pvc'],
                    ['label' => 'Minimal order lanyard', 'query' => 'berapa minimal order'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'kartu_pvc_id_card',
                'category' => 'product_recommendation',
                'title' => 'Cetak Kartu PVC (ID Card, KTA, Member)',
                'keywords_synonyms' => [
                    'kartu pvc', 'id card', 'kartu anggota', 'kartu member', 'kartu pelajar',
                    'kartu karyawan', 'cetak kta', 'pvc atm',
                ],
                'answer_text' => 'Produk **Cetak Kartu PVC (ID Card & KTA)** menggunakan material **PVC Solid tebal 0.76 mm** standar kartu ATM (85.6 × 54 mm, sudut round corner), tahan air dan tidak mudah patah. Tersedia opsi cetak 1 atau 2 sisi serta lubang/tanpa lubang.',
                'product_match_keywords' => ['PVC'],
                'quick_replies' => [
                    ['label' => 'Sekalian Tali Lanyard', 'query' => 'tali lanyard id card'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'name_tag_dada',
                'category' => 'product_recommendation',
                'title' => 'Papan Nama Dada / Name Tag (Peniti vs Magnet)',
                'keywords_synonyms' => [
                    'name tag', 'nametag', 'papan nama', 'pin nama', 'name tag magnet', 'name tag resin',
                ],
                'answer_text' => 'Produk **Papan Nama (Name Tag Dada)** tersedia dalam 3 varian bahan: **Biasa** (akrilik standar), **Resin** (lapisan cembung lycal mengkilap & tahan gores), dan **Resin Emas** (plat emas mewah). Tersedia pengait belakang **Peniti Kuat** atau **Magnet Neodymium** (praktis tanpa melubangi kain baju).',
                'product_match_keywords' => ['Papan Nama'],
                'quick_replies' => [
                    ['label' => 'Minimal order name tag', 'query' => 'berapa minimal order'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'buku_nota',
                'category' => 'product_recommendation',
                'title' => 'Buku Nota (NCR Carbonless & HVS)',
                'keywords_synonyms' => [
                    'buku nota', 'cetak nota', 'cetak bon', 'buku bon', 'kwitansi', 'faktur',
                    'surat jalan', 'nota ncr', 'rangkap 2', 'rangkap 3', 'nomorator', 'numerator',
                ],
                'answer_text' => "Untuk administrasi usaha, tersedia **Buku Nota** dengan pilihan:\n• **Kertas NCR Carbonless**: Tembus otomatis tanpa karbon (2, 3, atau 4 ply, isi 50 set/buku).\n• **Kertas HVS Putih 1 Ply**: Tanpa tembusan (isi 100 lembar/buku).\nTersedia ukuran 1/4 hingga 1 Folio, serta opsi **Nomorator Otomatis** dan **Jasa Setting Desain**.",
                'product_match_keywords' => ['Nota'],
                'quick_replies' => [
                    ['label' => 'Minimal order buku nota', 'query' => 'berapa minimal order'],
                ],
                'priority' => 20,
            ],

            // =========================================================
            // 5. SOUVENIR & MERCHANDISE
            // =========================================================
            [
                'topic_key' => 'plakat_akrilik_kayu',
                'category' => 'product_recommendation',
                'title' => 'Plakat Akrilik UV & Plakat Kayu',
                'keywords_synonyms' => [
                    'plakat', 'vandel', 'plakat wisuda', 'plakat penghargaan', 'plakat akrilik',
                    'plakat kayu', 'kenang-kenangan', 'box beludru',
                ],
                'answer_text' => 'Tersedia **Plakat Akrilik UV** (pilihan ketebalan 2 mm, 3 mm, 5 mm, hingga 1 cm dengan dudukan akrilik bening atau hitam elegan) dan **Plakat Kayu Solid + Box**. Anda juga bisa memilih paket dengan **Box Beludru Eksklusif** serta tambahan jasa desain grafis jika belum ada file.',
                'product_match_keywords' => ['Plakat'],
                'quick_replies' => [
                    ['label' => 'Minimal order plakat', 'query' => 'berapa minimal order'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'mug_sublimasi',
                'category' => 'product_recommendation',
                'title' => 'Mug Keramik Sublimasi Custom',
                'keywords_synonyms' => [
                    'mug', 'gelas custom', 'cetak mug', 'souvenir mug', 'mug keramik', 'mug foto',
                ],
                'answer_text' => 'Produk **Mug Sublimasi Keramik** menggunakan mug putih standar **SNI Food-Grade (11 oz)** yang aman untuk minuman panas dan microwave. Tersedia pilihan cetak 1 sisi, 2 sisi, atau full wrap melingkar dengan harga grosir bertahap.',
                'product_match_keywords' => ['Mug'],
                'quick_replies' => [
                    ['label' => 'Souvenir lainnya', 'query' => 'souvenir apa saja yang ada'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'akrilik_uv_standee',
                'category' => 'product_recommendation',
                'title' => 'Akrilik UV (Standee Mini Meja)',
                'keywords_synonyms' => [
                    'akrilik uv', 'standee akrilik', 'standee mini', 'pajangan akrilik', 'cetak akrilik',
                ],
                'answer_text' => 'Produk **Akrilik UV** (Standee Mini Akrilik UV) menggunakan akrilik bening solid tebal 3 mm yang dicetak 2 muka dengan potongan laser presisi + tatakan/dudukan meja akrilik. Bisa dipesan satuan mulai **1 pcs**!',
                'product_match_keywords' => ['Akrilik UV'],
                'quick_replies' => [
                    ['label' => 'Cari gantungan kunci', 'query' => 'gantungan kunci custom'],
                ],
                'priority' => 20,
            ],
            [
                'topic_key' => 'gantungan_kunci_custom',
                'category' => 'product_recommendation',
                'title' => 'Gantungan Kunci Custom (Acrylic & Plastik)',
                'keywords_synonyms' => [
                    'gantungan kunci', 'ganci', 'gantungan kunci akrilik', 'gantungan kunci plastik',
                    'souvenir gantungan kunci',
                ],
                'answer_text' => 'Produk **Gantungan Kunci Custom** tersedia dalam 3 varian: **Acrylic 1 Muka**, **Acrylic 2 Muka** (akrilik bening 2 mm), dan **Bahan Plastik** dengan harga tier bertahap (minimal order **12 pcs**).',
                'product_match_keywords' => ['Gantungan Kunci'],
                'quick_replies' => [
                    ['label' => 'Lihat Akrilik UV Standee', 'query' => 'akrilik uv standee'],
                ],
                'priority' => 20,
            ],

            // =========================================================
            // 6. OPERASIONAL, ALUR ORDER, ESTIMASI & PEMBAYARAN
            // =========================================================
            [
                'topic_key' => 'minimal_order_estimasi',
                'category' => 'order_flow',
                'title' => 'Minimal Order & Cek Estimasi Harga Pasti',
                'keywords_synonyms' => [
                    'minimal order', 'min order', 'minimum order', 'pesan satuan', 'bisa pesan 1 pcs',
                    'cek daftar harga', 'pricelist', 'price list', 'berapa minimal',
                ],
                'answer_text' => "Minimal order di Cipta Grafika:\n• **Bisa satuan (1 pcs/lbr)**: Cetak A3+ (Kartu Nama/Foto/Poster/Menu/Stiker/BW), Large Format, Plakat, Mug, Name Tag, Kartu PVC, dan Akrilik UV (Standee).\n• **Minimal order khusus**: Gantungan Kunci Custom (12 pcs), Buku Nota (paket 10–40 buku tergantung ukuran).\nUntuk harga pasti sesuai bahan & ukuran pilihan Anda, langsung buka halaman produk agar estimator menghitung otomatis secara real-time.",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Cara pesan & keranjang', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                    ['label' => 'Metode pembayaran', 'query' => 'pembayaran pakai apa'],
                ],
                'priority' => 18,
            ],
            [
                'topic_key' => 'estimasi_waktu_produksi',
                'category' => 'order_flow',
                'title' => 'Estimasi Lama Pengerjaan / Produksi',
                'keywords_synonyms' => [
                    'berapa lama', 'lama pengerjaan', 'estimasi pengerjaan', 'selesai kapan',
                    'proses berapa hari', 'bisa ditunggu', 'cetak kilat', 'deadline',
                ],
                'answer_text' => "Estimasi waktu pengerjaan umumnya bergantung pada jenis produk & jumlah pesanan (dengan file siap cetak):\n• **Cetak Digital A3+ / Large Format**: Relatif cepat, umumnya **1–2 hari kerja**.\n• **Offset (Brosur massal / Kalender) & Merchandise (Plakat, Lanyard, Mug, Akrilik UV, Nota)**: Umumnya **2–5 hari kerja**.\nJika Anda memiliki deadline acara tertentu, silakan konfirmasikan dulu dengan admin kami via WhatsApp agar jadwal produksi bisa dicek.",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Format file siap cetak', 'query' => 'format file desain apa yang diterima'],
                    ['label' => 'Cara pesan & penawaran', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 18,
            ],
            [
                'topic_key' => 'lokasi_cabang_layanan',
                'category' => 'general',
                'title' => 'Lokasi Cabang Layanan & Pengambilan/Pengiriman',
                'keywords_synonyms' => [
                    'lokasi cabang', 'alamat toko', 'alamatnya dimana', 'dimana alamatnya',
                    'lokasi purwakarta', 'alamat purwakarta', 'cabang purwakarta', 'toko purwakarta',
                    'cabang mana', 'buka di kota mana', 'ambil di tempat', 'ambil sendiri',
                    'kirim luar kota', 'pengiriman luar kota', 'ongkir', 'bisa dikirim',
                    'jam buka', 'buka jam', 'jam operasional', 'jam kerja', 'hari minggu buka',
                ],
                'answer_text' => 'Web Katalog & Asisten Cetak ini aktif **24 jam** untuk cek estimasi harga. Seluruh pemesanan katalog diproses melalui cabang **Purwakarta**; untuk info jam buka operasional cabang, pengambilan di tempat, atau pengiriman ke luar kota, Anda bisa langsung berkoordinasi dengan admin kami via tombol WhatsApp.',
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Cara pesan & penawaran', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 16,
            ],
            [
                'topic_key' => 'cara_pesan_penawaran',
                'category' => 'order_flow',
                'title' => 'Alur Pemesanan, Keranjang Multi-Produk & Penawaran Resmi',
                'keywords_synonyms' => [
                    'cara pesan', 'cara order', 'cara beli', 'keranjang belanja', 'penawaran resmi',
                    'ajukan penawaran', 'gabung pesanan', 'multi produk', 'cek estimasi',
                ],
                'answer_text' => "Alur pemesanan di Web Katalog:\n1. Pilih produk, lalu atur bahan, ukuran, jumlah & finishing untuk melihat **estimasi harga real-time**.\n2. Klik **Lanjutkan Pesanan** untuk langsung kirim rincian ke WhatsApp Admin, klik **Tambahkan ke Keranjang** jika ingin menggabungkan berbagai produk sekaligus, atau klik **Ajukan Penawaran Resmi** untuk mengirim data ke sistem penawaran resmi kami.",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Metode pembayaran', 'query' => 'pembayaran pakai apa'],
                    ['label' => 'Format file desain', 'query' => 'format file desain apa yang diterima'],
                ],
                'priority' => 18,
            ],
            [
                'topic_key' => 'metode_pembayaran',
                'category' => 'order_flow',
                'title' => 'Metode Pembayaran Resmi (Transfer Bank & QRIS)',
                'keywords_synonyms' => [
                    'pembayaran', 'cara bayar', 'bayar pakai apa', 'transfer bank', 'rekening bca',
                    'rekening mandiri', 'pakai qris', 'scan qris',
                ],
                'answer_text' => 'Pembayaran resmi Cipta Grafika mendukung **Transfer Bank (BCA & Mandiri)** serta **QRIS Resmi Cipta Digital Print** (bisa di-scan via semua E-Wallet & Mobile Banking). Nomor rekening dan QRIS HD tampil langsung pada formulir **Ajukan Penawaran Resmi**.',
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Cara ajukan penawaran', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 16,
            ],
            [
                'topic_key' => 'format_file_desain',
                'category' => 'general',
                'title' => 'Format File Siap Cetak & Jasa Setting Desain',
                'keywords_synonyms' => [
                    'format file', 'file desain', 'jasa desain', 'setting desain', 'bantuan desain',
                    'file pdf', 'file cdr', 'file ai', 'adobe illustrator', 'coreldraw', 'canva',
                    'resolusi file', 'belum punya desain', 'kirim file',
                ],
                'answer_text' => 'Siapkan file siap cetak resolusi tinggi (**minimal 300 dpi**, mode warna **CMYK**) dalam format **PDF, CDR, AI, atau PNG/JPG** tanpa kompresi pecah. Jika Anda belum memiliki desain, pada produk seperti **Plakat** dan **Buku Nota** sudah tersedia opsi jasa setting desain, atau Anda bisa konsultasikan langsung dengan admin kami via WhatsApp.',
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Cara pesan & penawaran', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 16,
            ],

            // =========================================================
            // 7. BIAS KEBUTUHAN ACARA / BISNIS, UKURAN, PROMO & FILE HP
            // =========================================================
            [
                'topic_key' => 'kebutuhan_umkm_kuliner',
                'category' => 'product_recommendation',
                'title' => 'Paket Rekomendasi Buka Usaha Kuliner / UMKM',
                'keywords_synonyms' => [
                    'buka kafe', 'buka cafe', 'jualan makanan', 'jualan minuman', 'usaha kuliner',
                    'umkm', 'branding produk', 'usaha baru', 'kedai kopi',
                ],
                'answer_text' => "Untuk memulai usaha kuliner / kafe / UMKM, berikut kombinasi produk cetak yang paling sering dibutuhkan:\n1. **Stiker Label Kemasan** (bahan Vinyl tahan air untuk botol/minuman dingin, atau Chromo untuk dus makanan kering).\n2. **Menu Resto** (Art Carton + Laminasi Doff/Glossy agar tahan cipratan).\n3. **X-Banner / Spanduk** untuk promosi depan toko.\n4. **Buku Nota NCR** untuk bukti transaksi pelanggan.\nAnda bisa menggabungkan semuanya sekaligus di fitur **Keranjang**!",
                'product_match_keywords' => ['Menu Resto', 'Stiker', 'Nota'],
                'quick_replies' => [
                    ['label' => 'Pilih stiker tahan air', 'query' => 'stiker kemasan minuman tahan air'],
                    ['label' => 'Cara gabung di keranjang', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 21,
            ],
            [
                'topic_key' => 'kebutuhan_seminar_event',
                'category' => 'product_recommendation',
                'title' => 'Perlengkapan Acara Seminar, Workshop & Kepanitiaan',
                'keywords_synonyms' => [
                    'perlengkapan seminar', 'acara seminar', 'workshop', 'kebutuhan panitia',
                    'kepanitiaan', 'seminar kit', 'perlengkapan event',
                ],
                'answer_text' => "Untuk kebutuhan acara **Seminar / Workshop / Kepanitiaan**, produk yang paling sering dipesan adalah:\n• **Tali Lanyard + Kartu PVC** (tanda pengenal panitia & peserta).\n• **Roll Up Banner / X-Banner & Backdrop** untuk panggung & area registrasi.\n• **Map Folder / Brosur / Buku Panduan** materi peserta.\n• **Plakat Akrilik / Mug Custom** untuk kenang-kenangan pembicara.",
                'product_match_keywords' => ['Lanyard', 'Plakat', 'Map Folder'],
                'quick_replies' => [
                    ['label' => 'Cek Tali Lanyard', 'query' => 'tali lanyard id card'],
                    ['label' => 'Cek Banner Berdiri', 'query' => 'banner berdiri buat acara'],
                ],
                'priority' => 21,
            ],
            [
                'topic_key' => 'kebutuhan_wisuda_kado',
                'category' => 'product_recommendation',
                'title' => 'Kado Wisuda, Kenang-Kenangan & Cinderamata',
                'keywords_synonyms' => [
                    'kado wisuda', 'hadiah wisuda', 'kenang kenangan', 'kenang-kenangan dosen',
                    'cinderamata', 'purnabakti', 'souvenir perpisahan', 'hadiah kantor',
                ],
                'answer_text' => "Untuk **kado wisuda, kenang-kenangan dosen/pembicara, atau cinderamata purnabakti**, pilihan paling populer di katalog kami adalah:\n• **Plakat Akrilik UV** atau **Plakat Kayu Solid** (tersedia dengan **Box Beludru Eksklusif**).\n• **Akrilik UV (Standee Mini Meja)** untuk pajangan foto/ucapan custom satuan.\n• **Mug Keramik Sublimasi** cetak foto/desain custom.",
                'product_match_keywords' => ['Plakat', 'Akrilik UV', 'Mug'],
                'quick_replies' => [
                    ['label' => 'Lihat Plakat Akrilik & Kayu', 'query' => 'plakat akrilik dan kayu'],
                    ['label' => 'Lihat Akrilik UV Standee', 'query' => 'akrilik uv standee'],
                ],
                'priority' => 21,
            ],
            [
                'topic_key' => 'promo_diskon_grosir',
                'category' => 'order_flow',
                'title' => 'Harga Grosir, Tier Kuantitas & Kode Promo',
                'keywords_synonyms' => [
                    'harga grosir', 'pesan banyak', 'beli banyak', 'ada diskon', 'kode promo',
                    'potongan harga', 'lebih murah', 'harga partai', 'diskon',
                ],
                'answer_text' => "Ya, semakin banyak kuantitas cetak, harga satuannya semakin hemat:\n• **Harga Tier Grosir Otomatis**: Pada **Brosur, Kalender, Lanyard, Mug, Kartu PVC, dan Gantungan Kunci**, harga per pcs otomatis turun saat mencapai tier kuantitas tertentu.\n• **Kode Promo**: Jika Anda memiliki kode promo aktif, masukkan langsung di kolom **Kode Promo** pada halaman detail produk sebelum checkout/penawaran.",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Minimal order produk', 'query' => 'berapa minimal order'],
                    ['label' => 'Cara pesan & penawaran', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 19,
            ],
            [
                'topic_key' => 'ukuran_standar_cetak',
                'category' => 'material_guide',
                'title' => 'Panduan Ukuran Standar Kertas & Kartu (A3+, A4, A5, ID Card)',
                'keywords_synonyms' => [
                    'ukuran a3', 'ukuran a4', 'ukuran a5', 'ukuran kartu nama', 'ukuran id card',
                    'bedanya a4 dan a5', 'ukuran standar', 'berapa cm',
                ],
                'answer_text' => "Berikut ukuran standar percetakan di Cipta Grafika:\n• **A3+**: `32.5 × 48.5 cm` (area cetak efektif ~`31 × 47 cm`).\n• **A4**: `21 × 29.7 cm`.\n• **A5**: `14.8 × 21 cm` (setengah ukuran A4).\n• **Kartu Nama Standar**: `9 × 5.5 cm`.\n• **Kartu PVC / ID Card**: `85.6 × 54 mm` (standar kartu ATM).",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Cetak Kartu Nama', 'query' => 'cetak kartu nama'],
                    ['label' => 'Cetak Brosur A4/A5', 'query' => 'cetak brosur promosi'],
                ],
                'priority' => 19,
            ],
            [
                'topic_key' => 'cetak_1_vs_2_sisi',
                'category' => 'material_guide',
                'title' => 'Pilihan Cetak 1 Sisi vs 2 Sisi (Bolak-Balik)',
                'keywords_synonyms' => [
                    'bolak balik', 'bolak-balik', '2 sisi', '1 sisi', 'depan belakang',
                    'dua muka', 'satu muka',
                ],
                'answer_text' => 'Sebagian besar produk kami mendukung cetak **1 Sisi** (tampak depan saja) maupun **2 Sisi / Bolak-Balik** (depan & belakang), seperti pada **Cetak A3+**, **Brosur**, **Kartu PVC**, **Mug**, **Gantungan Kunci Acrylic**, dan **Lanyard**. Anda tinggal memilih opsi sisi cetak di halaman detail produk untuk melihat selisih estimasi harganya secara langsung.',
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Cara cek estimasi harga', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 18,
            ],
            [
                'topic_key' => 'file_canva_kirim_wa',
                'category' => 'general',
                'title' => 'Cetak File dari Canva / HP & Tips Kirim WA Anti Pecah',
                'keywords_synonyms' => [
                    'file canva', 'dari canva', 'pakai canva', 'kirim lewat wa', 'biar gak pecah',
                    'biar ga pecah', 'tidak pecah', 'dari hp', 'kirim dari hp', 'gambar pecah', 'kirim document',
                ],
                'answer_text' => "Desain dari **Canva** atau HP bisa dicetak dengan hasil tajam asalkan memperhatikan 2 tips ini:\n1. Di Canva, pilih **Bagikan → Unduh → PDF Cetak (PDF Print)** (atau PNG kualitas tinggi).\n2. Saat mengirim file ke WhatsApp Admin, kirim sebagai **Document / Dokumen** (bukan sebagai Foto/Galeri) agar gambar tidak terkompresi pecah oleh WhatsApp.",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Format file siap cetak', 'query' => 'format file desain apa yang diterima'],
                    ['label' => 'Cara pesan & penawaran', 'query' => 'bagaimana cara cek estimasi dan pesan'],
                ],
                'priority' => 21,
            ],
            [
                'topic_key' => 'tindak_lanjut_penawaran_resmi',
                'category' => 'order_flow',
                'title' => 'Langkah Setelah Mengajukan Penawaran Resmi & Kode Penawaran',
                'keywords_synonyms' => [
                    'kode penawaran', 'setelah ajukan penawaran', 'sudah ajukan penawaran',
                    'konfirmasi penawaran', 'langkah selanjutnya', 'status penawaran',
                ],
                'answer_text' => "Setelah Anda menekan **Ajukan Penawaran Resmi** dan data berhasil terkirim:\n1. Klik tombol **Salin Kode** untuk menyalin **Kode Penawaran** Anda.\n2. Klik tombol **Kirim Konfirmasi ke WhatsApp Admin** agar tim kami langsung memverifikasi penawaran dan file desain Anda.\n3. Setelah dikonfirmasi admin, pembayaran dapat dilakukan via **Transfer Bank (BCA/Mandiri)** atau **QRIS Resmi**.",
                'product_match_keywords' => [],
                'quick_replies' => [
                    ['label' => 'Metode pembayaran', 'query' => 'pembayaran pakai apa'],
                ],
                'priority' => 19,
            ],
        ];

        DB::transaction(function () use ($intents, $now) {
            foreach ($intents as $item) {
                DB::table('m_catalog_chat_intents')->updateOrInsert(
                    ['topic_key' => $item['topic_key']],
                    [
                        'category'               => $item['category'],
                        'title'                  => $item['title'],
                        'keywords_synonyms'      => json_encode($item['keywords_synonyms'], JSON_UNESCAPED_UNICODE),
                        'answer_text'            => $item['answer_text'],
                        'product_match_keywords' => json_encode($item['product_match_keywords'], JSON_UNESCAPED_UNICODE),
                        'quick_replies'          => json_encode($item['quick_replies'], JSON_UNESCAPED_UNICODE),
                        'priority'               => $item['priority'],
                        'is_active'              => true,
                        'created_by'             => 'System',
                        'updated_by'             => 'System',
                        'updated_at'             => $now,
                        'created_at'             => $now,
                    ]
                );
            }
        });

        Cache::forget('catalog_chat_active_intents_v2');
    }
}
