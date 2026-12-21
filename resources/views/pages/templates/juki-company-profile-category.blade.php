@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $siteName = SystemSetting::get('site_name', config('app.name', 'Juki'));
    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile');
    $heroImage = asset('assets/website-designs/company-profile.svg');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Tri Marzuki, saya ingin membuat website company profile profesional untuk perusahaan saya.');
    $designs = config('website-design-sets.company-profile', []);
    $faq = [
        ['q' => 'Apa yang dimaksud dengan website company profile?', 'a' => 'Website company profile adalah profil digital perusahaan yang menjelaskan siapa Anda, layanan atau kapabilitas yang dimiliki, proyek yang pernah dikerjakan, industri yang dilayani, dan cara calon klien memulai kerja sama.'],
        ['q' => 'Siapa yang membutuhkan website company profile?', 'a' => 'Perusahaan, manufaktur, kontraktor, vendor B2B, distributor, konsultan, holding, dan jasa profesional membutuhkan website company profile untuk membangun kredibilitas sebelum proses meeting atau quotation.'],
        ['q' => 'Apa saja halaman yang dibuat?', 'a' => 'Struktur dapat mencakup beranda, profil perusahaan, layanan, industri, proyek atau studi kasus, tim, sertifikasi, artikel, FAQ, dan kontak. Susunannya mengikuti proses penjualan perusahaan.'],
        ['q' => 'Berapa lama proses pembuatan website company profile?', 'a' => 'Durasi bergantung pada jumlah halaman, kesiapan materi, revisi, dan fitur. Setelah brief, kami menyusun scope dan timeline yang jelas sebelum pengembangan dimulai.'],
    ];
    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Jasa Website Company Profile Profesional di Solo | Juki')
