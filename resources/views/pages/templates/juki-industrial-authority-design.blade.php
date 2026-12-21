@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/industrial-authority');
    $heroImage = asset('assets/website-designs/industrial-authority.svg');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Tri Marzuki, saya tertarik dengan desain Industrial Authority untuk website company profile industri atau manufaktur.');
    $faq = [
        ['q' => 'Apa yang membedakan Industrial Authority dari Corporate Editorial?', 'a' => 'Corporate Editorial menekankan narasi dan studi kasus. Industrial Authority lebih teknis, modular, dan berorientasi pada kapasitas, spesifikasi, area layanan, sertifikasi, serta quotation B2B.'],
        ['q' => 'Untuk bisnis apa desain ini cocok?', 'a' => 'Cocok untuk manufaktur, engineering, kontraktor, supplier, distributor, energi, logistik, dan vendor yang perlu terlihat siap menangani pekerjaan serius.'],
        ['q' => 'Apakah desain ini bisa menampilkan data teknis?', 'a' => 'Bisa. Kapasitas, spesifikasi, proses kerja, standar mutu, sertifikasi, area layanan, dan katalog dapat ditampilkan dalam struktur yang mudah dipindai.'],
    ];
    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Industrial Authority — Contoh Website Company Profile Industri | Juki')
