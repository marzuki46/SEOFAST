@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/b2b-capability');
    $heroImage = asset('assets/website-designs/b2b-capability.svg');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Tri Marzuki, saya tertarik dengan desain B2B Capability untuk website produk dan jasa perusahaan saya.');
    $faq = [
        ['q' => 'Apa yang ditampilkan dalam desain B2B Capability?', 'a' => 'Halaman ini menampilkan produk, jasa engineering, solusi berdasarkan kebutuhan, custom order, proses pemesanan, dukungan teknis, dan cara meminta penawaran.'],
        ['q' => 'Apakah desain ini cocok untuk distributor?', 'a' => 'Cocok. Katalog produk, kategori, merek, spesifikasi, area distribusi, dan permintaan quotation dapat disusun menjadi pengalaman yang mudah digunakan.'],
        ['q' => 'Apakah pengunjung bisa meminta penawaran?', 'a' => 'Bisa. CTA dapat diarahkan ke WhatsApp, formulir quotation, email, atau sistem penjualan sesuai alur operasional perusahaan.'],
    ];
    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'B2B Capability — Contoh Desain Website Vendor B2B | Juki')
@section('meta_description', 'B2B Capability adalah konsep website untuk menampilkan produk, jasa engineering, custom order, katalog solusi, dan dukungan purna jual secara jelas.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Design 03 B2B Capability',
        'description' => 'Konsep desain website untuk menampilkan produk dan jasa perusahaan B2B secara jelas.',
        'url' => $canonicalUrl, 'image' => $heroImage,
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap');
    body:has(.b2b-page) > header.glass-nav,body:has(.b2b-page) > footer,body:has(.b2b-page) > .glow-orb { display:none; }
    .b2b-page { --b2b-ink:#0f172a; --b2b-blue:#0369a1; --b2b-cyan:#38bdf8; --b2b-paper:#f8fafc; --b2b-soft:#e0f2fe; --b2b-line:#dbe3ea; --b2b-muted:#475569; color:var(--b2b-ink); background:var(--b2b-paper); font-family:'Source Sans 3','Inter',sans-serif; }
    .b2b-page h1,.b2b-page h2,.b2b-page h3,.b2b-page strong { font-family:'Lexend','Inter',sans-serif; }
    .b2b-container { width:min(1200px,calc(100% - 48px)); margin-inline:auto; }
    .b2b-nav { position:sticky; top:0; z-index:30; color:#fff; background:var(--b2b-ink); }
    .b2b-nav-inner { display:flex; align-items:center; justify-content:space-between; min-height:72px; gap:30px; }
    .b2b-logo { display:flex; align-items:center; gap:10px; color:#fff; font-family:'Lexend',sans-serif; font-size:.79rem; font-weight:700; letter-spacing:.07em; text-decoration:none; text-transform:uppercase; }
    .b2b-logo-mark { width:30px; height:30px; display:grid; place-items:center; color:#fff; background:var(--b2b-blue); font-size:.68rem; }
    .b2b-menu { display:flex; align-items:center; gap:26px; }
    .b2b-menu a { color:#cbd5e1; font-size:.78rem; font-weight:600; text-decoration:none; }
    .b2b-menu a:hover { color:var(--b2b-cyan); }
    .b2b-menu .b2b-nav-cta { padding:11px 15px; color:#fff; background:var(--b2b-blue); }
    .b2b-hero { background:#fff; border-bottom:1px solid var(--b2b-line); }
    .b2b-hero-grid { display:grid; grid-template-columns:minmax(0,.95fr) minmax(430px,1.05fr); gap:60px; align-items:center; padding:82px 0 92px; }
    .b2b-kicker { color:var(--b2b-blue); font-size:.7rem; font-weight:800; letter-spacing:.15em; text-transform:uppercase; }
    .b2b-hero h1 { max-width:650px; margin:19px 0 21px; font-size:clamp(2.8rem,5.8vw,6.2rem); line-height:.91; letter-spacing:-.075em; }
    .b2b-hero h1 em { color:var(--b2b-blue); font-style:normal; }
    .b2b-lead { max-width:570px; color:var(--b2b-muted); font-size:1.1rem; line-height:1.72; }
    .b2b-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:29px; }
    .b2b-btn { display:inline-flex; align-items:center; justify-content:center; min-height:50px; padding:0 19px; border:1px solid var(--b2b-ink); font-size:.79rem; font-weight:700; text-decoration:none; transition:background .18s ease,color .18s ease,transform .18s ease; }
    .b2b-btn:hover { transform:translateY(-2px); }
    .b2b-btn-primary { color:#fff; border-color:var(--b2b-blue); background:var(--b2b-blue); }
    .b2b-btn-secondary { color:var(--b2b-ink); background:#fff; }
    .b2b-hero-visual { position:relative; }
    .b2b-hero-visual img { display:block; width:100%; border:1px solid var(--b2b-line); }
    .b2b-hero-tag { position:absolute; right:-15px; bottom:18px; padding:14px 16px; color:#fff; background:var(--b2b-blue); font-size:.74rem; font-weight:700; }
    .b2b-proof { display:grid; grid-template-columns:repeat(4,1fr); color:#fff; background:var(--b2b-ink); }
    .b2b-proof-item { padding:22px 25px; border-right:1px solid #334155; }
    .b2b-proof-item:last-child { border:0; }
    .b2b-proof-item strong { display:block; font-size:.92rem; }
    .b2b-proof-item span { display:block; margin-top:4px; color:#94a3b8; font-size:.76rem; }
    .b2b-section { padding:94px 0; }
    .b2b-white { background:#fff; }
    .b2b-label { color:var(--b2b-blue); font-size:.7rem; font-weight:800; letter-spacing:.15em; text-transform:uppercase; }
    .b2b-section h2 { max-width:750px; margin:12px 0 17px; font-size:clamp(2rem,4vw,4rem); line-height:.96; letter-spacing:-.065em; }
    .b2b-section-lead { max-width:650px; color:var(--b2b-muted); font-size:1.05rem; line-height:1.75; }
    .b2b-offer-grid { display:grid; grid-template-columns:1.1fr .9fr; gap:50px; align-items:start; margin-top:42px; }
    .b2b-offer-list { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .b2b-offer { padding:23px; border:1px solid var(--b2b-line); background:var(--b2b-paper); }
    .b2b-offer-icon { width:29px; height:29px; margin-bottom:25px; color:var(--b2b-blue); fill:none; stroke:currentColor; stroke-width:1.5; stroke-linecap:round; stroke-linejoin:round; }
    .b2b-offer h3 { margin:0 0 8px; font-size:1.04rem; }
    .b2b-offer p { margin:0; color:var(--b2b-muted); font-size:.85rem; line-height:1.65; }
    .b2b-quote { padding:28px; color:#fff; background:var(--b2b-blue); }
    .b2b-quote strong { display:block; margin-bottom:15px; color:#fff; font-size:1.25rem; }
    .b2b-quote p { color:#e0f2fe; line-height:1.7; }
    .b2b-quote ul { margin:23px 0 0; padding:0; list-style:none; border-top:1px solid rgba(255,255,255,.25); }
    .b2b-quote li { padding:12px 0; border-bottom:1px solid rgba(255,255,255,.25); font-size:.82rem; }
    .b2b-quote li:before { content:"✓"; margin-right:10px; color:var(--b2b-cyan); font-weight:800; }
    .b2b-catalog { display:grid; grid-template-columns:1fr 1fr 1fr; gap:15px; margin-top:40px; }
    .b2b-catalog-card { border:1px solid var(--b2b-line); background:#fff; }
    .b2b-catalog-visual { height:160px; display:grid; place-items:center; color:var(--b2b-cyan); background:var(--b2b-ink); }
    .b2b-catalog-visual svg { width:72px; height:72px; fill:none; stroke:currentColor; stroke-width:1.2; stroke-linecap:round; stroke-linejoin:round; }
    .b2b-catalog-body { padding:20px; }
    .b2b-catalog-body small { color:var(--b2b-blue); font-size:.66rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
    .b2b-catalog-body h3 { margin:8px 0 7px; font-size:1.05rem; }
    .b2b-catalog-body p { margin:0; color:var(--b2b-muted); font-size:.83rem; line-height:1.65; }
    .b2b-catalog-body a { display:inline-flex; margin-top:17px; color:var(--b2b-blue); font-size:.75rem; font-weight:800; text-decoration:none; }
    .b2b-catalog-body a:hover { text-decoration:underline; text-underline-offset:4px; }
    .b2b-process { display:grid; grid-template-columns:repeat(4,1fr); gap:0; margin-top:45px; border-top:2px solid var(--b2b-ink); }
    .b2b-process-item { padding:22px 20px 0 0; border-right:1px solid var(--b2b-line); }
    .b2b-process-item:not(:first-child) { padding-left:20px; }
    .b2b-process-item:last-child { border:0; }
    .b2b-process-item span { color:var(--b2b-blue); font-family:'Lexend',sans-serif; font-size:1.25rem; }
    .b2b-process-item h3 { margin:14px 0 7px; font-size:1rem; }
    .b2b-process-item p { margin:0; color:var(--b2b-muted); font-size:.82rem; line-height:1.65; }
    .b2b-faq { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:32px; }
    .b2b-faq details { padding:20px; border:1px solid var(--b2b-line); background:#fff; }
    .b2b-faq summary { cursor:pointer; font-weight:700; line-height:1.45; }
    .b2b-faq p { margin:12px 0 0; color:var(--b2b-muted); line-height:1.7; }
    .b2b-final { padding:98px 0; color:#fff; background:var(--b2b-blue); }
    .b2b-final h2 { max-width:780px; margin:12px 0 16px; color:#fff; font-size:clamp(2.4rem,5vw,5.2rem); line-height:.9; letter-spacing:-.07em; }
    .b2b-final p { max-width:560px; color:#e0f2fe; line-height:1.75; }
    .b2b-footer { color:#cbd5e1; background:#020617; }
    .b2b-footer-main { display:grid; grid-template-columns:1.3fr .7fr .7fr; gap:55px; padding:58px 0 46px; }
    .b2b-footer strong { color:#fff; font-family:'Lexend',sans-serif; font-size:1.05rem; }
    .b2b-footer p { max-width:340px; color:#94a3b8; font-size:.8rem; line-height:1.7; }
    .b2b-footer h3 { margin:0 0 14px; color:#fff; font-size:.7rem; letter-spacing:.12em; text-transform:uppercase; }
    .b2b-footer a { display:block; margin-bottom:10px; color:#94a3b8; font-size:.8rem; text-decoration:none; }
    .b2b-footer a:hover { color:var(--b2b-cyan); }
    .b2b-footer-bottom { padding:16px 0; border-top:1px solid #1e293b; color:#64748b; font-size:.7rem; }
    @keyframes b2b-enter { from { opacity:0; transform:translateY(18px); } to { opacity:1; transform:translateY(0); } }
    @media (max-width:900px) { .b2b-hero-grid,.b2b-offer-grid { grid-template-columns:1fr; } .b2b-hero-visual { max-width:720px; } .b2b-catalog { grid-template-columns:1fr 1fr; } }
    @media (max-width:680px) { .b2b-container { width:min(100% - 28px,1200px); } .b2b-menu a:not(.b2b-nav-cta) { display:none; } .b2b-hero-grid { padding:58px 0 70px; } .b2b-hero h1 { font-size:clamp(3rem,15vw,5rem); } .b2b-proof { grid-template-columns:1fr 1fr; } .b2b-proof-item:nth-child(2) { border-right:0; } .b2b-proof-item:nth-child(-n+2) { border-bottom:1px solid #334155; } .b2b-section { padding:70px 0; } .b2b-offer-list,.b2b-catalog,.b2b-faq { grid-template-columns:1fr; } .b2b-process { grid-template-columns:1fr 1fr; gap:20px 0; } .b2b-process-item:nth-child(2) { border-right:0; } .b2b-process-item:nth-child(3) { padding-left:0; } .b2b-process-item { padding-top:20px; } .b2b-process-item:nth-child(n+3) { border-top:1px solid var(--b2b-line); } .b2b-footer-main { grid-template-columns:1fr 1fr; gap:30px; } .b2b-footer-main > div:first-child { grid-column:span 2; } }
    @media (max-width:430px) { .b2b-footer-main { grid-template-columns:1fr; } .b2b-footer-main > div:first-child { grid-column:auto; } }
    @media (prefers-reduced-motion:reduce) { .b2b-btn { transition:none; } }
</style>
@endsection

@section('content')
<main class="b2b-page">
    <nav class="b2b-nav" aria-label="Navigasi B2B Capability"><div class="b2b-container b2b-nav-inner"><a class="b2b-logo" href="{{ $canonicalUrl }}"><span class="b2b-logo-mark">B2B</span> B2B Capability</a><div class="b2b-menu"><a href="#produk-jasa">Produk & Jasa</a><a href="#solusi">Solusi</a><a href="#proses">Proses</a><a href="#faq">FAQ</a><a class="b2b-nav-cta" href="{{ $whatsappUrl }}">Minta Penawaran</a></div></div></nav>

    <header class="b2b-hero"><div class="b2b-container b2b-hero-grid"><div><span class="b2b-kicker">Design 03 / Website B2B</span><h1>Solusi yang tepat untuk <em>pekerjaan berikutnya.</em></h1><p class="b2b-lead">Konsep website untuk perusahaan yang menjual produk, jasa engineering, custom order, dan dukungan teknis kepada bisnis lain.</p><div class="b2b-actions"><a class="b2b-btn b2b-btn-primary" href="{{ $whatsappUrl }}">Minta penawaran website →</a><a class="b2b-btn b2b-btn-secondary" href="#produk-jasa">Lihat produk & jasa</a></div></div><div class="b2b-hero-visual"><img src="{{ $heroImage }}" alt="Desain website B2B Capability dengan katalog produk dan jasa" width="1200" height="760" fetchpriority="high"><div class="b2b-hero-tag">Produk · Jasa · Dukungan</div></div></div></header>

    <div class="b2b-proof"><div class="b2b-container" style="display:contents"><div class="b2b-proof-item"><strong>Katalog solusi</strong><span>Produk dan jasa mudah dipilih</span></div><div class="b2b-proof-item"><strong>Custom order</strong><span>Ruang untuk kebutuhan khusus</span></div><div class="b2b-proof-item"><strong>Penawaran jelas</strong><span>CTA menuju quotation</span></div><div class="b2b-proof-item"><strong>Purna jual</strong><span>Dukungan setelah pembelian</span></div></div></div>

    <section id="produk-jasa" class="b2b-section b2b-white"><div class="b2b-container"><span class="b2b-label">Produk dan jasa</span><h2>Jangan biarkan calon pembeli menebak apa yang Anda tawarkan.</h2><p class="b2b-section-lead">Pengunjung B2B datang dengan kebutuhan yang spesifik. Mereka perlu menemukan produk, layanan, spesifikasi, dan cara meminta penawaran tanpa harus membuka banyak halaman yang tidak berhubungan.</p><div class="b2b-offer-grid"><div class="b2b-offer-list"><article class="b2b-offer"><svg class="b2b-offer-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m4 7 8-4 8 4-8 4-8-4Zm0 5 8 4 8-4M4 17l8 4 8-4"/></svg><h3>Produk inti</h3><p>Katalog produk utama dengan kategori, spesifikasi, pilihan, dan dokumen pendukung.</p></article><article class="b2b-offer"><svg class="b2b-offer-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19h16M6 19V5l6-3 6 3v14M9 8h1m4 0h1m-6 4h1m4 0h1"/></svg><h3>Jasa engineering</h3><p>Layanan instalasi, integrasi, maintenance, konsultasi, atau pengerjaan teknis.</p></article><article class="b2b-offer"><svg class="b2b-offer-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18M3 12h18M5.6 5.6l12.8 12.8M18.4 5.6 5.6 18.4"/></svg><h3>Custom order</h3><p>Alur untuk kebutuhan berdasarkan ukuran, material, volume, atau spesifikasi khusus.</p></article><article class="b2b-offer"><svg class="b2b-offer-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h14v16H5zM8 8h8M8 12h5M8 16h8"/></svg><h3>Dokumen & dukungan</h3><p>Manual, sertifikat, FAQ teknis, garansi, dan dukungan purna jual yang terorganisir.</p></article></div><aside class="b2b-quote"><strong>Jadikan website sebagai katalog penjualan yang bekerja.</strong><p>Struktur ini membantu calon pembeli memilih jalur yang sesuai sebelum mengirim kebutuhan kepada tim Anda.</p><ul><li>Pilih produk atau solusi</li><li>Jelaskan kebutuhan dan volume</li><li>Dapatkan respons yang lebih terarah</li></ul></aside></div></div></section>

    <section id="solusi" class="b2b-section"><div class="b2b-container"><span class="b2b-label">Contoh struktur katalog</span><h2>Setiap solusi punya konteks, bukan hanya nama.</h2><div class="b2b-catalog"><article class="b2b-catalog-card"><div class="b2b-catalog-visual"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 7 8-4 8 4-8 4-8-4Zm0 5 8 4 8-4M4 17l8 4 8-4"/></svg></div><div class="b2b-catalog-body"><small>Kategori 01</small><h3>Komponen produksi</h3><p>Produk untuk mendukung proses kerja dan kebutuhan operasional pelanggan.</p><a href="{{ $whatsappUrl }}">Tanyakan solusi ini →</a></div></article><article class="b2b-catalog-card"><div class="b2b-catalog-visual"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19h16M6 19V5l6-3 6 3v14M9 8h1m4 0h1m-6 4h1m4 0h1"/></svg></div><div class="b2b-catalog-body"><small>Kategori 02</small><h3>Jasa instalasi</h3><p>Perencanaan dan pengerjaan teknis untuk memastikan solusi siap dipakai.</p><a href="{{ $whatsappUrl }}">Konsultasikan kebutuhan →</a></div></article><article class="b2b-catalog-card"><div class="b2b-catalog-visual"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16M12 4v16M6 6l12 12M18 6 6 18"/></svg></div><div class="b2b-catalog-body"><small>Kategori 03</small><h3>Solusi khusus</h3><p>Ruang untuk spesifikasi, ukuran, material, dan kebutuhan proyek tertentu.</p><a href="{{ $whatsappUrl }}">Minta diskusi teknis →</a></div></article></div></div></section>

    <section id="proses" class="b2b-section b2b-white"><div class="b2b-container"><span class="b2b-label">Cara kerja</span><h2>Dari kebutuhan yang belum rapi menjadi penawaran yang siap dibahas.</h2><div class="b2b-process"><div class="b2b-process-item"><span>01</span><h3>Temukan kebutuhan</h3><p>Pengunjung memilih produk, jasa, atau solusi yang paling dekat dengan pekerjaannya.</p></div><div class="b2b-process-item"><span>02</span><h3>Lengkapi konteks</h3><p>Spesifikasi, volume, lokasi, dan timeline membantu tim memahami permintaan.</p></div><div class="b2b-process-item"><span>03</span><h3>Susun penawaran</h3><p>Tim menerima inquiry yang lebih jelas dan dapat menyiapkan respons yang relevan.</p></div><div class="b2b-process-item"><span>04</span><h3>Lanjutkan kerja sama</h3><p>Website tetap menjadi sumber informasi untuk dukungan dan pembelian berikutnya.</p></div></div></div></section>

    <section id="faq" class="b2b-section"><div class="b2b-container"><span class="b2b-label">Pertanyaan umum</span><h2>Sebelum membangun katalog B2B Anda.</h2><div class="b2b-faq">@foreach($faq as $item)<details><summary>{{ $item['q'] }}</summary><p>{{ $item['a'] }}</p></details>@endforeach</div></div></section>

    <section class="b2b-final"><div class="b2b-container"><span class="b2b-label" style="color:var(--b2b-cyan)">Siap menampilkan penawaran?</span><h2>Tunjukkan produk dan jasa Anda dengan lebih jelas.</h2><p>Ceritakan produk utama, layanan teknis, tipe pelanggan, dan cara Anda menerima permintaan penawaran. Kami bantu menyusun website B2B yang mudah dipakai calon pembeli.</p><div class="b2b-actions"><a class="b2b-btn b2b-btn-primary" href="{{ $whatsappUrl }}">Konsultasikan website B2B →</a><a class="b2b-btn b2b-btn-secondary" href="{{ $categoryUrl }}">Bandingkan arah desain</a></div></div></section>

    <footer class="b2b-footer"><div class="b2b-container b2b-footer-main"><div><strong>B2B Capability</strong><p>Konsep website untuk perusahaan yang menjual produk, jasa, solusi teknis, dan dukungan kepada bisnis lain.</p></div><div><h3>Navigasi</h3><a href="#produk-jasa">Produk & jasa</a><a href="#solusi">Solusi</a><a href="#proses">Proses</a><a href="#faq">FAQ</a></div><div><h3>Lanjutkan</h3><a href="{{ $categoryUrl }}">Arah desain company profile</a><a href="{{ $galleryUrl }}">Semua contoh desain</a><a href="{{ $mainUrl }}">Jasa website</a><a href="{{ $whatsappUrl }}">Minta penawaran</a></div></div><div class="b2b-container b2b-footer-bottom">Design 03 / B2B Capability · Website produk dan jasa B2B</div></footer>
</main>
<script>
document.querySelectorAll('.b2b-offer,.b2b-catalog-card,.b2b-process-item,.b2b-faq details').forEach((element) => {
    element.style.opacity = '0'; element.style.transform = 'translateY(15px)';
    const reveal = () => { element.style.opacity = '1'; element.style.transform = 'translateY(0)'; element.style.transition = 'opacity .4s ease, transform .4s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .12 }).observe(element);
});
</script>
@endsection