@section('meta_description', 'Jasa pembuatan website company profile profesional untuk perusahaan, manufaktur, vendor B2B, kontraktor, dan jasa profesional. Tampilkan kapabilitas dan proyek dengan lebih meyakinkan.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'Service',
        'name' => 'Jasa Pembuatan Website Company Profile Profesional',
        'serviceType' => 'Website company profile',
        'description' => 'Jasa pembuatan website company profile profesional untuk perusahaan, manufaktur, vendor B2B, kontraktor, dan jasa profesional.',
        'url' => $canonicalUrl, 'image' => $heroImage,
        'provider' => ['@type' => 'Person', 'name' => 'Tri Marzuki', 'url' => url('/'), 'telephone' => '+'.$waNumber],
        'areaServed' => 'Solo, Surakarta, dan Soloraya',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Jasa Website', 'item' => $mainUrl],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contoh Desain Website', 'item' => $galleryUrl],
            ['@type' => 'ListItem', 'position' => 3, 'name' => 'Website Company Profile', 'item' => $canonicalUrl],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    .cp-page { --cp-ink:#172033; --cp-blue:#31556f; --cp-copper:#c79a52; --cp-paper:#f5f4f0; --cp-line:#dfe2e4; --cp-muted:#66717d; color:var(--cp-ink); background:var(--cp-paper); font-family:'Inter',ui-sans-serif,system-ui,sans-serif; }
    .cp-page h1,.cp-page h2,.cp-page h3 { font-family:'Outfit','Plus Jakarta Sans',sans-serif; }
    .cp-container { width:min(1160px,calc(100% - 40px)); margin-inline:auto; }
    .cp-topbar { border-bottom:1px solid rgba(255,255,255,.14); color:#fff; background:var(--cp-ink); }
    .cp-topbar-inner { display:flex; justify-content:space-between; align-items:center; min-height:58px; gap:20px; }
    .cp-brand { color:#fff; font-size:.82rem; font-weight:800; letter-spacing:.08em; text-decoration:none; text-transform:uppercase; }
    .cp-toplink { color:#dce4eb; font-size:.78rem; text-decoration:none; }
    .cp-hero { color:#fff; background:var(--cp-ink); }
    .cp-hero-grid { display:grid; grid-template-columns:minmax(0,.92fr) minmax(380px,1.08fr); gap:70px; align-items:center; padding:86px 0 92px; }
    .cp-kicker { display:inline-flex; align-items:center; gap:10px; color:#e5c384; font-size:.72rem; font-weight:800; letter-spacing:.16em; text-transform:uppercase; }
    .cp-kicker:before { content:""; width:31px; height:1px; background:var(--cp-copper); }
    .cp-hero h1 { max-width:670px; margin:20px 0 20px; color:#fff; font-size:clamp(2.7rem,5vw,5.25rem); line-height:.98; letter-spacing:-.065em; }
    .cp-hero h1 em { color:#e5c384; font-style:normal; }
    .cp-hero-lead { max-width:600px; color:#d6dee7; font-size:1.1rem; line-height:1.75; }
    .cp-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:30px; }
    .cp-btn { display:inline-flex; align-items:center; justify-content:center; min-height:52px; padding:0 21px; border-radius:6px; font-size:.87rem; font-weight:800; text-decoration:none; transition:transform .2s ease,background .2s ease; }
    .cp-btn:hover { transform:translateY(-2px); }
    .cp-btn-primary { color:var(--cp-ink); background:var(--cp-copper); }
    .cp-btn-outline { color:#fff; border:1px solid rgba(255,255,255,.35); }
    .cp-hero-visual { position:relative; }
    .cp-hero-visual img { display:block; width:100%; border:1px solid rgba(229,195,132,.45); box-shadow:22px 24px 0 rgba(199,154,82,.22); }
    .cp-visual-caption { position:absolute; right:-18px; bottom:-24px; max-width:235px; padding:17px 19px; color:var(--cp-ink); background:#fff; box-shadow:0 18px 40px rgba(0,0,0,.26); }
    .cp-visual-caption strong { display:block; font-family:'Outfit',sans-serif; font-size:1.05rem; }
    .cp-visual-caption span { display:block; margin-top:5px; color:var(--cp-muted); font-size:.76rem; line-height:1.5; }
    .cp-trust { color:#fff; background:var(--cp-blue); }
    .cp-trust-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; padding:25px 0; }
    .cp-trust strong { display:block; font-size:.88rem; }
    .cp-trust span { display:block; margin-top:5px; color:#d5e2e9; font-size:.76rem; }
    .cp-section { padding:94px 0; }
    .cp-section-white { background:#fff; }
    .cp-section-head { max-width:740px; }
    .cp-section h2 { max-width:760px; margin:13px 0 17px; font-size:clamp(2rem,3.6vw,3.55rem); line-height:1.02; letter-spacing:-.055em; }
    .cp-section-lead { max-width:670px; color:var(--cp-muted); font-size:1.03rem; line-height:1.8; }
    .cp-problem-grid { display:grid; grid-template-columns:1.05fr .95fr; gap:80px; align-items:start; }
    .cp-problem-copy p { margin:0 0 20px; color:var(--cp-muted); line-height:1.8; }
    .cp-pain-list { border-top:1px solid var(--cp-line); }
    .cp-pain { display:grid; grid-template-columns:42px 1fr; gap:17px; padding:21px 0; border-bottom:1px solid var(--cp-line); }
    .cp-pain-number { color:var(--cp-copper); font-family:'Outfit',sans-serif; font-size:1.3rem; }
    .cp-pain h3 { margin:0 0 6px; font-size:1.05rem; }
    .cp-pain p { margin:0; color:var(--cp-muted); font-size:.88rem; line-height:1.65; }
    .cp-deliverables { display:grid; grid-template-columns:repeat(4,1fr); gap:16px; margin-top:35px; }
    .cp-deliverable { padding:23px 20px; border-top:3px solid var(--cp-blue); background:var(--cp-paper); }
    .cp-deliverable:nth-child(2) { border-color:var(--cp-copper); }
    .cp-deliverable:nth-child(3) { border-color:#1b806d; }
    .cp-deliverable:nth-child(4) { border-color:#6256a8; }
    .cp-deliverable h3 { margin:0 0 8px; font-size:1.03rem; }
    .cp-deliverable p { margin:0; color:var(--cp-muted); font-size:.84rem; line-height:1.65; }
    .cp-design-intro { display:flex; justify-content:space-between; align-items:end; gap:25px; }
    .cp-design-intro p { max-width:450px; margin:0; color:var(--cp-muted); line-height:1.7; }
    .cp-design-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:15px; margin-top:38px; }
    .cp-design { overflow:hidden; background:#fff; border:1px solid var(--cp-line); transition:transform .2s ease,box-shadow .2s ease; }
    .cp-design:hover { transform:translateY(-5px); box-shadow:0 16px 30px rgba(23,32,51,.13); }
    .cp-design-preview { position:relative; height:136px; padding:11px; background:var(--design-accent); }
    .cp-design-browser { height:100%; overflow:hidden; background:#fff; box-shadow:0 8px 16px rgba(0,0,0,.2); }
    .cp-design-browser-bar { height:13px; background:#eef2f5; }
    .cp-design-browser-bar:before { content:""; display:block; width:32px; height:4px; margin:5px 7px; background:#b8c2c8; border-radius:3px; }
    .cp-design-layout { display:grid; grid-template-columns:1fr 1.15fr; gap:7px; padding:10px; }
    .cp-design-copy i { display:block; width:82%; height:7px; margin-bottom:6px; background:var(--cp-ink); }
    .cp-design-copy i:nth-child(2) { width:60%; background:#b9c3c9; }
    .cp-design-copy b { display:block; width:38px; height:15px; margin-top:12px; background:var(--design-accent); }
    .cp-design-shape { min-height:61px; background:linear-gradient(135deg,var(--design-accent),#edf0ed); }
    .cp-design-lines { grid-column:span 2; display:grid; gap:4px; margin-top:1px; }
    .cp-design-lines i { display:block; height:4px; background:#dce2e3; }
    .cp-design-body { padding:15px; }
    .cp-design-body small { color:var(--design-accent); font-size:.66rem; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
    .cp-design-body h3 { margin:6px 0 6px; font-size:.96rem; line-height:1.15; }
    .cp-design-body p { min-height:44px; margin:0; color:var(--cp-muted); font-size:.72rem; line-height:1.45; }
    .cp-design-body a { display:inline-flex; margin-top:12px; color:var(--cp-ink); font-size:.72rem; font-weight:800; text-decoration:none; }
    .cp-design-body a:hover { color:var(--cp-blue); text-decoration:underline; text-underline-offset:4px; }
    .cp-process { display:grid; grid-template-columns:repeat(4,1fr); gap:0; margin-top:42px; border-top:1px solid var(--cp-line); }
    .cp-process-step { padding:25px 22px 0 0; border-right:1px solid var(--cp-line); }
    .cp-process-step:not(:first-child) { padding-left:22px; }
    .cp-process-step:last-child { border-right:0; }
    .cp-process-step span { color:var(--cp-copper); font-family:'Outfit',sans-serif; font-size:1.3rem; }
    .cp-process-step h3 { margin:12px 0 7px; font-size:1.05rem; }
    .cp-process-step p { margin:0; color:var(--cp-muted); font-size:.83rem; line-height:1.65; }
    .cp-faq { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:33px; }
    .cp-faq details { padding:20px; border:1px solid var(--cp-line); background:#fff; }
    .cp-faq summary { cursor:pointer; font-weight:800; line-height:1.45; }
    .cp-faq p { margin:12px 0 0; color:var(--cp-muted); line-height:1.7; }
    .cp-final { padding:87px 0; color:#fff; text-align:center; background:var(--cp-blue); }
    .cp-final h2 { max-width:740px; margin:12px auto 16px; color:#fff; font-size:clamp(2.1rem,4vw,3.7rem); line-height:1.02; letter-spacing:-.05em; }
    .cp-final p { max-width:600px; margin:0 auto; color:#e0ebf0; line-height:1.75; }
    @media (max-width:980px) { .cp-hero-grid { grid-template-columns:1fr .9fr; gap:35px; } .cp-design-grid { grid-template-columns:repeat(3,1fr); } .cp-deliverables { grid-template-columns:repeat(2,1fr); } }
    @media (max-width:700px) { .cp-container { width:min(100% - 28px,1160px); } .cp-toplink { display:none; } .cp-hero-grid,.cp-problem-grid { grid-template-columns:1fr; } .cp-hero-grid { padding:58px 0 70px; } .cp-hero h1 { font-size:clamp(2.55rem,12vw,4rem); } .cp-hero-visual { max-width:610px; margin-top:20px; } .cp-visual-caption { right:-5px; } .cp-trust-grid { grid-template-columns:repeat(2,1fr); } .cp-section { padding:65px 0; } .cp-problem-grid { gap:40px; } .cp-design-intro { display:block; } .cp-design-intro p { margin-top:15px; } .cp-design-grid { grid-template-columns:repeat(2,1fr); gap:11px; } .cp-design-preview { height:122px; } .cp-process { grid-template-columns:1fr 1fr; gap:25px 0; } .cp-process-step:nth-child(2) { border-right:0; } .cp-process-step:nth-child(3) { padding-left:0; } .cp-faq { grid-template-columns:1fr; } }
    @media (max-width:430px) { .cp-deliverables { grid-template-columns:1fr; } .cp-design-grid { grid-template-columns:1fr 1fr; } .cp-design-body p { min-height:0; } .cp-process { grid-template-columns:1fr; } .cp-process-step,.cp-process-step:not(:first-child) { padding:20px 0 0; border-right:0; border-top:1px solid var(--cp-line); } .cp-process-step:first-child { border-top:0; } }
    @media (prefers-reduced-motion:reduce) { .cp-btn,.cp-design { transition:none; } }
</style>
@endsection

@section('content')
<main class="cp-page">
    <div class="cp-topbar">
        <div class="cp-container cp-topbar-inner">
            <a class="cp-brand" href="{{ $mainUrl }}">Juki / Company Profile</a>
            <a class="cp-toplink" href="{{ $galleryUrl }}">Lihat semua contoh desain website →</a>
        </div>
    </div>

    <header class="cp-hero">
        <div class="cp-container cp-hero-grid">
            <div>
                <span class="cp-kicker">Website company profile · Solo & Indonesia</span>
                <h1>Make your company <em>easier to trust.</em></h1>
                <p class="cp-hero-lead">Website company profile profesional untuk menampilkan kapabilitas, layanan, proyek, dan tim perusahaan dengan cara yang meyakinkan sebelum calon klien mengajak meeting.</p>
                <div class="cp-actions">
                    <a class="cp-btn cp-btn-primary" href="{{ $whatsappUrl }}">Minta rancangan website Anda →</a>
                    <a class="cp-btn cp-btn-outline" href="#design-directions">Pilih arah desain</a>
                </div>
            </div>
            <div class="cp-hero-visual">
                <img src="{{ $heroImage }}" alt="Contoh desain website company profile profesional" width="1200" height="760" fetchpriority="high">
                <div class="cp-visual-caption"><strong>Designed for credibility.</strong><span>Struktur yang membantu calon klien memahami perusahaan sebelum percakapan pertama.</span></div>
            </div>
        </div>
    </header>

    <section class="cp-trust" aria-label="Cocok untuk jenis bisnis">
        <div class="cp-container cp-trust-grid">
            <div><strong>Perusahaan & holding</strong><span>Profil, unit bisnis, dan positioning</span></div>
            <div><strong>Vendor B2B</strong><span>Kapabilitas, sertifikasi, dan proyek</span></div>
            <div><strong>Manufaktur & industri</strong><span>Proses, kapasitas, dan keunggulan</span></div>
            <div><strong>Jasa profesional</strong><span>Keahlian, layanan, dan inquiry</span></div>
        </div>
    </section>

    <section class="cp-section cp-section-white">
        <div class="cp-container cp-problem-grid">
            <div class="cp-problem-copy">
                <span class="cp-kicker" style="color:var(--cp-blue)">The real problem</span>
                <h2>Calon klien sudah mencari Anda. Mereka hanya belum punya alasan untuk percaya.</h2>
                <p>Company profile yang hanya berisi sejarah perusahaan dan daftar layanan belum cukup untuk memenangkan kepercayaan. Pengunjung ingin melihat bukti: apa yang Anda kerjakan, siapa yang pernah bekerja sama, seberapa siap tim Anda, dan apa langkah berikutnya.</p>
                <p>Kami mengubah informasi perusahaan menjadi alur penjualan yang jelas—dengan bahasa yang tegas, visual yang berwibawa, dan halaman yang menjawab pertanyaan sebelum calon klien mengajukannya.</p>
            </div>
            <div class="cp-pain-list">
                <div class="cp-pain"><span class="cp-pain-number">01</span><div><h3>Profil terlihat seperti brosur lama</h3><p>Informasi ada, tetapi tidak menunjukkan mengapa perusahaan layak dipilih dibandingkan alternatif lain.</p></div></div>
                <div class="cp-pain"><span class="cp-pain-number">02</span><div><h3>Kapabilitas sulit dipahami</h3><p>Layanan, industri, proses, dan pengalaman tercampur sehingga calon klien harus menebak kecocokannya.</p></div></div>
                <div class="cp-pain"><span class="cp-pain-number">03</span><div><h3>Meeting dimulai dari nol</h3><p>Website belum menjawab pertanyaan dasar, sehingga tim harus mengulang penjelasan yang sama pada setiap inquiry.</p></div></div>
            </div>
        </div>
    </section>

    <section class="cp-section">
        <div class="cp-container">
            <div class="cp-section-head"><span class="cp-kicker" style="color:var(--cp-blue)">What we build</span><h2>Website yang bekerja sebelum sales berbicara.</h2><p class="cp-section-lead">Kami menyusun company profile sebagai pusat kepercayaan: satu tempat untuk memahami perusahaan, memeriksa bukti, menemukan layanan yang relevan, dan mengirim brief yang lebih berkualitas.</p></div>
            <div class="cp-deliverables">
                <article class="cp-deliverable"><h3>Positioning yang jelas</h3><p>Headline dan narasi yang menjelaskan perusahaan dalam bahasa yang dipahami calon klien.</p></article>
                <article class="cp-deliverable"><h3>Kapabilitas terstruktur</h3><p>Layanan, industri, proses, dan keunggulan disusun mengikuti cara orang membandingkan vendor.</p></article>
                <article class="cp-deliverable"><h3>Bukti yang meyakinkan</h3><p>Proyek, sertifikasi, partner, tim, dan studi kasus tampil sebagai bukti—bukan dekorasi.</p></article>
                <article class="cp-deliverable"><h3>CTA yang siap ditindak</h3><p>Calon klien tahu harus mengirim apa, menghubungi siapa, dan apa yang terjadi setelah inquiry.</p></article>
            </div>
        </div>
    </section>

    <section id="design-directions" class="cp-section cp-section-white">
        <div class="cp-container">
            <div class="cp-design-intro"><div><span class="cp-kicker" style="color:var(--cp-blue)">10 design directions</span><h2>Pilih karakter yang paling tepat untuk perusahaan Anda.</h2></div><p>Sepuluh arah desain ini bukan template kosong. Masing-masing memiliki prioritas visual, struktur konten, dan tipe bisnis yang berbeda.</p></div>
            <div class="cp-design-grid">
                @foreach($designs as $index => $design)
                    @php
                        $isArray = is_array($design);
                        $designName = $isArray ? $design['name'] : $design;
                        $designAudience = $isArray ? $design['audience'] : 'Company profile';
                        $designDescription = $isArray ? $design['description'] : 'Arah visual company profile yang dapat disesuaikan dengan kebutuhan bisnis.';
                        $designAccent = $isArray ? $design['accent'] : ['#c79a52','#31556f','#1b806d','#6256a8','#b86d43'][$index % 5];
                    @endphp
                    <article class="cp-design" style="--design-accent:{{ $designAccent }}">
                        <div class="cp-design-preview" aria-hidden="true"><div class="cp-design-browser"><div class="cp-design-browser-bar"></div><div class="cp-design-layout"><div class="cp-design-copy"><i></i><i></i><b></b></div><div class="cp-design-shape"></div><div class="cp-design-lines"><i></i><i></i></div></div></div></div>
                        <div class="cp-design-body">
                            <small>Direction {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} · {{ $designAudience }}</small>
                            <h3>{{ $designName }}</h3><p>{{ $designDescription }}</p>
                            @php($slugs = ['corporate-editorial', 'industrial-authority', 'b2b-capability', 'executive-minimal', 'modern-enterprise'])
                            @php($direction = $slugs[$index] ?? null)
                            @if($direction)
                                <a href="{{ url('/jasa/website/contoh-desain/company-profile/'.$direction) }}">Open this direction →</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cp-section">
        <div class="cp-container">
            <div class="cp-section-head"><span class="cp-kicker" style="color:var(--cp-blue)">How it works</span><h2>Dari brief perusahaan menjadi aset yang siap dipakai sales.</h2><p class="cp-section-lead">Prosesnya dibuat ringan: Anda membawa konteks bisnis, kami menyusun cara terbaik untuk menjelaskannya.</p></div>
            <div class="cp-process">
                <div class="cp-process-step"><span>01</span><h3>Discovery</h3><p>Kami memahami positioning, target klien, layanan, kompetitor, bukti, dan tujuan inquiry.</p></div>
                <div class="cp-process-step"><span>02</span><h3>Architecture</h3><p>Struktur halaman dan prioritas konten disusun agar pengunjung cepat menemukan jawaban.</p></div>
                <div class="cp-process-step"><span>03</span><h3>Design & build</h3><p>Visual, copy, responsive layout, CTA, SEO, dan integrasi dikembangkan sebagai satu sistem.</p></div>
                <div class="cp-process-step"><span>04</span><h3>Launch & grow</h3><p>Website diluncurkan dengan fondasi yang siap dikembangkan melalui studi kasus dan konten SEO.</p></div>
            </div>
        </div>
    </section>

    <section class="cp-section cp-section-white">
        <div class="cp-container"><div class="cp-section-head"><span class="cp-kicker" style="color:var(--cp-blue)">FAQ</span><h2>Pertanyaan sebelum membangun website company profile.</h2></div><div class="cp-faq">@foreach($faq as $item)<details><summary>{{ $item['q'] }}</summary><p>{{ $item['a'] }}</p></details>@endforeach</div></div>
    </section>

    <section class="cp-final"><div class="cp-container"><span class="cp-kicker">Your next meeting starts here</span><h2>Make the first impression do more work.</h2><p>Berikan calon klien alasan yang jelas untuk percaya, mengingat, dan menghubungi perusahaan Anda.</p><div class="cp-actions" style="justify-content:center"><a class="cp-btn cp-btn-primary" href="{{ $whatsappUrl }}">Diskusikan website company profile →</a><a class="cp-btn cp-btn-outline" href="{{ $mainUrl }}">Lihat layanan website</a></div></div></section>
</main>
<script>
document.querySelectorAll('.cp-pain,.cp-deliverable,.cp-design,.cp-process-step').forEach((element) => {
    element.style.opacity = '0'; element.style.transform = 'translateY(12px)';
    const reveal = () => { element.style.opacity = '1'; element.style.transform = 'translateY(0)'; element.style.transition = 'opacity .5s ease, transform .5s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .12 }).observe(element);
});
</script>
@endsection
