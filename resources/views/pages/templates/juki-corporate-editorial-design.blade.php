@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $siteName = SystemSetting::get('site_name', config('app.name', 'Juki'));
    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/corporate-editorial');
    $heroImage = asset('assets/website-designs/company-profile.svg');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Tri Marzuki, saya tertarik dengan desain website Corporate Editorial untuk company profile perusahaan saya.');
    $faq = [
        ['q' => 'Untuk perusahaan seperti apa Corporate Editorial cocok?', 'a' => 'Konsep ini cocok untuk perusahaan B2B, manufaktur, vendor, konsultan, kontraktor, distributor, dan bisnis profesional yang perlu menjelaskan kapabilitas melalui narasi serta bukti kerja.'],
        ['q' => 'Apakah desain ini bisa disesuaikan dengan brand perusahaan?', 'a' => 'Bisa. Struktur editorial dipertahankan, sedangkan warna, tipografi, foto, bahasa, dan komponen dapat disesuaikan dengan identitas perusahaan Anda.'],
        ['q' => 'Apakah Corporate Editorial sudah termasuk SEO?', 'a' => 'Konsepnya disiapkan untuk struktur SEO: halaman layanan, industri, studi kasus, metadata, internal link, schema, dan CTA inquiry dapat dikembangkan sesuai scope proyek.'],
    ];
    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Corporate Editorial — Contoh Desain Website Company Profile | Juki')