@section('meta_description', 'Industrial Authority adalah konsep website company profile untuk manufaktur, industri, vendor B2B, dan kontraktor dengan struktur teknis serta CTA quotation.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Design 02 Industrial Authority',
        'description' => 'Konsep desain website company profile industrial untuk manufaktur, vendor B2B, engineering, dan kontraktor.',
        'url' => $canonicalUrl, 'image' => $heroImage,
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap');
    body:has(.ia-page) > header.glass-nav,body:has(.ia-page) > footer,body:has(.ia-page) > .glow-orb { display:none; }
    .ia-page { --ia-navy:#0f172a; --ia-blue:#0369a1; --ia-cyan:#38bdf8; --ia-paper:#f8fafc; --ia-slate:#334155; --ia-line:#dbe3ea; color:var(--ia-navy); background:var(--ia-paper); font-family:'Source Sans 3','Inter',sans-serif; }
    .ia-page h1,.ia-page h2,.ia-page h3,.ia-page strong { font-family:'Lexend','Inter',sans-serif; }
    .ia-container { width:min(1240px,calc(100% - 48px)); margin-inline:auto; }
    .ia-nav { position:sticky; top:0; z-index:30; color:#fff; background:var(--ia-navy); border-bottom:1px solid rgba(125,211,252,.22); }
    .ia-nav-inner { display:flex; justify-content:space-between; align-items:center; min-height:72px; gap:30px; }
    .ia-logo { display:flex; align-items:center; gap:11px; color:#fff; font-family:'Lexend',sans-serif; font-size:.78rem; font-weight:700; letter-spacing:.06em; text-decoration:none; text-transform:uppercase; }
    .ia-logo-mark { width:30px; height:30px; display:grid; place-items:center; color:#fff; background:var(--ia-blue); font-size:.72rem; }
    .ia-menu { display:flex; align-items:center; gap:28px; }
    .ia-menu a { color:#cbd5e1; font-size:.78rem; font-weight:600; text-decoration:none; }
    .ia-menu a:hover { color:var(--ia-cyan); }
    .ia-menu .ia-nav-cta { padding:11px 15px; color:#fff; background:var(--ia-blue); }
    .ia-hero { position:relative; overflow:hidden; color:#fff; background:var(--ia-navy); }
    .ia-hero:before { content:""; position:absolute; inset:0; opacity:.16; background-image:linear-gradient(rgba(56,189,248,.35) 1px,transparent 1px),linear-gradient(90deg,rgba(56,189,248,.35) 1px,transparent 1px); background-size:48px 48px; mask-image:linear-gradient(90deg,#000,transparent 78%); }
    .ia-hero-grid { position:relative; z-index:1; display:grid; grid-template-columns:minmax(0,.9fr) minmax(430px,1.1fr); gap:65px; align-items:center; padding:88px 0 105px; }
    .ia-code { display:flex; gap:10px; align-items:center; color:var(--ia-cyan); font-family:'Source Sans 3',sans-serif; font-size:.75rem; font-weight:700; letter-spacing:.14em; text-transform:uppercase; }
    .ia-code i { display:block; width:34px; height:2px; background:var(--ia-cyan); }
    .ia-hero h1 { max-width:650px; margin:22px 0 22px; color:#fff; font-size:clamp(3rem,6.5vw,6.5rem); line-height:.9; letter-spacing:-.075em; }
    .ia-hero h1 em { color:var(--ia-cyan); font-style:normal; }
    .ia-lead { max-width:570px; color:#cbd5e1; font-size:1.1rem; line-height:1.7; }
    .ia-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:30px; }
    .ia-btn { display:inline-flex; align-items:center; justify-content:center; min-height:50px; padding:0 19px; border:1px solid var(--ia-cyan); font-size:.79rem; font-weight:700; text-decoration:none; transition:transform .2s ease,background .2s ease; }
    .ia-btn:hover { transform:translateY(-2px); }
    .ia-btn-primary { color:#fff; background:var(--ia-blue); border-color:var(--ia-blue); }
    .ia-btn-secondary { color:#dbeafe; background:transparent; }
    .ia-hero-visual { position:relative; }
    .ia-hero-visual img { display:block; width:100%; border:1px solid rgba(125,211,252,.45); box-shadow:17px 17px 0 var(--ia-blue); animation:ia-enter .8s cubic-bezier(.16,1,.3,1) both; }
    .ia-status { position:absolute; right:-16px; top:24px; display:flex; align-items:center; gap:8px; padding:10px 13px; color:#d1fae5; background:#14532d; font-size:.7rem; font-weight:700; }
    .ia-status i { width:7px; height:7px; border-radius:50%; background:#4ade80; box-shadow:0 0 0 4px rgba(74,222,128,.16); }
    .ia-metrics { display:grid; grid-template-columns:repeat(4,1fr); color:#fff; background:var(--ia-blue); }
    .ia-metric { padding:23px 25px; border-right:1px solid rgba(255,255,255,.18); }
    .ia-metric:last-child { border:0; }
    .ia-metric strong { display:block; font-size:1rem; }
    .ia-metric span { display:block; margin-top:4px; color:#dbeafe; font-size:.76rem; }
    .ia-section { padding:100px 0; }
    .ia-white { background:#fff; }
    .ia-label { color:var(--ia-blue); font-size:.7rem; font-weight:800; letter-spacing:.15em; text-transform:uppercase; }
    .ia-section h2 { max-width:760px; margin:12px 0 17px; font-size:clamp(2rem,4.2vw,4rem); line-height:.96; letter-spacing:-.065em; }
    .ia-section-lead { max-width:650px; color:#526176; font-size:1.05rem; line-height:1.75; }
    .ia-bento { display:grid; grid-template-columns:1.15fr .85fr .85fr; grid-template-rows:1fr 1fr; gap:15px; margin-top:43px; }
    .ia-bento-item { position:relative; min-height:180px; padding:24px; overflow:hidden; background:#e8f1f6; }
    .ia-bento-item:first-child { grid-row:span 2; color:#fff; background:var(--ia-navy); }
    .ia-bento-item:nth-child(2) { background:#dbeafe; }
    .ia-bento-item:nth-child(3) { background:#e2e8f0; }
    .ia-bento-item:nth-child(4) { color:#fff; background:var(--ia-blue); }
    .ia-bento-item:nth-child(5) { background:#f1f5f9; }
    .ia-bento-icon { width:29px; height:29px; margin-bottom:26px; fill:none; stroke:currentColor; stroke-width:1.5; stroke-linecap:round; stroke-linejoin:round; }
    .ia-bento-item h3 { margin:0 0 7px; font-size:1.05rem; }
    .ia-bento-item p { max-width:300px; margin:0; color:#526176; font-size:.84rem; line-height:1.6; }
    .ia-bento-item:first-child p,.ia-bento-item:nth-child(4) p { color:#dbeafe; }
    .ia-bento-value { position:absolute; right:20px; top:17px; color:var(--ia-cyan); font-family:'Lexend',sans-serif; font-size:2.2rem; font-weight:700; }
    .ia-proof-grid { display:grid; grid-template-columns:.9fr 1.1fr; gap:70px; align-items:center; }
    .ia-proof-copy p { color:#526176; line-height:1.75; }
    .ia-tech-frame { padding:25px; color:#fff; background:var(--ia-navy); }
    .ia-tech-head { display:flex; justify-content:space-between; align-items:center; padding-bottom:16px; border-bottom:1px solid rgba(125,211,252,.3); color:#7dd3fc; font-size:.65rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; }
    .ia-tech-row { display:grid; grid-template-columns:1fr 1fr; gap:14px; padding:19px 0; border-bottom:1px solid rgba(255,255,255,.12); }
    .ia-tech-row strong { color:#fff; font-size:.88rem; }
    .ia-tech-row span { color:#94a3b8; font-size:.78rem; text-align:right; }
    .ia-tech-bar { height:8px; margin-top:19px; background:linear-gradient(90deg,var(--ia-cyan) 0 76%,#334155 76%); }
    .ia-case-grid { display:grid; grid-template-columns:1.05fr .95fr; gap:45px; margin-top:42px; }
    .ia-case-visual { min-height:370px; padding:22px; background:#cbd5e1; }
    .ia-case-panel { height:100%; padding:23px; background:#fff; }
    .ia-case-panel-top { display:flex; justify-content:space-between; padding-bottom:16px; border-bottom:2px solid var(--ia-navy); font-size:.65rem; font-weight:700; letter-spacing:.1em; }
    .ia-case-panel h3 { max-width:420px; margin:45px 0 35px; font-size:2.6rem; line-height:.92; letter-spacing:-.07em; }
    .ia-case-charts { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .ia-chart { height:100px; padding:12px; background:var(--ia-navy); }
    .ia-chart svg { width:100%; height:100%; fill:none; stroke:var(--ia-cyan); stroke-width:3; }
    .ia-case-copy { align-self:center; }
    .ia-case-copy h3 { margin:0 0 13px; font-size:1.55rem; }
    .ia-case-copy p { color:#526176; line-height:1.75; }
    .ia-list { margin:24px 0 0; padding:0; list-style:none; border-top:1px solid var(--ia-line); }
    .ia-list li { padding:14px 0; border-bottom:1px solid var(--ia-line); font-size:.85rem; }
    .ia-list li:before { content:"+"; margin-right:12px; color:var(--ia-blue); font-size:1.1rem; font-weight:800; }
    .ia-process { display:grid; grid-template-columns:repeat(4,1fr); gap:0; margin-top:45px; border-top:2px solid var(--ia-navy); }
    .ia-process-item { padding:22px 20px 0 0; border-right:1px solid var(--ia-line); }
    .ia-process-item:not(:first-child) { padding-left:20px; }
    .ia-process-item:last-child { border:0; }
    .ia-process-item span { color:var(--ia-blue); font-family:'Lexend',sans-serif; font-size:1.25rem; }
    .ia-process-item h3 { margin:14px 0 7px; font-size:1rem; }
    .ia-process-item p { margin:0; color:#526176; font-size:.82rem; line-height:1.65; }
    .ia-faq { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-top:35px; }
    .ia-faq details { padding:20px; border:1px solid var(--ia-line); background:#fff; }
    .ia-faq summary { cursor:pointer; font-weight:700; line-height:1.45; }
    .ia-faq p { margin:12px 0 0; color:#526176; line-height:1.7; }
    .ia-final { padding:100px 0; color:#fff; background:var(--ia-navy); }
    .ia-final h2 { max-width:760px; margin:13px 0 16px; color:#fff; font-size:clamp(2.4rem,5vw,5.2rem); line-height:.9; letter-spacing:-.07em; }
    .ia-final p { max-width:570px; color:#cbd5e1; line-height:1.75; }
    .ia-footer { color:#cbd5e1; background:#020617; }
    .ia-footer-main { display:grid; grid-template-columns:1.3fr .7fr .7fr; gap:55px; padding:58px 0 46px; }
    .ia-footer strong { color:#fff; font-family:'Lexend',sans-serif; font-size:1.05rem; }
    .ia-footer p { max-width:340px; color:#94a3b8; font-size:.8rem; line-height:1.7; }
    .ia-footer h3 { margin:0 0 14px; color:#fff; font-size:.7rem; letter-spacing:.12em; text-transform:uppercase; }
    .ia-footer a { display:block; margin-bottom:10px; color:#94a3b8; font-size:.8rem; text-decoration:none; }
    .ia-footer a:hover { color:var(--ia-cyan); }
    .ia-footer-bottom { padding:16px 0; border-top:1px solid #1e293b; color:#64748b; font-size:.7rem; }
    @keyframes ia-enter { from { opacity:0; transform:translateX(22px); } to { opacity:1; transform:translateX(0); } }
    @media (max-width:900px) { .ia-hero-grid,.ia-proof-grid,.ia-case-grid { grid-template-columns:1fr; } .ia-hero-visual { max-width:720px; } .ia-bento { grid-template-columns:1fr 1fr; grid-template-rows:auto; } .ia-bento-item:first-child { grid-row:span 1; grid-column:span 2; } }
    @media (max-width:680px) { .ia-container { width:min(100% - 28px,1240px); } .ia-menu a:not(.ia-nav-cta) { display:none; } .ia-hero-grid { padding:58px 0 70px; } .ia-hero h1 { font-size:clamp(3rem,15vw,5rem); } .ia-metrics { grid-template-columns:1fr 1fr; } .ia-metric:nth-child(2) { border-right:0; } .ia-metric:nth-child(-n+2) { border-bottom:1px solid rgba(255,255,255,.18); } .ia-section { padding:70px 0; } .ia-bento { grid-template-columns:1fr; } .ia-bento-item:first-child { grid-column:auto; } .ia-process { grid-template-columns:1fr 1fr; gap:20px 0; } .ia-process-item:nth-child(2) { border-right:0; } .ia-process-item:nth-child(3) { padding-left:0; } .ia-process-item { padding-top:20px; } .ia-process-item:nth-child(n+3) { border-top:1px solid var(--ia-line); } .ia-faq { grid-template-columns:1fr; } .ia-footer-main { grid-template-columns:1fr 1fr; gap:30px; } .ia-footer-main > div:first-child { grid-column:span 2; } }
    @media (max-width:430px) { .ia-footer-main { grid-template-columns:1fr; } .ia-footer-main > div:first-child { grid-column:auto; } }
    @media (prefers-reduced-motion:reduce) { .ia-btn,.ia-hero-visual img { transition:none; animation:none; } }
</style>
@endsection

@section('content')
<main class="ia-page">
    <nav class="ia-nav" aria-label="Industrial Authority navigation"><div class="ia-container ia-nav-inner"><a class="ia-logo" href="{{ $canonicalUrl }}"><span class="ia-logo-mark">IA</span> Industrial Authority</a><div class="ia-menu"><a href="#system">System</a><a href="#proof">Proof</a><a href="#process">Process</a><a href="#faq">FAQ</a><a class="ia-nav-cta" href="{{ $whatsappUrl }}">Request a capability review</a></div></div></nav>

    <header class="ia-hero"><div class="ia-container ia-hero-grid"><div><span class="ia-code"><i></i> Design 02 / Industrial Company Profile</span><h1>Built for <em>serious work.</em></h1><p class="ia-lead">A technical company profile website for manufacturers, contractors, suppliers, and engineering teams that need to prove capability before the quotation request.</p><div class="ia-actions"><a class="ia-btn ia-btn-primary" href="{{ $whatsappUrl }}">Request a capability review →</a><a class="ia-btn ia-btn-secondary" href="#system">Inspect the system</a></div></div><div class="ia-hero-visual"><img src="{{ $heroImage }}" alt="Industrial Authority website design for industrial company profile" width="1200" height="760" fetchpriority="high"><div class="ia-status"><i></i> Operational direction</div></div></div></header>

    <div class="ia-metrics"><div class="ia-container" style="display:contents"><div class="ia-metric"><strong>Technical first</strong><span>Specs, process, and capacity</span></div><div class="ia-metric"><strong>B2B ready</strong><span>Built for serious buyers</span></div><div class="ia-metric"><strong>Proof-led</strong><span>Projects with context</span></div><div class="ia-metric"><strong>Quote-ready</strong><span>Clear next action</span></div></div></div>

    <section id="system" class="ia-section ia-white"><div class="ia-container"><span class="ia-label">The system</span><h2>Turn capability into a signal of authority.</h2><p class="ia-section-lead">Industrial buyers do not need more decoration. They need confidence that a supplier understands the specification, has the capacity, and can deliver with discipline.</p><div class="ia-bento"><article class="ia-bento-item"><svg class="ia-bento-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19h16M6 19V5l6-3 6 3v14M9 8h1m4 0h1m-6 4h1m4 0h1"/></svg><span class="ia-bento-value">01</span><h3>Capability architecture</h3><p>Organize services, industries, facilities, process, and certifications around the questions a serious prospect asks before a meeting.</p></article><article class="ia-bento-item"><svg class="ia-bento-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 18 9 12l4 3 7-9M4 21h16"/></svg><h3>Proof signals</h3><p>Projects and standards become evidence.</p></article><article class="ia-bento-item"><svg class="ia-bento-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM8 9h8M8 13h5"/></svg><h3>Clear specifications</h3><p>Technical detail without the clutter.</p></article><article class="ia-bento-item"><svg class="ia-bento-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15m-5-5 5 5-5 5M4 5v14"/></svg><h3>Quotation path</h3><p>Make the next step obvious.</p></article><article class="ia-bento-item"><svg class="ia-bento-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 19V5m0 0 5 3 5-3 4 2v12l-4-2-5 3-5-3"/></svg><h3>Service geography</h3><p>Show where your operation is ready to work.</p></article></div></div></section>

    <section id="proof" class="ia-section"><div class="ia-container ia-proof-grid"><div class="ia-proof-copy"><span class="ia-label">Proof, not promises</span><h2>Let the operation speak.</h2><p>A polished profile is not enough for a company selling complex work. The website needs to make capability visible: what you build, how you work, what standards you follow, and where the result has already been trusted.</p><p>Industrial Authority gives those details a clear hierarchy. A procurement manager can scan the facts; a decision maker can understand the value; and a sales team can send one link that carries the conversation forward.</p><a class="ia-btn ia-btn-primary" href="{{ $whatsappUrl }}">Plan the capability structure →</a></div><div class="ia-tech-frame"><div class="ia-tech-head"><span>Capability index / 2026</span><span>System status: ready</span></div><div class="ia-tech-row"><strong>Manufacturing capacity</strong><span>Documented / visible</span></div><div class="ia-tech-row"><strong>Quality standards</strong><span>Credential-led</span></div><div class="ia-tech-row"><strong>Project portfolio</strong><span>Case-based</span></div><div class="ia-tech-row"><strong>Inquiry workflow</strong><span>Quotation-ready</span></div><div class="ia-tech-bar" aria-label="Capability system readiness"></div></div></div></section>

    <section class="ia-section ia-white"><div class="ia-container"><span class="ia-label">A closer look</span><h2>Designed for the person who checks the details.</h2><div class="ia-case-grid"><div class="ia-case-visual"><div class="ia-case-panel"><div class="ia-case-panel-top"><span>Project intelligence / 01</span><span>Industrial Authority</span></div><h3>Precision is a competitive advantage.</h3><div class="ia-case-charts"><div class="ia-chart"><svg viewBox="0 0 100 60"><path d="M5 50 25 35l17 7 20-24 28-10"/></svg></div><div class="ia-chart"><svg viewBox="0 0 100 60"><path d="M5 48h90M5 35h90M5 22h90M22 5v50M48 5v50M74 5v50"/></svg></div></div></div></div><div class="ia-case-copy"><h3>One page can make a complex business easier to evaluate.</h3><p>Use this direction when your buyers care about capability, process, consistency, and risk. It gives the website the same discipline as the operation behind it.</p><ul class="ia-list"><li>Capability pages organized by industry and use case</li><li>Project stories with scope, process, and outcome</li><li>Certification and standard signals near the decision point</li><li>CTA that captures the right information for quotation</li></ul></div></div></div></section>

    <section id="process" class="ia-section"><div class="ia-container"><span class="ia-label">The process</span><h2>From raw company data to a clear authority signal.</h2><div class="ia-process"><div class="ia-process-item"><span>01</span><h3>Map the operation</h3><p>We gather facilities, services, industries, standards, projects, and sales priorities.</p></div><div class="ia-process-item"><span>02</span><h3>Prioritize proof</h3><p>We select the evidence that removes doubt and supports the commercial story.</p></div><div class="ia-process-item"><span>03</span><h3>Build the system</h3><p>We design the grid, content hierarchy, responsive experience, and inquiry path.</p></div><div class="ia-process-item"><span>04</span><h3>Prepare the next step</h3><p>We launch a website that sales and procurement can use in the next conversation.</p></div></div></div></section>

    <section id="faq" class="ia-section ia-white"><div class="ia-container"><span class="ia-label">Questions</span><h2>Before we specify the system.</h2><div class="ia-faq">@foreach($faq as $item)<details><summary>{{ $item['q'] }}</summary><p>{{ $item['a'] }}</p></details>@endforeach</div></div></section>

    <section class="ia-final"><div class="ia-container"><span class="ia-label" style="color:var(--ia-cyan)">Ready for the next brief?</span><h2>Make capability impossible to overlook.</h2><p>Tell us what your company builds, who you serve, and what a qualified inquiry looks like. We will shape the right company profile direction around it.</p><div class="ia-actions"><a class="ia-btn ia-btn-primary" href="{{ $whatsappUrl }}">Request a company profile plan →</a><a class="ia-btn ia-btn-secondary" href="{{ $categoryUrl }}">Compare design directions</a></div></div></section>

    <footer class="ia-footer"><div class="ia-container ia-footer-main"><div><strong>Industrial Authority</strong><p>A technical website direction for companies that want their capability to be understood before the quotation.</p></div><div><h3>Navigate</h3><a href="#system">System</a><a href="#proof">Proof</a><a href="#process">Process</a><a href="#faq">FAQ</a></div><div><h3>Continue</h3><a href="{{ $categoryUrl }}">Company profile directions</a><a href="{{ $galleryUrl }}">All design examples</a><a href="{{ $mainUrl }}">Website services</a><a href="{{ $whatsappUrl }}">Request a review</a></div></div><div class="ia-container ia-footer-bottom">Design 02 / Industrial Authority · Industrial company profile website direction</div></footer>
</main>
<script>
document.querySelectorAll('.ia-bento-item,.ia-tech-frame,.ia-case-grid,.ia-process-item,.ia-faq details').forEach((element) => {
    element.style.opacity = '0'; element.style.transform = 'translateY(16px)';
    const reveal = () => { element.style.opacity = '1'; element.style.transform = 'translateY(0)'; element.style.transition = 'opacity .45s ease, transform .45s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .12 }).observe(element);
});
</script>
@endsection
