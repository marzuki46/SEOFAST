@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $slug = trim($page->slug, '/');
    $categorySlug = str_replace('jasa/website/contoh-desain/', '', $slug);
    $data = config('website-showcase.'.$categorySlug);
    abort_unless(is_array($data), 404);
    $siteName = SystemSetting::get('site_name', config('app.name', 'Juki'));
    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/'.$slug);
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Tri Marzuki, saya ingin konsultasi '.$data['title'].'.');
    $imageUrl = asset('assets/website-designs/'.$categorySlug.'.svg');
    $seoFocus = match ($categorySlug) {
        'company-profile' => 'profil perusahaan, kapabilitas, layanan B2B, studi kasus, vendor, dan kredibilitas bisnis',
        'landing-page' => 'landing page campaign, halaman konversi, lead generation, promosi, dan iklan digital',
        'toko-online' => 'website toko online, katalog produk, e-commerce, checkout, pembayaran, dan penjualan online',
        'umkm-kuliner' => 'website UMKM, website restoran, cafe, bakery, menu online, delivery, dan bisnis kuliner lokal',
        'portfolio-kreatif' => 'website portfolio, creative agency, fotografer, desain, arsitek, case study, dan personal brand',
        'hotel-travel' => 'website hotel, villa, resort, travel, booking, destinasi wisata, kamar, dan hospitality',
        'properti-kontraktor' => 'website properti, developer, kontraktor, arsitek, interior, proyek, dan jasa bangunan',
        'klinik-kesehatan' => 'website klinik, dokter, rumah sakit, layanan kesehatan, appointment, dan informasi pasien',
        'sekolah-pendidikan' => 'website sekolah, kampus, pesantren, penerimaan siswa, program pendidikan, dan akademik',
        'desa-organisasi' => 'website desa, portal publik, yayasan, organisasi, komunitas, layanan warga, dan potensi daerah',
        'otomotif-rental' => 'website bengkel, rental mobil, dealer, detailing, armada, booking, dan layanan otomotif',
        'wedding-event' => 'website wedding, undangan digital, event organizer, RSVP, seminar, konser, dan acara',
        'media-berita' => 'website media online, portal berita, artikel, kategori editorial, author, dan publikasi',
        'profesional-konsultan' => 'website konsultan, firma hukum, pajak, notaris, akuntan, coach, dan jasa profesional',
        'logistik-distributor' => 'website logistik, ekspedisi, distributor, supplier, armada, rute, dan quotation B2B',
        default => $data['title'],
    };
    $seoExamples = match ($categorySlug) {
        'company-profile' => 'halaman profil perusahaan, layanan, industri, portofolio proyek, sertifikasi, tim, dan kontak kerja sama',
        'landing-page' => 'headline penawaran, benefit, social proof, FAQ keberatan, formulir lead, dan tombol WhatsApp',
        'toko-online' => 'kategori produk, detail produk, varian, stok, keranjang, checkout, metode pembayaran, dan kebijakan order',
        'umkm-kuliner' => 'menu, foto hidangan, lokasi, jam buka, cerita brand, reservasi, catering, dan order delivery',
        'portfolio-kreatif' => 'galeri karya, studi kasus, proses kreatif, profil tim, layanan, testimoni, dan brief proyek',
        'hotel-travel' => 'tipe kamar, fasilitas, galeri, lokasi, paket menginap, itinerary, kebijakan, dan jalur booking',
        'properti-kontraktor' => 'daftar proyek, spesifikasi, material, lokasi, proses kerja, tipe properti, dan permintaan penawaran',
        'klinik-kesehatan' => 'layanan klinik, profil dokter, jadwal, fasilitas, lokasi, edukasi, appointment, dan informasi kontak',
        'sekolah-pendidikan' => 'program belajar, fasilitas, prestasi, kegiatan, biaya, penerimaan siswa, agenda, dan FAQ orang tua',
        'desa-organisasi' => 'profil wilayah, perangkat, layanan publik, berita, agenda, potensi, dokumen, galeri, dan pengaduan',
        'otomotif-rental' => 'katalog armada, layanan bengkel, harga awal, fasilitas, area antar, booking, testimoni, dan lokasi',
        'wedding-event' => 'tema acara, agenda, lokasi, RSVP, tiket, vendor, galeri, dokumentasi, dan konsultasi penyelenggara',
        'media-berita' => 'berita utama, kategori, artikel, author, tag, newsletter, related content, dan arsip publikasi',
        'profesional-konsultan' => 'layanan konsultasi, profil ahli, bidang masalah, insight, studi kasus, FAQ, dan intake klien',
        'logistik-distributor' => 'jenis pengiriman, rute, cakupan wilayah, armada, gudang, katalog, SLA, dan permintaan quotation',
        default => 'layanan utama, portofolio, profil, FAQ, dan kontak',
    };
    $longContent = [
        'Banyak pemilik bisnis membuat website hanya karena merasa harus memilikinya. Akibatnya, halaman yang terbit sering berisi informasi umum, foto seadanya, dan tombol kontak yang tidak menjawab kebutuhan pengunjung. Untuk '.$data['title'].', website harus memiliki pekerjaan yang lebih jelas. Ia perlu membantu calon pelanggan memahami nilai bisnis, menemukan informasi yang relevan, merasa aman untuk percaya, lalu mengambil langkah yang dapat ditindaklanjuti. Karena itu, kami memulai dari tujuan bisnis dan perilaku calon pelanggan sebelum menentukan layout, warna, animasi, atau teknologi.',
        'Calon pelanggan yang mencari '.$seoFocus.' biasanya tidak langsung siap membeli. Mereka membandingkan beberapa penyedia, memeriksa reputasi, mencari bukti pengalaman, dan memastikan bahwa layanan yang ditawarkan sesuai dengan situasi mereka. Website yang baik menjawab pertanyaan tersebut secara bertahap. Bagian pembuka menjelaskan posisi bisnis dengan cepat, bagian berikutnya memperjelas solusi, bukti dan detail mengurangi keraguan, sedangkan CTA memberi jalan yang sederhana untuk bertanya atau memulai. Alur ini membuat website menjadi bagian dari proses penjualan, bukan hanya brosur digital.',
        'Dalam perencanaan konten, kami mengembangkan topik utama menjadi kelompok informasi yang saling berhubungan. Contoh konten yang dapat diprioritaskan adalah '.$seoExamples.'. Setiap halaman memiliki fokus yang spesifik, judul yang deskriptif, heading yang berurutan, internal link yang natural, serta ajakan yang sesuai dengan tahap keputusan pengunjung. Pendekatan ini membantu mesin pencari memahami hubungan antarhalaman dan membantu manusia menemukan jawaban tanpa harus kembali ke halaman awal berkali-kali.',
        'Visual tetap memiliki peran penting. Kami mempertahankan karakter Juki dengan kombinasi navy yang tegas, gold sebagai aksen kepercayaan, cream untuk ruang yang hangat, dan tipografi editorial yang mudah dibaca. Gambar utama tidak dipakai sebagai hiasan kosong; ia membantu menjelaskan konteks kategori dan memberi kesan pertama yang sesuai. Icon digunakan sebagai penanda makna, bukan pengganti teks. Animasi diterapkan secara ringan untuk mengarahkan perhatian dan menghormati pengguna yang mengaktifkan reduced motion.',
        'Dari sisi pengalaman pengguna, rancangan dimulai dari layar ponsel karena banyak calon pelanggan pertama kali menemukan bisnis melalui pencarian mobile atau tautan WhatsApp. Tombol tindakan dibuat cukup besar, informasi penting tidak disembunyikan di dalam interaksi yang sulit, dan struktur halaman tetap terbaca ketika gambar belum selesai dimuat. Di layar yang lebih lebar, layout memanfaatkan ruang untuk menampilkan bukti, perbandingan, dan detail tanpa membuat pembaca kehilangan fokus utama.',
        'Fondasi SEO teknis juga disiapkan sejak awal. Halaman memiliki title dan meta description yang membedakan intent, URL yang mudah dipahami, canonical yang konsisten, struktur heading semantik, alt text pada gambar, serta schema yang sesuai dengan konten terlihat. FAQ hanya digunakan untuk pertanyaan yang benar-benar tampil di halaman. Internal link menghubungkan halaman kategori ini dengan halaman Contoh Desain dan halaman utama Jasa Website agar pengguna maupun crawler memiliki jalur navigasi yang jelas.',
        'Konten yang kuat tidak berhenti ketika website diluncurkan. Setelah halaman utama terbit, bisnis dapat menambahkan studi kasus, artikel panduan, halaman lokasi, pertanyaan pelanggan, portofolio baru, atau pembaruan layanan. Setiap tambahan sebaiknya memiliki tujuan dan dihubungkan ke halaman yang relevan. Dengan begitu, website dapat berkembang menjadi topical authority untuk '.$seoFocus.' tanpa membuat banyak halaman tipis yang hanya mengulang kata kunci.',
        'Proses kerja dimulai dari brief singkat tentang bisnis, target pelanggan, area layanan, keunggulan, dan tindakan yang diharapkan. Berikutnya kami menyusun arsitektur informasi dan prioritas konten, membuat arah visual, mengembangkan halaman responsive, memasang elemen SEO, lalu melakukan pemeriksaan pada perangkat dan browser yang relevan. Anda tetap mendapatkan ruang untuk memberi masukan terhadap bahasa, gambar, alur, dan detail layanan sebelum halaman dipublikasikan.',
        'Keberhasilan website tidak hanya dilihat dari tampilan atau jumlah pengunjung. Indikator yang lebih berguna adalah apakah pengunjung menemukan informasi penting, mengklik halaman layanan, mengirim pesan, mengisi formulir, meminta penawaran, melakukan booking, atau kembali membaca konten lain. Event dan CTA dapat dirancang agar jalur tersebut lebih mudah dianalisis. Dari data itu, copy, penempatan tombol, konten, dan prioritas pengembangan dapat diperbaiki secara bertahap.',
        'Jika bisnis Anda melayani area Solo, Surakarta, atau Soloraya, konteks lokal juga dapat dimasukkan secara natural melalui halaman layanan, profil tim, area kerja, proyek, lokasi, dan informasi kontak. Penyebutan lokasi tidak dipaksakan berulang-ulang. Yang lebih penting adalah memberikan bukti bahwa bisnis memahami kebutuhan pelanggan di area tersebut. Untuk pasar yang lebih luas, struktur yang sama dapat dikembangkan dengan halaman industri, kategori layanan, atau segmen pelanggan yang lebih spesifik.',
        'Salah satu kesalahan umum pada halaman jasa adalah berbicara terlalu banyak tentang teknologi, tetapi terlalu sedikit tentang hasil yang diharapkan pelanggan. Teknologi tetap penting untuk keamanan, kecepatan, integrasi, dan kemudahan pengelolaan, namun manfaatnya harus diterjemahkan ke bahasa yang mudah dipahami. Pengunjung ingin tahu apakah mereka dapat memperoleh informasi lebih cepat, menerima inquiry yang lebih relevan, mengurangi pekerjaan manual, atau terlihat lebih profesional ketika dibandingkan dengan kompetitor.',
        'Kami juga memperhatikan kualitas informasi yang dibutuhkan setelah seseorang tertarik. Kontak tidak hanya berupa nomor telepon yang diletakkan di footer. CTA dapat menyertakan konteks, misalnya kebutuhan website, jenis proyek, area layanan, atau pertanyaan awal. Dengan cara ini, calon pelanggan tahu apa yang harus dikirim dan tim bisnis dapat merespons percakapan dengan lebih efisien. Untuk kebutuhan tertentu, formulir, kalender, katalog, atau integrasi dapat ditambahkan secara bertahap.',
        'Setiap elemen di halaman memiliki hubungan dengan elemen lain. Headline menarik perhatian, subheadline memberi konteks, gambar menjelaskan suasana, manfaat menunjukkan nilai, bukti menguatkan klaim, FAQ menjawab keberatan, dan CTA memberi langkah berikutnya. Ketika hubungan ini konsisten, halaman terasa lebih meyakinkan tanpa harus menggunakan klaim berlebihan atau pengulangan kata kunci. Inilah alasan kami lebih memilih konten yang spesifik, natural, dan benar-benar menjawab kebutuhan bidang '.$seoFocus.'.',
        'Pada akhirnya, website yang baik adalah sistem komunikasi yang dapat dirawat. Ia membantu orang yang baru mengenal bisnis, calon pelanggan yang sedang membandingkan, pelanggan lama yang membutuhkan informasi, dan tim internal yang ingin membagikan tautan resmi. Dengan fondasi desain, konten, SEO, dan analitik yang rapi, investasi website tidak berhenti pada saat peluncuran. Ia dapat menjadi aset yang terus memberikan nilai ketika bisnis memperbarui layanan, menambah bukti kerja, atau memasuki pasar baru.',
        'Sebelum halaman dipublikasikan, kami memeriksa kembali konsistensi nama layanan, informasi kontak, tautan internal, teks alternatif gambar, tampilan tombol, dan keterbacaan di layar kecil. Pemeriksaan ini penting karena detail kecil dapat memengaruhi kepercayaan dan kemampuan pengguna untuk menyelesaikan tindakan. Kami juga menjaga agar klaim yang tampil dapat dipertanggungjawabkan, harga atau cakupan layanan tidak membingungkan, dan informasi yang berubah dapat diperbarui tanpa merusak struktur halaman. Hasil akhirnya adalah LP yang terasa lengkap bagi pengguna, relevan bagi mesin pencari, dan siap menjadi titik awal pengembangan digital berikutnya.',
    ];
    $contentSections = [
        ['label' => 'Arah strategis', 'title' => 'Website dimulai dari kebutuhan pelanggan.', 'paragraphs' => array_slice($longContent, 0, 2)],
        ['label' => 'Struktur pengalaman', 'title' => 'Setiap bagian halaman punya tugas yang jelas.', 'paragraphs' => array_slice($longContent, 2, 3)],
        ['label' => 'SEO yang bertumbuh', 'title' => 'Konten dibuat untuk ditemukan dan dipahami.', 'paragraphs' => array_slice($longContent, 5, 4)],
        ['label' => 'Cara kerja', 'title' => 'Fondasi yang dapat dikembangkan setelah peluncuran.', 'paragraphs' => array_slice($longContent, 9, 5)],
    ];
    $iconPaths = [
        'building' => '<path d="M4 21h16M6 21V5l6-3 6 3v16M9 8h1m4 0h1m-6 4h1m4 0h1m-6 4h1m4 0h1M10 21v-3h4v3"/>',
        'cursor' => '<path d="m5 3 14 9-6 2-3 6L5 3Z"/>',
        'shopping' => '<path d="M3 4h2l2 12h10l2-8H6m3 12h.01m7 0h.01"/>',
        'spark' => '<path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3ZM19 16l.7 2.3L22 19l-2.3.7L19 22l-.7-2.3L16 19l2.3-.7L19 16Z"/>',
        'image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m21 15-5-5L5 20"/>',
        'map' => '<path d="m3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3V6Zm6-3v15m6-12v15"/>',
        'layers' => '<path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 17l9 5 9-5"/>',
        'heart' => '<path d="M20.8 8.7c0 5.1-8.8 10.3-8.8 10.3S3.2 13.8 3.2 8.7A4.7 4.7 0 0 1 12 6.4a4.7 4.7 0 0 1 8.8 2.3Z"/>',
        'book' => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22V5.5Zm0 0V22m4-14h8m-8 4h6"/>',
        'people' => '<circle cx="9" cy="8" r="3"/><path d="M3 21a6 6 0 0 1 12 0M16 5a3 3 0 0 1 0 6m1 3a5 5 0 0 1 4 5"/>',
        'car' => '<path d="m5 16-1 3h16l-1-3-2-6H7l-2 6Zm2-6 1-4h8l1 4M7 16h.01m10 0h.01"/>',
        'calendar' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18m-13 4h.01m4 0h.01m4 0h.01m-8 4h.01m4 0h.01"/>',
        'newspaper' => '<path d="M4 4h16v16H4zM8 8h8M8 12h4m-4 4h8M15 12h1"/>',
        'briefcase' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m-13 5h18m-9 0v3"/>',
        'truck' => '<path d="M3 6h11v11H3zM14 10h4l3 3v4h-7M7 20h.01m11 0h.01"/>',
    ];
    $icon = $iconPaths[$data['icon']] ?? $iconPaths['building'];
    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($data['faq'])->map(fn ($faq) => ['@type' => 'Question', 'name' => $faq['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']]])->all()];
