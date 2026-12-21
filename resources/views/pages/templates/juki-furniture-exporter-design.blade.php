@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/b2b-capability');
    $heroImage = asset('assets/website-designs/furniture-exporter.svg');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Tri Marzuki, saya ingin membuat website katalog exporter furniture dengan informasi produk, MOQ, material, dan permintaan quotation.');
    $products = [
        ['code' => 'RK-01', 'name' => 'Meja Makan Teakline', 'category' => 'Meja · Kayu jati', 'description' => 'Meja makan solid dengan proporsi tenang untuk proyek hospitality dan hunian premium.', 'moq' => 'MOQ 20 unit', 'lead' => '8–10 minggu', 'accent' => '#a95032', 'icon' => '<path d="M4 8h16M6 8v11m12-11v11M3 19h18M7 5h10l2 3H5l2-3Z"/>'],
        ['code' => 'RK-02', 'name' => 'Kursi Anyam Sora', 'category' => 'Kursi · Rotan', 'description' => 'Kursi rotan dengan anyaman tangan untuk restoran, resort, dan retail dekorasi.', 'moq' => 'MOQ 40 unit', 'lead' => '6–8 minggu', 'accent' => '#c9824d', 'icon' => '<path d="M6 4v8m12-8v8M5 12h14M7 12v8m10-8v8M4 20h16M7 4h10"/>'],
        ['code' => 'RK-03', 'name' => 'Konsol Loka', 'category' => 'Storage · Kayu mahoni', 'description' => 'Konsol minimal dengan detail sambungan yang cocok untuk area masuk dan ruang komersial.', 'moq' => 'MOQ 25 unit', 'lead' => '7–9 minggu', 'accent' => '#536b55', 'icon' => '<path d="M4 6h16v12H4zM8 6v12m8-12v12M4 12h16M7 20h10"/>'],
        ['code' => 'RK-04', 'name' => 'Lemari Aruna', 'category' => 'Storage · Kayu campuran', 'description' => 'Lemari modular untuk proyek hotel dan residential dengan pilihan ukuran berdasarkan brief.', 'moq' => 'MOQ 10 unit', 'lead' => '10–12 minggu', 'accent' => '#7d6047', 'icon' => '<path d="M5 3h14v18H5zM12 3v18M9 12h.01m6 0h.01"/>'],
    ];
    $faq = [
        ['q' => 'Apakah MOQ dapat berubah?', 'a' => 'Ya. MOQ contoh pada halaman ini digunakan untuk menjelaskan cara produk ditampilkan. MOQ final bergantung pada desain, material, ukuran, finishing, dan kapasitas produksi yang disepakati dalam quotation.'],
        ['q' => 'Apakah bisa membuat desain private label?', 'a' => 'Bisa. Kebutuhan logo, ukuran, material, finishing, kemasan, dan dokumen teknis dapat dibahas sebagai brief private label sebelum quotation diterbitkan.'],
        ['q' => 'Berapa lama produksi furniture?', 'a' => 'Lead time contoh berbeda per produk. Waktu final ditentukan setelah spesifikasi, jumlah, persetujuan sample, jadwal produksi, dan kebutuhan inspeksi disepakati.'],
        ['q' => 'Apakah harga sudah termasuk pengiriman?', 'a' => 'Belum tentu. Harga, pengemasan, pengiriman, dan ketentuan perdagangan harus dikonfirmasi dalam quotation berdasarkan tujuan pengiriman dan skema yang dipilih.'],
    ];
    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Contoh Website Exporter Furniture Indonesia dengan Katalog & MOQ | Juki')