@section('meta_description', 'Corporate Editorial adalah konsep desain website company profile dengan narasi editorial, studi kasus, kapabilitas, dan CTA inquiry untuk perusahaan B2B.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Design 01 Corporate Editorial',
        'description' => 'Konsep desain website company profile Corporate Editorial untuk perusahaan B2B dan jasa profesional.',
        'url' => $canonicalUrl, 'image' => $heroImage,
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    body:has(.ced-page) > header.glass-nav { display:none; }
    body:has(.ced-page) > .glow-orb { display:none; }
    body:has(.ced-page) > footer { display:none; }
    .ced-page { --ced-ink:#19211d; --ced-moss:#506152; --ced-paper:#f1eee8; --ced-white:#fbfaf7; --ced-orange:#c45d35; --ced-line:#cdd0c8; color:var(--ced-ink); background:var(--ced-paper); font-family:'Inter',ui-sans-serif,system-ui,sans-serif; }
    .ced-page h1,.ced-page h2,.ced-page h3 { font-family:'Outfit','Inter',sans-serif; }
    .ced-container { width:min(1240px,calc(100% - 48px)); margin-inline:auto; }
    .ced-nav { position:sticky; top:0; z-index:20; border-bottom:1px solid var(--ced-line); background:rgba(241,238,232,.94); backdrop-filter:blur(14px); }
    .ced-nav-inner { display:flex; align-items:center; justify-content:space-between; min-height:74px; gap:30px; }
    .ced-logo { display:flex; align-items:center; gap:10px; color:var(--ced-ink); font-size:.8rem; font-weight:800; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; }
    .ced-logo-mark { width:25px; height:25px; display:grid; place-items:center; color:var(--ced-white); background:var(--ced-ink); font-family:Georgia,serif; font-size:.9rem; }
    .ced-menu { display:flex; align-items:center; gap:27px; }
    .ced-menu a { color:var(--ced-ink); font-size:.76rem; font-weight:700; text-decoration:none; }
    .ced-menu a:hover { color:var(--ced-orange); }
    .ced-nav-cta { padding:10px 14px; color:var(--ced-white)!important; background:var(--ced-ink); }
    .ced-hero { padding:76px 0 82px; border-bottom:1px solid var(--ced-line); background:var(--ced-paper); }
    .ced-hero-grid { display:grid; grid-template-columns:minmax(0,.9fr) minmax(420px,1.1fr); gap:70px; align-items:center; }
    .ced-index { display:flex; align-items:center; gap:14px; color:var(--ced-orange); font-size:.72rem; font-weight:800; letter-spacing:.16em; text-transform:uppercase; }
    .ced-index:after { content:""; width:50px; height:1px; background:var(--ced-orange); }
    .ced-hero h1 { max-width:650px; margin:20px 0 22px; font-size:clamp(3.2rem,6.6vw,7.1rem); line-height:.88; letter-spacing:-.075em; }
    .ced-hero-lead { max-width:550px; color:#55615a; font-size:1.08rem; line-height:1.75; }
    .ced-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:30px; }
    .ced-btn { display:inline-flex; align-items:center; justify-content:center; min-height:49px; padding:0 18px; border:1px solid var(--ced-ink); font-size:.78rem; font-weight:800; text-decoration:none; transition:transform .2s ease,background .2s ease; }
    .ced-btn:hover { transform:translateY(-2px); }
    .ced-btn-primary { color:var(--ced-white); background:var(--ced-ink); }
    .ced-btn-secondary { color:var(--ced-ink); background:transparent; }
    .ced-visual { position:relative; }
    .ced-visual img { display:block; width:100%; border:1px solid var(--ced-ink); filter:saturate(.8); animation:ced-reveal .9s cubic-bezier(.16,1,.3,1) both; }
    .ced-visual-note { position:absolute; left:-20px; bottom:-25px; width:180px; padding:16px; color:var(--ced-white); background:var(--ced-orange); }
    .ced-visual-note b { display:block; font-family:'Outfit',sans-serif; font-size:1.25rem; }
    .ced-visual-note span { display:block; margin-top:4px; font-size:.7rem; line-height:1.45; }
    .ced-meta { display:grid; grid-template-columns:repeat(4,1fr); border-bottom:1px solid var(--ced-line); background:var(--ced-white); }
    .ced-meta-item { padding:20px 24px; border-right:1px solid var(--ced-line); }
    .ced-meta-item:last-child { border:0; }
    .ced-meta-item small { display:block; margin-bottom:6px; color:#7a847d; font-size:.65rem; font-weight:800; letter-spacing:.13em; text-transform:uppercase; }
    .ced-meta-item strong { font-size:.84rem; }
    .ced-section { padding:105px 0; }
    .ced-section-white { background:var(--ced-white); }
    .ced-section-grid { display:grid; grid-template-columns:.7fr 1.3fr; gap:80px; align-items:start; }
    .ced-section-label { color:var(--ced-orange); font-size:.7rem; font-weight:800; letter-spacing:.15em; text-transform:uppercase; }
    .ced-section h2 { max-width:650px; margin:12px 0 17px; font-size:clamp(2.2rem,4.3vw,4.5rem); line-height:.95; letter-spacing:-.06em; }
    .ced-section-copy { color:#59645d; font-size:1.04rem; line-height:1.8; }
    .ced-section-copy p { margin:0 0 20px; }
    .ced-pullquote { margin:0; padding:25px 0 25px 27px; border-left:3px solid var(--ced-orange); color:var(--ced-ink); font-family:Georgia,serif; font-size:1.45rem; line-height:1.35; }
    .ced-cap-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:18px; margin-top:45px; }
    .ced-cap { padding:24px 0 0; border-top:1px solid var(--ced-ink); }
    .ced-cap-icon { width:28px; height:28px; margin-bottom:18px; color:var(--ced-orange); fill:none; stroke:currentColor; stroke-width:1.5; stroke-linecap:round; stroke-linejoin:round; }
    .ced-cap span { color:var(--ced-orange); font-family:Georgia,serif; font-size:1.4rem; }
    .ced-cap h3 { margin:15px 0 8px; font-size:1.18rem; }
    .ced-cap p { margin:0; color:#66716a; font-size:.86rem; line-height:1.7; }
    .ced-case { display:grid; grid-template-columns:1.08fr .92fr; gap:50px; align-items:stretch; margin-top:42px; }
    .ced-case-frame { min-height:360px; padding:24px; background:var(--ced-ink); }
    .ced-case-window { height:100%; padding:20px; background:#dedbd2; }
    .ced-case-window-top { display:flex; justify-content:space-between; border-bottom:1px solid #9ba198; padding-bottom:14px; font-size:.62rem; font-weight:800; letter-spacing:.1em; text-transform:uppercase; }
    .ced-case-window h3 { max-width:400px; margin:48px 0 35px; font-size:2.5rem; line-height:.95; letter-spacing:-.06em; }
    .ced-case-window-lines { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .ced-case-window-lines div { height:82px; background:var(--ced-orange); }
    .ced-case-window-lines div:last-child { background:var(--ced-moss); }
    .ced-case-copy { align-self:center; }
    .ced-case-copy h3 { margin:0 0 13px; font-size:1.6rem; }
    .ced-case-copy p { margin:0 0 20px; color:#59645d; line-height:1.75; }
    .ced-list { margin:0; padding:0; list-style:none; border-top:1px solid var(--ced-line); }
    .ced-list li { padding:13px 0; border-bottom:1px solid var(--ced-line); font-size:.84rem; }
    .ced-list li:before { content:"↗"; margin-right:10px; color:var(--ced-orange); font-weight:800; }
    .ced-process { display:grid; grid-template-columns:repeat(4,1fr); gap:0; margin-top:50px; border-top:1px solid var(--ced-ink); }
    .ced-process-item { padding:22px 20px 0 0; border-right:1px solid var(--ced-line); }
    .ced-process-item:not(:first-child) { padding-left:20px; }
    .ced-process-item:last-child { border:0; }
    .ced-process-item span { color:var(--ced-orange); font-family:Georgia,serif; font-size:1.4rem; }
    .ced-process-item h3 { margin:14px 0 8px; font-size:1rem; }
    .ced-process-item p { margin:0; color:#66716a; font-size:.8rem; line-height:1.65; }
    .ced-faq { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:35px; }
    .ced-faq details { padding:20px; border:1px solid var(--ced-line); background:var(--ced-white); }
    .ced-faq summary { cursor:pointer; font-weight:800; line-height:1.4; }
    .ced-faq p { margin:12px 0 0; color:#66716a; line-height:1.7; }
    .ced-final { padding:110px 0; color:var(--ced-white); text-align:center; background:var(--ced-orange); }
    .ced-final h2 { max-width:780px; margin:12px auto 15px; color:#fff; font-size:clamp(2.7rem,5vw,5.5rem); line-height:.9; letter-spacing:-.07em; }
    .ced-final p { max-width:540px; margin:0 auto; color:#fff1e9; line-height:1.7; }
    .ced-final .ced-btn-primary { color:var(--ced-ink); border-color:var(--ced-white); background:var(--ced-white); }
    .ced-final .ced-btn-secondary { color:#fff; border-color:rgba(255,255,255,.6); }
    .ced-footer { color:#d8ddd5; background:var(--ced-ink); }
    .ced-footer-main { display:grid; grid-template-columns:1.2fr .8fr .8fr; gap:60px; padding:58px 0 48px; }
    .ced-footer-brand { color:#fff; font-family:'Outfit',sans-serif; font-size:1.3rem; font-weight:700; }
    .ced-footer p { max-width:340px; margin:13px 0 0; color:#aeb8ae; font-size:.82rem; line-height:1.7; }
    .ced-footer h3 { margin:0 0 15px; color:#fff; font-size:.75rem; letter-spacing:.12em; text-transform:uppercase; }
    .ced-footer a { display:block; margin:0 0 10px; color:#c4cec4; font-size:.8rem; text-decoration:none; }
    .ced-footer a:hover { color:#e4a06e; }
    .ced-footer-bottom { padding:17px 0; border-top:1px solid rgba(255,255,255,.12); color:#8e9a90; font-size:.7rem; }
    @keyframes ced-reveal { from { opacity:0; transform:translateY(22px) scale(.985); } to { opacity:1; transform:translateY(0) scale(1); } }
    @media (max-width:900px) { .ced-hero-grid { grid-template-columns:1fr; gap:50px; } .ced-hero h1 { max-width:720px; } .ced-visual { max-width:720px; } .ced-section-grid { grid-template-columns:1fr; gap:30px; } .ced-case { grid-template-columns:1fr; } }
    @media (max-width:680px) { .ced-container { width:min(100% - 28px,1240px); } .ced-menu { gap:13px; } .ced-menu a:not(.ced-nav-cta) { display:none; } .ced-hero { padding:55px 0 65px; } .ced-hero h1 { font-size:clamp(3rem,15vw,5rem); } .ced-meta { grid-template-columns:repeat(2,1fr); } .ced-meta-item:nth-child(2) { border-right:0; } .ced-meta-item:nth-child(-n+2) { border-bottom:1px solid var(--ced-line); } .ced-section { padding:70px 0; } .ced-cap-grid,.ced-faq { grid-template-columns:1fr; } .ced-process { grid-template-columns:1fr 1fr; gap:20px 0; } .ced-process-item:nth-child(2) { border-right:0; } .ced-process-item:nth-child(3) { padding-left:0; } .ced-process-item { padding-top:20px; } .ced-process-item:nth-child(n+3) { border-top:1px solid var(--ced-line); } .ced-footer-main { grid-template-columns:1fr 1fr; gap:32px; } .ced-footer-main > div:first-child { grid-column:span 2; } }
    @media (max-width:430px) { .ced-footer-main { grid-template-columns:1fr; } .ced-footer-main > div:first-child { grid-column:auto; } }
    @media (prefers-reduced-motion:reduce) { .ced-btn,.ced-visual img { transition:none; animation:none; } }
</style>
@endsection

@section('content')
<main class="ced-page">
    <nav class="ced-nav" aria-label="Corporate Editorial navigation">
        <div class="ced-container ced-nav-inner">
            <a class="ced-logo" href="{{ $canonicalUrl }}"><span class="ced-logo-mark">C</span> Corporate Editorial</a>
            <div class="ced-menu"><a href="#approach">Approach</a><a href="#capabilities">Capabilities</a><a href="#process">Process</a><a href="#faq">FAQ</a><a class="ced-nav-cta" href="{{ $whatsappUrl }}">Start a conversation</a></div>
        </div>
    </nav>

    <header class="ced-hero">
        <div class="ced-container ced-hero-grid">
            <div>
                <span class="ced-index">Design 01 / Company Profile</span>
                <h1>Corporate, with a point of view.</h1>
                <p class="ced-hero-lead">A company profile website that turns expertise into confidence. Built for businesses that want their next client to understand the value before the first meeting.</p>
                <div class="ced-actions"><a class="ced-btn ced-btn-primary" href="{{ $whatsappUrl }}">Build this direction →</a><a class="ced-btn ced-btn-secondary" href="#approach">Explore the approach</a></div>
            </div>
            <div class="ced-visual"><img src="{{ $heroImage }}" alt="Corporate Editorial website design direction" width="1200" height="760"><div class="ced-visual-note"><b>Editorial clarity.</b><span>Less brochure. More conviction.</span></div></div>
        </div>
    </header>

    <div class="ced-meta"><div class="ced-container" style="display:contents"><div class="ced-meta-item"><small>Best for</small><strong>Corporate & B2B</strong></div><div class="ced-meta-item"><small>Visual language</small><strong>Editorial / precise</strong></div><div class="ced-meta-item"><small>Primary goal</small><strong>Earn the next meeting</strong></div><div class="ced-meta-item"><small>Core proof</small><strong>Cases & capability</strong></div></div></div>

    <section id="approach" class="ced-section ced-section-white"><div class="ced-container ced-section-grid"><div><span class="ced-section-label">The approach</span><h2>Make expertise feel tangible.</h2></div><div class="ced-section-copy"><p>Corporate websites often say the right things in the wrong order. They lead with a long history, list every service, then leave visitors to work out why the company is the right choice.</p><p>Corporate Editorial takes a different route. It begins with the business problem, uses a clear point of view, and gives every capability a place in the story. The result is a website that feels considered—without becoming cold or complicated.</p><blockquote class="ced-pullquote">“The best corporate website does not explain everything. It makes the right things impossible to miss.”</blockquote></div></div></section>

    <section id="capabilities" class="ced-section"><div class="ced-container"><span class="ced-section-label">The system</span><h2>Every section earns its place.</h2><div class="ced-cap-grid"><article class="ced-cap"><svg class="ced-cap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19h16M6 19V5l6-3 6 3v14M9 8h1m4 0h1m-6 4h1m4 0h1"/></svg><span>01</span><h3>Clear positioning</h3><p>A direct opening statement that tells visitors what the company does and why it matters.</p></article><article class="ced-cap"><svg class="ced-cap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM8 9h8M8 13h5"/></svg><span>02</span><h3>Capability stories</h3><p>Services are presented through the problems they solve, not through disconnected labels.</p></article><article class="ced-cap"><svg class="ced-cap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 18 9 12l4 3 7-9M4 21h16"/></svg><span>03</span><h3>Proof with context</h3><p>Projects, partners, credentials, and results become evidence that supports the story.</p></article><article class="ced-cap"><svg class="ced-cap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15m-5-5 5 5-5 5M4 5v14"/></svg><span>04</span><h3>Confident inquiry</h3><p>A precise CTA makes it easy for the right prospect to start a useful conversation.</p></article><article class="ced-cap"><svg class="ced-cap-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg><span>05</span><h3>Search-ready structure</h3><p>Service, industry, case study, and insight pages create a foundation for organic discovery.</p></article><article class="ced-cap"><svg class="ced-cap-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 17h16M6 13l3-3 3 2 6-6M6 21h12"/></svg><span>06</span><h3>Built to evolve</h3><p>The editorial system can grow as the company adds projects, people, and new capabilities.</p></article></div></div></section>

    <section class="ced-section ced-section-white"><div class="ced-container"><span class="ced-section-label">A closer look</span><h2>Designed to support the conversation after the click.</h2><div class="ced-case"><div class="ced-case-frame"><div class="ced-case-window"><div class="ced-case-window-top"><span>Capabilities / 01</span><span>Juki direction</span></div><h3>Complex work, made clear.</h3><div class="ced-case-window-lines"><div></div><div></div></div></div></div><div class="ced-case-copy"><h3>From “What do you do?” to “Let’s discuss the project.”</h3><p>The page is structured to answer the questions a serious prospect brings to the first visit: Are they experienced? Do they understand our industry? Can they handle our scope? What should we send them?</p><ul class="ced-list"><li>Company story without the corporate fog</li><li>Capabilities connected to real business needs</li><li>Projects presented as evidence, not decoration</li><li>Inquiry path with the right context</li></ul></div></div></div></section>

    <section id="process" class="ced-section"><div class="ced-container"><span class="ced-section-label">The process</span><h2>A sharper brief. A stronger website.</h2><div class="ced-process"><div class="ced-process-item"><span>01</span><h3>Listen</h3><p>We learn the company, audience, sales cycle, and proof that actually matters.</p></div><div class="ced-process-item"><span>02</span><h3>Frame</h3><p>We turn raw information into a clear narrative and page architecture.</p></div><div class="ced-process-item"><span>03</span><h3>Compose</h3><p>We design the visual system, write the content, and build the responsive experience.</p></div><div class="ced-process-item"><span>04</span><h3>Refine</h3><p>We review the details, improve the path to inquiry, and prepare the launch.</p></div></div></div></section>

    <section id="faq" class="ced-section ced-section-white"><div class="ced-container"><span class="ced-section-label">Questions</span><h2>Before we make it yours.</h2><div class="ced-faq">@foreach($faq as $item)<details><summary>{{ $item['q'] }}</summary><p>{{ $item['a'] }}</p></details>@endforeach</div></div></section>

    <section class="ced-final"><div class="ced-container"><span class="ced-section-label" style="color:#fff1e9">Your next chapter</span><h2>Give your company a better first impression.</h2><p>Tell us what your company does, who you want to reach, and what you need the website to achieve.</p><div class="ced-actions" style="justify-content:center"><a class="ced-btn ced-btn-primary" href="{{ $whatsappUrl }}">Start with a company profile brief →</a><a class="ced-btn ced-btn-secondary" href="{{ $categoryUrl }}">See all company profile directions</a></div></div></section>

    <footer class="ced-footer">
        <div class="ced-container ced-footer-main">
            <div><div class="ced-footer-brand">Corporate Editorial</div><p>A design direction for companies that want their website to communicate capability, credibility, and a clear next step.</p></div>
            <div><h3>Explore</h3><a href="#approach">Approach</a><a href="#capabilities">Capabilities</a><a href="#process">Process</a><a href="#faq">FAQ</a></div>
            <div><h3>Continue</h3><a href="{{ $categoryUrl }}">Company profile directions</a><a href="{{ $galleryUrl }}">All design examples</a><a href="{{ $mainUrl }}">Website services</a><a href="{{ $whatsappUrl }}">Start a conversation</a></div>
        </div>
        <div class="ced-container ced-footer-bottom">Design 01 / Corporate Editorial · Company profile website direction</div>
    </footer>
</main>
<script>
document.querySelectorAll('.ced-cap,.ced-case,.ced-process-item,.ced-faq details').forEach((element) => {
    element.style.opacity = '0'; element.style.transform = 'translateY(14px)';
    const reveal = () => { element.style.opacity = '1'; element.style.transform = 'translateY(0)'; element.style.transition = 'opacity .55s ease, transform .55s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .12 }).observe(element);
});
</script>
@endsection