@endphp

@section('title', $data['meta_title'])
@section('meta_description', $data['meta_description'])
@section('canonical_url', $canonicalUrl)
@section('og_image', $imageUrl)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'Service', 'name' => $data['title'],
        'serviceType' => $data['title'], 'description' => $data['meta_description'], 'url' => $canonicalUrl, 'image' => $imageUrl,
        'provider' => ['@type' => 'Person', 'name' => 'Tri Marzuki', 'url' => url('/'), 'telephone' => '+'.$waNumber],
        'areaServed' => 'Solo, Surakarta, dan Soloraya',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Jasa Website', 'item' => $mainUrl],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contoh Desain Website', 'item' => $galleryUrl],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $data['title'], 'item' => $canonicalUrl],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    .jwc { --ink:#15253f; --muted:#526174; --gold:#ce9a45; --soft:#fbf6eb; --line:#eadfca; --accent:{{ $data['accent'] }}; color:var(--ink); background:#f8f7f3; font-family:'Plus Jakarta Sans','Inter',ui-sans-serif,system-ui,sans-serif; }
    .jwc h1,.jwc h2,.jwc h3 { font-family:'Outfit','Plus Jakarta Sans',sans-serif; }
    .jwc-container { width:min(1180px,calc(100% - 32px)); margin-inline:auto; }
    .jwc-breadcrumb { padding:18px 0; color:var(--muted); font-size:.78rem; }
    .jwc-breadcrumb a { color:var(--ink); font-weight:700; text-decoration:none; }
    .jwc-hero { position:relative; overflow:hidden; color:#fff; background:linear-gradient(135deg,#101d32 0%,#15253f 60%,#213756 100%); }
    .jwc-hero:after { content:""; position:absolute; width:520px; height:520px; right:-190px; top:-250px; border:1px solid rgba(206,154,69,.3); border-radius:50%; box-shadow:0 0 0 48px rgba(206,154,69,.06),0 0 0 96px rgba(206,154,69,.035); }
    .jwc-hero-grid { position:relative; z-index:1; display:grid; grid-template-columns:minmax(0,1.1fr) minmax(280px,.9fr); gap:48px; align-items:center; padding:68px 0 74px; }
    .jwc-eyebrow { display:inline-flex; gap:9px; align-items:center; color:#e8c982; font-size:.75rem; font-weight:800; letter-spacing:.13em; text-transform:uppercase; }
    .jwc-eyebrow:before { content:""; width:27px; height:2px; background:var(--gold); }
    .jwc h1 { max-width:780px; margin:16px 0 19px; font-size:clamp(2.1rem,4.2vw,4rem); line-height:1.04; letter-spacing:-.055em; }
    .jwc-lead { max-width:680px; color:#e4e9f0; font-size:1.08rem; line-height:1.75; }
    .jwc-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:28px; }
    .jwc-btn { min-height:48px; display:inline-flex; align-items:center; justify-content:center; gap:9px; padding:0 19px; border-radius:10px; font-weight:800; text-decoration:none; transition:transform .2s ease,box-shadow .2s ease; }
    .jwc-btn:hover { transform:translateY(-2px); box-shadow:0 12px 26px rgba(206,154,69,.25); }
    .jwc-btn-primary { color:var(--ink); background:var(--gold); }
    .jwc-btn-ghost { color:#fff; border:1px solid rgba(232,201,130,.5); }
    .jwc-visual { position:relative; min-height:310px; display:grid; place-items:center; }
    .jwc-hero-image { position:absolute; inset:12px 0 auto; width:100%; height:280px; border:1px solid rgba(232,201,130,.35); border-radius:18px; object-fit:cover; box-shadow:0 24px 60px rgba(0,0,0,.3); opacity:.92; }
    .jwc-orbit { width:min(100%,380px); aspect-ratio:1; display:grid; place-items:center; border:1px solid rgba(232,201,130,.35); border-radius:50%; animation:jwc-float 7s ease-in-out infinite; }
    .jwc-orbit:before,.jwc-orbit:after { content:""; position:absolute; width:240px; height:240px; border:1px solid rgba(232,201,130,.22); border-radius:50%; }
    .jwc-orbit:after { width:150px; height:150px; }
    .jwc-icon { position:relative; z-index:1; width:102px; height:102px; display:grid; place-items:center; border:1px solid rgba(232,201,130,.55); border-radius:25px; color:var(--gold); background:rgba(255,255,255,.09); box-shadow:0 24px 60px rgba(0,0,0,.25); }
    .jwc-icon svg { width:48px; height:48px; fill:none; stroke:currentColor; stroke-width:1.4; stroke-linecap:round; stroke-linejoin:round; }
    .jwc-note { position:absolute; right:0; bottom:8px; max-width:230px; padding:15px 17px; border:1px solid rgba(232,201,130,.45); border-radius:13px; color:var(--ink); background:#fff; box-shadow:0 15px 35px rgba(0,0,0,.2); }
    .jwc-note strong { display:block; font-family:'Outfit',sans-serif; font-size:1.05rem; }
    .jwc-note small { display:block; margin-top:4px; color:var(--muted); line-height:1.45; }
    .jwc-proof { border-bottom:1px solid var(--line); background:#fff; }
    .jwc-proof-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; padding:23px 0; }
    .jwc-proof strong { display:block; font-size:.95rem; }
    .jwc-proof span { display:block; margin-top:4px; color:var(--muted); font-size:.8rem; }
    .jwc-section { padding:76px 0; }
    .jwc-section-alt { background:#fff; }
    .jwc-section-heading { max-width:760px; }
    .jwc-section h2 { margin:10px 0 15px; font-size:clamp(1.8rem,3vw,2.7rem); line-height:1.1; letter-spacing:-.04em; }
    .jwc-muted { color:var(--muted); line-height:1.75; }
    .jwc-content-sections { margin-top:36px; }
    .jwc-content-section { display:grid; grid-template-columns:minmax(210px,.36fr) minmax(0,1fr); gap:54px; padding:46px 0; border-top:1px solid var(--line); }
    .jwc-content-section:first-child { border-top:0; padding-top:0; }
    .jwc-content-section-label { display:block; margin-bottom:12px; color:var(--accent); font-size:.72rem; font-weight:800; letter-spacing:.13em; text-transform:uppercase; }
    .jwc-content-section h3 { max-width:260px; margin:0; font-size:clamp(1.45rem,2.4vw,2.1rem); line-height:1.1; letter-spacing:-.035em; }
    .jwc-content-copy p { margin:0 0 20px; color:var(--muted); font-size:1rem; line-height:1.85; }
    .jwc-content-copy p:last-child { margin-bottom:0; }
    .jwc-benefits { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-top:30px; }
    .jwc-benefit { padding:22px; border:1px solid var(--line); border-radius:15px; background:#fff; box-shadow:0 8px 22px rgba(21,37,63,.05); }
    .jwc-benefit svg { width:22px; height:22px; margin-bottom:16px; color:var(--accent); fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
    .jwc-benefit strong { display:block; line-height:1.4; }
    .jwc-methods { display:grid; grid-template-columns:repeat(3,1fr); gap:28px; margin-top:34px; }
    .jwc-method { padding-top:18px; border-top:2px solid var(--accent); }
    .jwc-method-label { display:block; margin-bottom:13px; color:var(--accent); font-size:.72rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
    .jwc-method h3 { margin:0 0 9px; font-size:1.25rem; line-height:1.25; }
    .jwc-method p { margin:0; color:var(--muted); line-height:1.7; }
    .jwc-cta-strip { display:flex; align-items:center; justify-content:space-between; gap:25px; margin-top:42px; padding:22px 0; border-top:1px solid var(--line); border-bottom:1px solid var(--line); }
    .jwc-cta-strip p { max-width:620px; margin:0; color:var(--muted); line-height:1.65; }
    .jwc-cta-strip strong { display:block; margin-bottom:4px; color:var(--ink); font-family:'Outfit',sans-serif; font-size:1.15rem; }
    .jwc-faq { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:28px; }
    .jwc-faq details { padding:19px 20px; border:1px solid var(--line); border-radius:13px; background:#fff; }
    .jwc-faq summary { cursor:pointer; font-weight:800; line-height:1.45; }
    .jwc-faq p { margin:12px 0 0; color:var(--muted); line-height:1.7; }
    .jwc-bottom { padding:70px 0; color:#fff; text-align:center; background:var(--ink); }
    .jwc-bottom h2 { margin:10px auto 14px; font-size:clamp(1.8rem,3vw,2.7rem); }
    .jwc-bottom p { max-width:650px; margin:0 auto; color:#cbd5e1; line-height:1.7; }
    @keyframes jwc-float { 0%,100% { transform:translateY(0) rotate(0); } 50% { transform:translateY(-8px) rotate(2deg); } }
    @media (max-width:800px) { .jwc-hero-grid { grid-template-columns:1fr; } .jwc-visual { min-height:250px; } .jwc-proof-grid,.jwc-benefits,.jwc-methods { grid-template-columns:repeat(2,1fr); } .jwc-content-section { grid-template-columns:1fr; gap:18px; } }
    @media (max-width:600px) { .jwc-container { width:min(100% - 24px,1180px); } .jwc-hero-grid { padding:48px 0 54px; } .jwc h1 { font-size:clamp(2rem,11vw,3rem); } .jwc-proof-grid,.jwc-benefits,.jwc-faq,.jwc-methods { grid-template-columns:1fr; } .jwc-section { padding:56px 0; } .jwc-note { right:-4px; } .jwc-cta-strip { display:block; } .jwc-cta-strip .jwc-btn { margin-top:15px; } }
    @media (prefers-reduced-motion:reduce) { .jwc-orbit { animation:none; } .jwc-btn { transition:none; } }
</style>
@endsection

@section('content')
<main class="jwc">
    <div class="jwc-container jwc-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ $mainUrl }}">Jasa Website</a><span aria-hidden="true"> / </span><a href="{{ $galleryUrl }}">Contoh Desain</a><span aria-hidden="true"> / </span><span>{{ $data['title'] }}</span>
    </div>

    <header class="jwc-hero">
        <div class="jwc-container jwc-hero-grid">
            <div>
                <span class="jwc-eyebrow">{{ $data['eyebrow'] }}</span>
                <h1>{{ $data['h1'] }}</h1>
                <p class="jwc-lead">{{ $data['lead'] }}</p>
                <div class="jwc-actions">
                    <a class="jwc-btn jwc-btn-primary" href="{{ $whatsappUrl }}">Konsultasi kebutuhan Anda <span aria-hidden="true">→</span></a>
                    <a class="jwc-btn jwc-btn-ghost" href="{{ $galleryUrl }}">Lihat contoh desain</a>
                </div>
            </div>
            <div class="jwc-visual" aria-hidden="true">
                <img class="jwc-hero-image" src="{{ $imageUrl }}" alt="Ilustrasi desain {{ $data['title'] }}" width="1200" height="760" fetchpriority="high">
                <div class="jwc-orbit"><div class="jwc-icon"><svg viewBox="0 0 24 24">{!! $icon !!}</svg></div></div>
                <div class="jwc-note"><strong>Juki approach</strong><small>Strategi, visual, SEO, dan CTA disusun untuk tujuan bisnis yang nyata.</small></div>
            </div>
        </div>
    </header>

    <section class="jwc-proof" aria-label="Keunggulan layanan">
        <div class="jwc-container jwc-proof-grid">
            <div><strong>Mobile-first</strong><span>Nyaman di setiap layar</span></div>
            <div><strong>SEO-ready</strong><span>Struktur mudah dipahami</span></div>
            <div><strong>Conversion-led</strong><span>CTA menuju inquiry</span></div>
            <div><strong>Juki support</strong><span>Dapat dikembangkan bertahap</span></div>
        </div>
    </section>

    <section class="jwc-section jwc-section-alt">
        <div class="jwc-container">
            <div class="jwc-section-heading">
                <span class="jwc-eyebrow" style="color:var(--accent)">Untuk siapa</span>
                <h2>Website yang relevan dengan cara bisnis Anda bekerja.</h2>
                <p class="jwc-muted">{{ $data['audience'] }} Kami menerjemahkan kebutuhan tersebut menjadi struktur halaman, visual, dan alur tindakan yang mudah digunakan pelanggan.</p>
            </div>
            <div class="jwc-benefits">
                @foreach($data['benefits'] as $benefit)
                    <article class="jwc-benefit"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg><strong>{{ $benefit }}</strong></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="jwc-section">
        <div class="jwc-container">
            <div class="jwc-section-heading">
                <span class="jwc-eyebrow" style="color:var(--accent)">Arah desain dan konten</span>
                <h2>Halaman disusun mengikuti cara calon pelanggan mengambil keputusan.</h2>
                <p class="jwc-muted">Dari pesan pertama sampai inquiry, setiap bagian memiliki fungsi yang berbeda. Tidak ada blok penawaran yang menutupi cerita utama—informasi penting diberi ruang untuk dibaca, dibandingkan, dan dipercaya.</p>
            </div>
            <div class="jwc-methods">
                @foreach($data['sections'] as $index => $section)
                    <article class="jwc-method">
                        <span class="jwc-method-label">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} · {{ $data['eyebrow'] }}</span>
                        <h3>{{ $section['title'] }}</h3>
                        <p>{{ $section['text'] }}</p>
                    </article>
                @endforeach
            </div>
            <div class="jwc-cta-strip">
                <p><strong>Ingin melihat arah visual lainnya?</strong>Bandingkan kategori, struktur, dan contoh desain lain sebelum menentukan brief website Anda.</p>
                <a class="jwc-btn jwc-btn-primary" href="{{ $galleryUrl }}">Jelajahi Contoh Desain <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="jwc-section jwc-section-alt" aria-labelledby="seo-content-title">
        <div class="jwc-container">
            <div class="jwc-section-heading"><span class="jwc-eyebrow" style="color:var(--accent)">Panduan lengkap</span><h2 id="seo-content-title">Membangun website {{ strtolower($data['title']) }} yang siap dipakai untuk tumbuh.</h2></div>
            <div class="jwc-content-sections">
                @foreach($contentSections as $section)
                    <article class="jwc-content-section">
                        <div><span class="jwc-content-section-label">{{ $section['label'] }}</span><h3>{{ $section['title'] }}</h3></div>
                        <div class="jwc-content-copy">
                            @foreach($section['paragraphs'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="jwc-section jwc-section-alt">
        <div class="jwc-container">
            <div class="jwc-section-heading"><span class="jwc-eyebrow" style="color:var(--accent)">Pertanyaan umum</span><h2>Yang biasanya ingin diketahui sebelum mulai.</h2></div>
            <div class="jwc-faq">
                @foreach($data['faq'] as $faq)
                    <details><summary>{{ $faq['q'] }}</summary><p>{{ $faq['a'] }}</p></details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="jwc-bottom">
        <div class="jwc-container">
            <span class="jwc-eyebrow">Siap membangun website?</span>
            <h2>Mulai dari kebutuhan bisnis Anda.</h2>
            <p>Jelajahi inspirasi desain atau kembali ke halaman jasa website untuk melihat pilihan layanan dan pendekatan Juki.</p>
            <div class="jwc-actions" style="justify-content:center"><a class="jwc-btn jwc-btn-primary" href="{{ $mainUrl }}">Jasa pembuatan website</a><a class="jwc-btn jwc-btn-ghost" href="{{ $galleryUrl }}">Kembali ke Contoh Desain</a></div>
        </div>
    </section>
</main>
<script>
document.querySelectorAll('.jwc-method,.jwc-content-section,.jwc-benefit').forEach((element) => {
    element.style.opacity = '0'; element.style.transform = 'translateY(12px)';
    const reveal = () => { element.style.opacity = '1'; element.style.transform = 'translateY(0)'; element.style.transition = 'opacity .55s ease, transform .55s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .12 }).observe(element);
});
</script>
@endsection