@section('meta_description', 'Contoh desain website exporter furniture Indonesia dengan katalog produk, material, MOQ, lead time produksi, private label, dan permintaan quotation.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Ruang Kayu Export — Contoh Website Exporter Furniture',
        'description' => 'Contoh website exporter furniture dengan katalog, MOQ, material, lead time, dan permintaan quotation.',
        'url' => $canonicalUrl, 'image' => $heroImage,
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap');
    body:has(.rf-page) > header.glass-nav,body:has(.rf-page) > footer,body:has(.rf-page) > .glow-orb { display:none; }
    .rf-page { --rf-ink:#2d241e; --rf-clay:#a95032; --rf-sand:#efe6d8; --rf-cream:#fffaf2; --rf-moss:#536b55; --rf-muted:#69584a; --rf-line:#dccdbb; color:var(--rf-ink); background:var(--rf-sand); font-family:'DM Sans','Inter',sans-serif; }
    .rf-page h1,.rf-page h2,.rf-page h3 { font-family:'Playfair Display',Georgia,serif; }
    .rf-container { width:min(1180px,calc(100% - 48px)); margin-inline:auto; }
    .rf-nav { position:sticky; top:0; z-index:30; background:rgba(239,230,216,.94); border-bottom:1px solid var(--rf-line); backdrop-filter:blur(12px); }
    .rf-nav-inner { display:flex; align-items:center; justify-content:space-between; min-height:76px; gap:30px; }
    .rf-logo { display:flex; align-items:center; gap:12px; color:var(--rf-ink); font-size:.82rem; font-weight:800; letter-spacing:.13em; text-decoration:none; text-transform:uppercase; }
    .rf-logo-mark { width:30px; height:30px; display:grid; place-items:center; color:var(--rf-cream); background:var(--rf-ink); font-family:Georgia,serif; font-size:.75rem; }
    .rf-menu { display:flex; align-items:center; gap:25px; }
    .rf-menu a { color:var(--rf-muted); font-size:.78rem; font-weight:700; text-decoration:none; }
    .rf-menu a:hover { color:var(--rf-clay); }
    .rf-menu .rf-nav-cta { padding:11px 15px; color:var(--rf-cream); background:var(--rf-clay); }
    .rf-hero { background:var(--rf-cream); border-bottom:1px solid var(--rf-line); }
    .rf-hero-grid { display:grid; grid-template-columns:minmax(0,.82fr) minmax(440px,1.18fr); gap:70px; align-items:center; padding:72px 0 84px; }
    .rf-kicker { color:var(--rf-clay); font-size:.7rem; font-weight:800; letter-spacing:.15em; text-transform:uppercase; }
    .rf-hero h1 { max-width:630px; margin:18px 0 20px; font-size:clamp(3rem,6vw,6.4rem); line-height:.9; letter-spacing:-.06em; }
    .rf-hero h1 em { color:var(--rf-clay); font-style:normal; }
    .rf-lead { max-width:570px; color:var(--rf-muted); font-size:1.08rem; line-height:1.75; }
    .rf-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:29px; }
    .rf-btn { display:inline-flex; align-items:center; justify-content:center; min-height:50px; padding:0 19px; border:1px solid var(--rf-ink); font-size:.78rem; font-weight:800; text-decoration:none; transition:transform .2s ease,background .2s ease; }
    .rf-btn:hover { transform:translateY(-2px); }
    .rf-btn-primary { color:var(--rf-cream); border-color:var(--rf-clay); background:var(--rf-clay); }
    .rf-btn-secondary { color:var(--rf-ink); background:transparent; }
    .rf-hero-visual { position:relative; }
    .rf-hero-visual img { display:block; width:100%; border:1px solid var(--rf-ink); }
    .rf-hero-note { position:absolute; right:-18px; bottom:20px; padding:16px 18px; color:var(--rf-cream); background:var(--rf-moss); }
    .rf-hero-note strong { display:block; font-family:'Playfair Display',serif; font-size:1.2rem; }
    .rf-hero-note span { display:block; margin-top:3px; font-size:.7rem; }
    .rf-strip { display:grid; grid-template-columns:repeat(4,1fr); color:var(--rf-cream); background:var(--rf-ink); }
    .rf-strip-item { padding:21px 24px; border-right:1px solid #55473b; }
    .rf-strip-item:last-child { border:0; }
    .rf-strip-item strong { display:block; font-size:.86rem; }
    .rf-strip-item span { display:block; margin-top:4px; color:#cdbba6; font-size:.75rem; }
    .rf-section { padding:95px 0; }
    .rf-section-light { background:var(--rf-cream); }
    .rf-label { color:var(--rf-clay); font-size:.7rem; font-weight:800; letter-spacing:.15em; text-transform:uppercase; }
    .rf-section h2 { max-width:750px; margin:12px 0 17px; font-size:clamp(2.2rem,4.4vw,4.5rem); line-height:.94; letter-spacing:-.06em; }
    .rf-lead-section { max-width:660px; color:var(--rf-muted); font-size:1.04rem; line-height:1.8; }
    .rf-product-head { display:flex; justify-content:space-between; align-items:end; gap:30px; }
    .rf-product-head p { max-width:390px; margin:0; color:var(--rf-muted); font-size:.88rem; line-height:1.65; }
    .rf-product-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-top:39px; }
    .rf-product { border:1px solid var(--rf-line); background:var(--rf-cream); transition:transform .2s ease,box-shadow .2s ease; }
    .rf-product:hover { transform:translateY(-4px); box-shadow:0 15px 28px rgba(45,36,30,.12); }
    .rf-product-visual { position:relative; height:190px; display:grid; place-items:center; color:var(--rf-cream); background:var(--rf-ink); }
    .rf-product-visual:after { content:""; position:absolute; inset:15px; border:1px solid rgba(255,250,242,.25); }
    .rf-product-visual svg { position:relative; z-index:1; width:72px; height:72px; fill:none; stroke:currentColor; stroke-width:1.1; stroke-linecap:round; stroke-linejoin:round; }
    .rf-product-code { position:absolute; z-index:2; left:15px; top:13px; color:#d9c2a1; font-size:.65rem; font-weight:800; letter-spacing:.12em; }
    .rf-product-body { padding:18px; }
    .rf-product-body small { color:var(--rf-clay); font-size:.65rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
    .rf-product-body h3 { margin:8px 0 7px; font-size:1.15rem; line-height:1.15; }
    .rf-product-body p { min-height:65px; margin:0; color:var(--rf-muted); font-size:.78rem; line-height:1.6; }
    .rf-product-facts { display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-top:15px; padding-top:13px; border-top:1px solid var(--rf-line); }
    .rf-product-facts span { display:block; color:var(--rf-muted); font-size:.65rem; }
    .rf-product-facts strong { display:block; margin-top:3px; font-size:.74rem; }
    .rf-product a { display:block; margin:17px 18px 18px; color:var(--rf-clay); font-size:.74rem; font-weight:800; text-decoration:none; }
    .rf-product a:hover { text-decoration:underline; text-underline-offset:4px; }
    .rf-commercial { display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:start; }
    .rf-commercial-copy p { color:var(--rf-muted); line-height:1.8; }
    .rf-terms { border-top:1px solid var(--rf-line); }
    .rf-term { display:grid; grid-template-columns:145px 1fr; gap:20px; padding:18px 0; border-bottom:1px solid var(--rf-line); }
    .rf-term strong { font-size:.82rem; }
    .rf-term span { color:var(--rf-muted); font-size:.82rem; line-height:1.6; }
    .rf-materials { display:grid; grid-template-columns:1.1fr .9fr; gap:50px; align-items:center; }
    .rf-material-board { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .rf-material { min-height:155px; padding:18px; display:flex; align-items:end; color:#fff; background:#936447; }
    .rf-material:nth-child(2) { background:#c28b61; }
    .rf-material:nth-child(3) { background:#536b55; }
    .rf-material:nth-child(4) { background:#685548; }
    .rf-material span { font-size:.78rem; font-weight:800; }
    .rf-material-copy p { color:var(--rf-muted); line-height:1.8; }
    .rf-process { display:grid; grid-template-columns:repeat(4,1fr); gap:0; margin-top:43px; border-top:2px solid var(--rf-ink); }
    .rf-process-item { padding:22px 20px 0 0; border-right:1px solid var(--rf-line); }
    .rf-process-item:not(:first-child) { padding-left:20px; }
    .rf-process-item:last-child { border:0; }
    .rf-process-item span { color:var(--rf-clay); font-family:'Playfair Display',serif; font-size:1.5rem; }
    .rf-process-item h3 { margin:13px 0 7px; font-size:1rem; }
    .rf-process-item p { margin:0; color:var(--rf-muted); font-size:.8rem; line-height:1.65; }
    .rf-faq { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:33px; }
    .rf-faq details { padding:20px; border:1px solid var(--rf-line); background:var(--rf-cream); }
    .rf-faq summary { cursor:pointer; font-weight:800; line-height:1.45; }
    .rf-faq p { margin:12px 0 0; color:var(--rf-muted); line-height:1.7; }
    .rf-final { padding:97px 0; color:var(--rf-cream); background:var(--rf-clay); }
    .rf-final h2 { max-width:780px; margin:12px 0 16px; color:#fffaf2; font-size:clamp(2.5rem,5vw,5.2rem); line-height:.9; letter-spacing:-.07em; }
    .rf-final p { max-width:570px; color:#ffede2; line-height:1.75; }
    .rf-footer { color:#d9c2a1; background:#2d241e; }
    .rf-footer-main { display:grid; grid-template-columns:1.3fr .7fr .7fr; gap:55px; padding:58px 0 46px; }
    .rf-footer strong { color:#fffaf2; font-family:'Playfair Display',serif; font-size:1.3rem; }
    .rf-footer p { max-width:340px; color:#bda995; font-size:.8rem; line-height:1.7; }
    .rf-footer h3 { margin:0 0 14px; color:#fffaf2; font-family:'DM Sans',sans-serif; font-size:.7rem; letter-spacing:.12em; text-transform:uppercase; }
    .rf-footer a { display:block; margin-bottom:10px; color:#d9c2a1; font-size:.8rem; text-decoration:none; }
    .rf-footer a:hover { color:#f2a17d; }
    .rf-footer-bottom { padding:16px 0; border-top:1px solid #55473b; color:#9f8975; font-size:.7rem; }
    @keyframes rf-enter { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }
    @media (max-width:980px) { .rf-hero-grid,.rf-commercial,.rf-materials { grid-template-columns:1fr; } .rf-hero-visual { max-width:720px; } .rf-product-grid { grid-template-columns:repeat(2,1fr); } }
    @media (max-width:680px) { .rf-container { width:min(100% - 28px,1180px); } .rf-menu a:not(.rf-nav-cta) { display:none; } .rf-hero-grid { padding:58px 0 70px; } .rf-hero h1 { font-size:clamp(3rem,15vw,5rem); } .rf-strip { grid-template-columns:1fr 1fr; } .rf-strip-item:nth-child(2) { border-right:0; } .rf-strip-item:nth-child(-n+2) { border-bottom:1px solid #55473b; } .rf-section { padding:70px 0; } .rf-product-head { display:block; } .rf-product-head p { margin-top:14px; } .rf-product-grid,.rf-faq { grid-template-columns:1fr; } .rf-material-board { max-width:600px; } .rf-process { grid-template-columns:1fr 1fr; gap:20px 0; } .rf-process-item:nth-child(2) { border-right:0; } .rf-process-item:nth-child(3) { padding-left:0; } .rf-process-item { padding-top:20px; } .rf-process-item:nth-child(n+3) { border-top:1px solid var(--rf-line); } .rf-footer-main { grid-template-columns:1fr 1fr; gap:30px; } .rf-footer-main > div:first-child { grid-column:span 2; } }
    @media (max-width:430px) { .rf-footer-main { grid-template-columns:1fr; } .rf-footer-main > div:first-child { grid-column:auto; } .rf-term { grid-template-columns:1fr; gap:5px; } }
    @media (prefers-reduced-motion:reduce) { .rf-btn { transition:none; } }
</style>
@endsection

@section('content')
<main class="rf-page">
    <nav class="rf-nav" aria-label="Navigasi Ruang Kayu Export"><div class="rf-container rf-nav-inner"><a class="rf-logo" href="{{ $canonicalUrl }}"><span class="rf-logo-mark">RK</span> Ruang Kayu Export</a><div class="rf-menu"><a href="#koleksi">Koleksi</a><a href="#material">Material</a><a href="#ekspor">Ekspor</a><a href="#faq">FAQ</a><a class="rf-nav-cta" href="{{ $whatsappUrl }}">Minta quotation</a></div></div></nav>

    <header class="rf-hero"><div class="rf-container rf-hero-grid"><div><span class="rf-kicker">Design 03 · Contoh klien exporter furniture</span><h1>Furniture with <em>a sense of place.</em></h1><p class="rf-lead">Website katalog untuk Ruang Kayu Export, produsen furniture Indonesia yang melayani proyek hospitality, retail, dan residential melalui koleksi siap pesan maupun private label.</p><div class="rf-actions"><a class="rf-btn rf-btn-primary" href="{{ $whatsappUrl }}">Minta quotation koleksi →</a><a class="rf-btn rf-btn-secondary" href="#koleksi">Lihat produk</a></div></div><div class="rf-hero-visual"><img src="{{ $heroImage }}" alt="Contoh website Ruang Kayu Export dengan katalog furniture Indonesia" width="1200" height="760" fetchpriority="high"><div class="rf-hero-note"><strong>Wholesale collection</strong><span>Kayu · rotan · private label</span></div></div></div></header>

    <div class="rf-strip"><div class="rf-strip-item"><strong>Koleksi wholesale</strong><span>Produk untuk proyek dan retail</span></div><div class="rf-strip-item"><strong>MOQ transparan</strong><span>Minimum order per produk</span></div><div class="rf-strip-item"><strong>Sample tersedia</strong><span>Validasi material dan finishing</span></div><div class="rf-strip-item"><strong>Pengiriman global</strong><span>Quote berdasarkan tujuan</span></div></div>

    <section id="koleksi" class="rf-section rf-section-light"><div class="rf-container"><div class="rf-product-head"><div><span class="rf-label">Katalog produk</span><h2>Koleksi yang siap dibicarakan.</h2></div><p>Contoh data katalog untuk menunjukkan cara website exporter furniture menjelaskan produk, jumlah minimum, dan waktu produksi secara komersial.</p></div><div class="rf-product-grid">@foreach($products as $product)<article class="rf-product"><div class="rf-product-visual" style="color:{{ $product['accent'] }}"><span class="rf-product-code">{{ $product['code'] }}</span><svg viewBox="0 0 24 24" aria-hidden="true">{!! $product['icon'] !!}</svg></div><div class="rf-product-body"><small>{{ $product['category'] }}</small><h3>{{ $product['name'] }}</h3><p>{{ $product['description'] }}</p><div class="rf-product-facts"><div><span>Minimum order</span><strong>{{ $product['moq'] }}</strong></div><div><span>Lead time contoh</span><strong>{{ $product['lead'] }}</strong></div></div></div><a href="{{ $whatsappUrl }}">Tanyakan produk ini →</a></article>@endforeach</div></div></section>

    <section id="ekspor" class="rf-section"><div class="rf-container rf-commercial"><div class="rf-commercial-copy"><span class="rf-label">Ketentuan komersial</span><h2>Informasi yang dibutuhkan pembeli grosir.</h2><p>Buyer tidak hanya ingin melihat foto. Mereka perlu mengetahui minimum order, material, finishing, waktu produksi, opsi sample, pengemasan, dan cara mendapatkan quotation. Halaman ini menempatkan informasi tersebut di dekat produk agar proses pembelian dimulai dengan ekspektasi yang jelas.</p><p>Angka pada contoh ini adalah struktur konten demo. Dalam proyek nyata, semua MOQ, lead time, harga, kapasitas, dokumen, dan ketentuan pengiriman diisi berdasarkan data exporter yang sebenarnya.</p></div><div class="rf-terms"><div class="rf-term"><strong>MOQ</strong><span>Minimum order berbeda per produk dan dapat berubah berdasarkan material, ukuran, serta finishing.</span></div><div class="rf-term"><strong>Sample</strong><span>Sample dapat diminta untuk memeriksa proporsi, warna, material, dan kualitas sebelum produksi massal.</span></div><div class="rf-term"><strong>Lead time</strong><span>Waktu produksi dimulai setelah spesifikasi dan sample disetujui serta jadwal produksi dikonfirmasi.</span></div><div class="rf-term"><strong>Quotation</strong><span>Harga final mengikuti jumlah, spesifikasi, kemasan, tujuan pengiriman, dan ketentuan perdagangan yang disepakati.</span></div></div></div></section>

    <section id="material" class="rf-section rf-section-light"><div class="rf-container rf-materials"><div class="rf-material-board"><div class="rf-material"><span>Kayu jati · solid</span></div><div class="rf-material"><span>Rotan · anyaman tangan</span></div><div class="rf-material"><span>Finishing · natural</span></div><div class="rf-material"><span>Custom · private label</span></div></div><div class="rf-material-copy"><span class="rf-label">Material & finishing</span><h2>Material adalah bagian dari keputusan.</h2><p>Buyer dapat membandingkan karakter material, warna, tekstur, dan opsi finishing sebelum mengirim brief. Struktur ini juga memberi ruang untuk foto detail, lembar spesifikasi, sertifikat bahan, serta contoh hasil produksi.</p><a class="rf-btn rf-btn-primary" href="{{ $whatsappUrl }}">Diskusikan material →</a></div></div></section>

    <section class="rf-section"><div class="rf-container"><span class="rf-label">Alur permintaan harga</span><h2>Dari inspirasi sampai pesanan yang siap diproduksi.</h2><div class="rf-process"><div class="rf-process-item"><span>01</span><h3>Pilih koleksi</h3><p>Buyer memilih produk, kategori, atau referensi yang sesuai dengan proyek.</p></div><div class="rf-process-item"><span>02</span><h3>Kirim kebutuhan</h3><p>Jumlah, ukuran, material, finishing, tujuan, dan timeline dikumpulkan dalam satu inquiry.</p></div><div class="rf-process-item"><span>03</span><h3>Validasi sample</h3><p>Detail produk dan sample dibahas sebelum quotation final dan jadwal produksi.</p></div><div class="rf-process-item"><span>04</span><h3>Produksi & kirim</h3><p>Pesanan diproduksi, diperiksa, dikemas, dan dikirim berdasarkan ketentuan yang disepakati.</p></div></div></div></section>

    <section id="faq" class="rf-section rf-section-light"><div class="rf-container"><span class="rf-label">Pertanyaan pembeli</span><h2>Sebelum Anda meminta quotation.</h2><div class="rf-faq">@foreach($faq as $item)<details><summary>{{ $item['q'] }}</summary><p>{{ $item['a'] }}</p></details>@endforeach</div></div></section>

    <section class="rf-final"><div class="rf-container"><span class="rf-label" style="color:#ffede2">Mulai dari koleksi</span><h2>Siap membahas produk untuk proyek Anda?</h2><p>Kirim produk yang diminati, jumlah, material, tujuan pengiriman, dan kebutuhan custom. Tim Ruang Kayu Export dapat menyiapkan brief quotation berdasarkan informasi tersebut.</p><div class="rf-actions"><a class="rf-btn rf-btn-primary" href="{{ $whatsappUrl }}">Kirim kebutuhan quotation →</a><a class="rf-btn rf-btn-secondary" href="{{ $categoryUrl }}">Lihat arah desain lain</a></div></div></section>

    <footer class="rf-footer"><div class="rf-container rf-footer-main"><div><strong>Ruang Kayu Export</strong><p>Contoh konsep website exporter furniture Indonesia dengan katalog, MOQ, material, dan alur permintaan quotation.</p></div><div><h3>Navigasi</h3><a href="#koleksi">Koleksi</a><a href="#material">Material</a><a href="#ekspor">Ketentuan ekspor</a><a href="#faq">FAQ</a></div><div><h3>Lanjutkan</h3><a href="{{ $whatsappUrl }}">Minta quotation</a><a href="{{ $categoryUrl }}">Arah desain company profile</a><a href="{{ $galleryUrl }}">Semua contoh desain</a><a href="{{ $mainUrl }}">Jasa website</a></div></div><div class="rf-container rf-footer-bottom">Design 03 / Ruang Kayu Export · Contoh website furniture exporter</div></footer>
</main>
<script>
document.querySelectorAll('.rf-product,.rf-term,.rf-material,.rf-process-item,.rf-faq details').forEach((element) => {
    element.style.opacity = '0'; element.style.transform = 'translateY(15px)';
    const reveal = () => { element.style.opacity = '1'; element.style.transform = 'translateY(0)'; element.style.transition = 'opacity .45s ease, transform .45s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .12 }).observe(element);
});
</script>
@endsection
