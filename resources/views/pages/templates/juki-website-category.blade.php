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

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'Service', 'name' => $data['title'],
        'serviceType' => $data['title'], 'description' => $data['meta_description'], 'url' => $canonicalUrl,
        'provider' => ['@type' => 'Person', 'name' => 'Tri Marzuki', 'url' => url('/'), 'telephone' => '+'.$waNumber],
        'areaServed' => 'Solo, Surakarta, dan Soloraya',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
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
    .jwc-benefits { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-top:30px; }
    .jwc-benefit { padding:22px; border:1px solid var(--line); border-radius:15px; background:#fff; box-shadow:0 8px 22px rgba(21,37,63,.05); }
    .jwc-benefit svg { width:22px; height:22px; margin-bottom:16px; color:var(--accent); fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
    .jwc-benefit strong { display:block; line-height:1.4; }
    .jwc-split { display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:start; }
    .jwc-scroll { display:grid; gap:15px; }
    .jwc-card { padding:27px; border:1px solid var(--line); border-radius:17px; background:#fff; box-shadow:0 10px 28px rgba(21,37,63,.06); }
    .jwc-card h3 { margin:0 0 9px; font-size:1.3rem; }
    .jwc-card p { margin:0; color:var(--muted); line-height:1.75; }
    .jwc-offer { position:sticky; top:24px; padding:30px; border-radius:20px; color:#fff; background:var(--ink); box-shadow:0 22px 48px rgba(21,37,63,.2); }
    .jwc-offer h3 { margin:12px 0 8px; color:#fff; font-size:1.6rem; }
    .jwc-offer p { color:#d5dce6; line-height:1.7; }
    .jwc-check { display:flex; gap:9px; align-items:flex-start; margin-top:13px; color:#e4e9f0; font-size:.86rem; line-height:1.5; }
    .jwc-check svg { flex:0 0 auto; width:17px; height:17px; color:#e8c982; fill:none; stroke:currentColor; stroke-width:2; }
    .jwc-faq { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:28px; }
    .jwc-faq details { padding:19px 20px; border:1px solid var(--line); border-radius:13px; background:#fff; }
    .jwc-faq summary { cursor:pointer; font-weight:800; line-height:1.45; }
    .jwc-faq p { margin:12px 0 0; color:var(--muted); line-height:1.7; }
    .jwc-bottom { padding:70px 0; color:#fff; text-align:center; background:var(--ink); }
    .jwc-bottom h2 { margin:10px auto 14px; font-size:clamp(1.8rem,3vw,2.7rem); }
    .jwc-bottom p { max-width:650px; margin:0 auto; color:#cbd5e1; line-height:1.7; }
    @keyframes jwc-float { 0%,100% { transform:translateY(0) rotate(0); } 50% { transform:translateY(-8px) rotate(2deg); } }
    @media (max-width:800px) { .jwc-hero-grid,.jwc-split { grid-template-columns:1fr; } .jwc-visual { min-height:250px; } .jwc-proof-grid,.jwc-benefits { grid-template-columns:repeat(2,1fr); } .jwc-offer { position:static; } }
    @media (max-width:600px) { .jwc-container { width:min(100% - 24px,1180px); } .jwc-hero-grid { padding:48px 0 54px; } .jwc h1 { font-size:clamp(2rem,11vw,3rem); } .jwc-proof-grid,.jwc-benefits,.jwc-faq { grid-template-columns:1fr; } .jwc-section { padding:56px 0; } .jwc-note { right:-4px; } }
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
        <div class="jwc-container jwc-split">
            <div class="jwc-scroll">
                @foreach($data['sections'] as $section)
                    <article class="jwc-card"><h3>{{ $section['title'] }}</h3><p>{{ $section['text'] }}</p></article>
                @endforeach
            </div>
            <aside class="jwc-offer" aria-label="Konsultasi website">
                <span class="jwc-eyebrow">Langkah berikutnya</span>
                <h3>Jadikan konsep ini website yang bekerja.</h3>
                <p>Ceritakan bisnis, target pelanggan, dan kebutuhan Anda. Kami bantu memetakan scope yang masuk akal sebelum masuk ke desain dan pengembangan.</p>
                <div class="jwc-check"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg><span>Visual mengikuti tone Juki: navy, gold, cream, dan editorial.</span></div>
                <div class="jwc-check"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg><span>Struktur responsive, SEO-ready, dan CTA jelas.</span></div>
                <div class="jwc-actions"><a class="jwc-btn jwc-btn-primary" href="{{ $whatsappUrl }}">Mulai konsultasi →</a><a class="jwc-btn jwc-btn-ghost" href="{{ $mainUrl }}">Lihat layanan utama</a></div>
            </aside>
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
document.querySelectorAll('.jwc-card,.jwc-benefit').forEach((element) => {
    element.style.opacity = '0'; element.style.transform = 'translateY(12px)';
    const reveal = () => { element.style.opacity = '1'; element.style.transform = 'translateY(0)'; element.style.transition = 'opacity .55s ease, transform .55s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .12 }).observe(element);
});
</script>
@endsection
