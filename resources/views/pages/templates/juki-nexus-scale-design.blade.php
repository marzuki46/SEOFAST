@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/b2b-capability');
    $heroImage = asset('assets/website-designs/nexus-scale.svg');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo NexusScale AI, saya tertarik membangun website SaaS modern dengan desain glassmorphism dan bento grid.');

    $features = [
        ['title' => 'Real-Time Neural Orchestration', 'desc' => 'Auto-scaling cluster management powered by predictive LLM telemetry.', 'tag' => 'Core Engine'],
        ['title' => 'Zero-Latency Edge Routing', 'desc' => 'Global CDN with sub-12ms response across 300+ metropolitan edge nodes.', 'tag' => 'Performance'],
        ['title' => 'Enterprise RBAC & SSO', 'desc' => 'Granular access controls with SAML 2.0, SCIM provisioning, and audit logs.', 'tag' => 'Security'],
        ['title' => 'Automated Compliance Pipelines', 'desc' => 'Continuous SOC2 Type II and GDPR validation checks directly in your CI/CD.', 'tag' => 'Compliance'],
    ];

    $faq = [
        ['q' => 'How quickly can our engineering team migrate to NexusScale AI?', 'a' => 'Most enterprise teams complete migration within 48 hours using our automated Terraform providers and CLI SDKs.'],
        ['q' => 'What is the uptime SLA guarantee for production clusters?', 'a' => 'We offer a financially backed 99.999% uptime SLA with dedicated 24/7 incident response engineering support.'],
        ['q' => 'Is custom data residency available for regulated industries?', 'a' => 'Yes. You can pin workloads to specific AWS, GCP, or Azure regions across EU, US, and APAC compliance zones.'],
    ];

    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'NexusScale AI — Modern SaaS & Cloud B2B Platform')
@section('meta_description', 'NexusScale AI modern SaaS platform featuring glowing glassmorphism bento grid, real-time metrics, automated infrastructure scaling, and interactive demo.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'NexusScale AI SaaS Platform',
        'description' => 'Modern SaaS cloud platform with glowing glassmorphism design and real-time telemetry.',
        'url' => $canonicalUrl, 'image' => $heroImage,
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    body:has(.nx-page) > header.glass-nav, body:has(.nx-page) > footer, body:has(.nx-page) > .glow-orb { display:none; }
    .nx-page { --nx-bg:#060814; --nx-surface:#0f172a; --nx-card:#1e293b; --nx-border:rgba(255,255,255,0.08); --nx-primary:#7c3aed; --nx-secondary:#6366f1; --nx-accent:#ec4899; --nx-text:#f8fafc; --nx-muted:#94a3b8; color:var(--nx-text); background:var(--nx-bg); font-family:'Inter',sans-serif; }
    .nx-container { width:min(1240px, calc(100% - 48px)); margin-inline:auto; }
    .nx-nav { position:sticky; top:0; z-index:50; background:rgba(6,8,20,0.85); border-bottom:1px solid var(--nx-border); backdrop-filter:blur(20px); }
    .nx-nav-inner { display:flex; align-items:center; justify-content:space-between; height:76px; }
    .nx-logo { display:flex; align-items:center; gap:10px; color:#fff; font-weight:800; font-size:1.05rem; text-decoration:none; letter-spacing:-0.03em; }
    .nx-logo-badge { width:32px; height:32px; border-radius:8px; background:linear-gradient(135deg, var(--nx-primary), var(--nx-accent)); display:grid; place-items:center; color:#fff; font-weight:700; font-size:.9rem; box-shadow:0 0 20px rgba(124,58,237,0.5); }
    .nx-menu { display:flex; align-items:center; gap:28px; }
    .nx-menu a { color:var(--nx-muted); font-size:.85rem; font-weight:500; text-decoration:none; transition:color .2s; }
    .nx-menu a:hover { color:#fff; }
    .nx-nav-cta { padding:10px 20px; border-radius:9999px; background:linear-gradient(135deg, var(--nx-primary), var(--nx-secondary)); color:#fff; font-weight:600; font-size:.85rem; text-decoration:none; box-shadow:0 0 25px rgba(124,58,237,0.4); transition:transform .2s; }
    .nx-nav-cta:hover { transform:scale(1.03); }
    .nx-hero { padding:90px 0 70px; position:relative; overflow:hidden; }
    .nx-glow-bg { position:absolute; top:-100px; left:50%; transform:translateX(-50%); width:600px; height:300px; background:radial-gradient(circle, rgba(124,58,237,0.25) 0%, rgba(236,72,153,0.1) 50%, transparent 70%); filter:blur(60px); pointer-events:none; z-index:0; }
    .nx-hero-content { position:relative; z-index:1; text-align:center; max-width:800px; margin-inline:auto; }
    .nx-pill { display:inline-flex; align-items:center; gap:8px; padding:6px 14px; border-radius:9999px; background:rgba(124,58,237,0.15); border:1px solid rgba(124,58,237,0.3); color:#c084fc; font-size:.78rem; font-weight:600; margin-bottom:24px; box-shadow:0 0 15px rgba(124,58,237,0.15); }
    .nx-hero h1 { font-size:clamp(2.4rem, 5vw, 4.5rem); line-height:1.08; font-weight:800; letter-spacing:-0.04em; margin:0 0 20px; }
    .nx-hero h1 span { background:linear-gradient(135deg, #c084fc, #f472b6, #38bdf8); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
    .nx-hero p { color:var(--nx-muted); font-size:1.1rem; line-height:1.65; max-width:620px; margin:0 auto 35px; }
    .nx-hero-btns { display:flex; justify-content:center; gap:16px; flex-wrap:wrap; margin-bottom:50px; }
    .nx-btn { padding:14px 28px; border-radius:9999px; font-weight:600; font-size:.9rem; text-decoration:none; display:inline-flex; align-items:center; justify-content:center; transition:all .2s; }
    .nx-btn-primary { background:#fff; color:#060814; box-shadow:0 0 25px rgba(255,255,255,0.2); }
    .nx-btn-primary:hover { background:#f1f5f9; transform:translateY(-2px); }
    .nx-btn-glass { background:rgba(255,255,255,0.05); border:1px solid var(--nx-border); color:#fff; backdrop-filter:blur(10px); }
    .nx-btn-glass:hover { background:rgba(255,255,255,0.1); border-color:rgba(255,255,255,0.2); }
    .nx-preview { border-radius:16px; border:1px solid var(--nx-border); background:rgba(15,23,42,0.7); backdrop-filter:blur(20px); overflow:hidden; box-shadow:0 25px 60px -15px rgba(0,0,0,0.7), 0 0 40px rgba(124,58,237,0.15); }
    .nx-preview img { width:100%; display:block; }
    .nx-section { padding:100px 0; }
    .nx-section-header { text-align:center; max-width:650px; margin:0 auto 60px; }
    .nx-section-header h2 { font-size:clamp(2rem, 3.5vw, 3rem); font-weight:700; letter-spacing:-0.03em; margin:12px 0 16px; }
    .nx-section-header p { color:var(--nx-muted); font-size:1.05rem; line-height:1.6; }
    .nx-bento { display:grid; grid-template-columns:repeat(2, 1fr); gap:24px; }
    .nx-card { background:rgba(15,23,42,0.6); border:1px solid var(--nx-border); border-radius:20px; padding:36px; backdrop-filter:blur(16px); transition:border-color .3s, transform .3s, box-shadow .3s; position:relative; overflow:hidden; }
    .nx-card:hover { border-color:rgba(124,58,237,0.5); transform:translateY(-4px); box-shadow:0 20px 40px -15px rgba(124,58,237,0.25); }
    .nx-card-tag { display:inline-block; padding:4px 10px; border-radius:6px; background:rgba(99,102,241,0.15); color:#818cf8; font-size:.72rem; font-weight:600; text-transform:uppercase; letter-spacing:.08em; margin-bottom:16px; }
    .nx-card h3 { font-size:1.35rem; font-weight:700; margin:0 0 10px; letter-spacing:-0.02em; }
    .nx-card p { color:var(--nx-muted); font-size:.95rem; line-height:1.65; margin:0; }
    .nx-faq-grid { display:grid; grid-template-columns:1fr; gap:16px; max-width:800px; margin:0 auto; }
    .nx-faq-item { background:rgba(15,23,42,0.6); border:1px solid var(--nx-border); border-radius:14px; padding:24px 28px; backdrop-filter:blur(12px); }
    .nx-faq-item h4 { font-size:1.05rem; font-weight:600; margin:0 0 8px; color:#fff; }
    .nx-faq-item p { color:var(--nx-muted); font-size:.95rem; line-height:1.65; margin:0; }
    .nx-footer { border-top:1px solid var(--nx-border); background:#02040a; padding:70px 0 35px; color:var(--nx-muted); font-size:.88rem; }
    .nx-footer-grid { display:grid; grid-template-columns:2fr 1fr 1fr 1fr; gap:40px; margin-bottom:50px; }
    .nx-footer h4 { color:#fff; font-size:.95rem; font-weight:600; margin:0 0 16px; }
    .nx-footer a { display:block; color:var(--nx-muted); text-decoration:none; margin-bottom:10px; transition:color .2s; }
    .nx-footer a:hover { color:#fff; }
    .nx-footer-bottom { border-top:1px solid var(--nx-border); padding-top:25px; display:flex; justify-content:space-between; align-items:center; font-size:.78rem; }
    @media(max-width:900px) { .nx-bento { grid-template-columns:1fr; } .nx-footer-grid { grid-template-columns:1fr 1fr; } .nx-menu { display:none; } }
</style>
@endsection

@section('content')
<main class="nx-page">
    <nav class="nx-nav">
        <div class="nx-container nx-nav-inner">
            <a href="{{ $canonicalUrl }}" class="nx-logo">
                <span class="nx-logo-badge">N</span>
                NexusScale AI
            </a>
            <div class="nx-menu">
                <a href="#features">Platform</a>
                <a href="#bento">Capabilities</a>
                <a href="#faq">FAQ</a>
                <a href="{{ $whatsappUrl }}" class="nx-nav-cta">Deploy Free →</a>
            </div>
        </div>
    </nav>

    <header class="nx-hero">
        <div class="nx-glow-bg"></div>
        <div class="nx-container nx-hero-content">
            <div class="nx-pill">✨ v4.2 Neural Engine Released • Zero-Latency Edge</div>
            <h1>Scale infrastructure with <span>predictive intelligence.</span></h1>
            <p>The modern B2B SaaS platform for high-growth engineering teams. Automated orchestration, enterprise security, and blazing-fast edge performance.</p>
            <div class="nx-hero-btns">
                <a href="{{ $whatsappUrl }}" class="nx-btn nx-btn-primary">Start 14-Day Free Trial →</a>
                <a href="#features" class="nx-btn nx-btn-glass">Explore Architecture</a>
            </div>
            <div class="nx-preview">
                <img src="{{ $heroImage }}" alt="NexusScale AI Modern Dashboard Interface" width="1200" height="760" fetchpriority="high">
            </div>
        </div>
    </header>

    <section id="features" class="nx-section">
        <div class="nx-container">
            <div class="nx-section-header">
                <span style="color:#c084fc; font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.12em;">Advanced Architecture</span>
                <h2>Engineered for elite cloud infrastructure.</h2>
                <p>Everything your team needs to deploy, monitor, and scale enterprise workloads without friction.</p>
            </div>
            <div class="nx-bento" id="bento">
                @foreach($features as $feat)
                <div class="nx-card">
                    <span class="nx-card-tag">{{ $feat['tag'] }}</span>
                    <h3>{{ $feat['title'] }}</h3>
                    <p>{{ $feat['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="faq" class="nx-section" style="background:rgba(15,23,42,0.3); border-top:1px solid var(--nx-border); border-bottom:1px solid var(--nx-border);">
        <div class="nx-container">
            <div class="nx-section-header">
                <span style="color:#c084fc; font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.12em;">Common Questions</span>
                <h2>Everything you need to know.</h2>
                <p>Clear answers about migration, security, and enterprise guarantees.</p>
            </div>
            <div class="nx-faq-grid">
                @foreach($faq as $item)
                <div class="nx-faq-item">
                    <h4>{{ $item['q'] }}</h4>
                    <p>{{ $item['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding:110px 0; text-align:center; position:relative; overflow:hidden;">
        <div style="position:absolute; inset:0; background:radial-gradient(circle at center, rgba(124,58,237,0.18) 0%, transparent 70%); pointer-events:none;"></div>
        <div class="nx-container" style="max-width:750px; position:relative; z-index:1;">
            <span style="color:#c084fc; font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.15em;">Get Started Today</span>
            <h2 style="font-size:clamp(2.2rem, 4vw, 3.5rem); font-weight:800; letter-spacing:-0.03em; margin:16px 0 20px;">Ready to supercharge your cloud infrastructure?</h2>
            <p style="color:var(--nx-muted); font-size:1.05rem; line-height:1.7; margin-bottom:35px;">Join thousands of engineering teams who trust NexusScale AI for mission-critical deployments.</p>
            <a href="{{ $whatsappUrl }}" class="nx-btn nx-btn-primary" style="padding:16px 36px; font-size:.95rem;">Deploy Your Cluster Now →</a>
        </div>
    </section>

    <footer class="nx-footer">
        <div class="nx-container">
            <div class="nx-footer-grid">
                <div>
                    <h4>NexusScale AI</h4>
                    <p>Modern B2B SaaS cloud platform for automated infrastructure scaling, real-time telemetry, and enterprise security.</p>
                </div>
                <div>
                    <h4>Platform</h4>
                    <a href="#features">Neural Engine</a>
                    <a href="#bento">Capabilities</a>
                    <a href="#faq">Security & SLA</a>
                </div>
                <div>
                    <h4>Cross Links</h4>
                    <a href="{{ $categoryUrl }}">Company Profile Categories</a>
                    <a href="{{ $galleryUrl }}">All Design Concepts</a>
                    <a href="{{ $mainUrl }}">Website Services</a>
                </div>
                <div>
                    <h4>Support Desk</h4>
                    <a href="{{ $whatsappUrl }}">Instant WhatsApp Chat</a>
                    <a href="{{ $whatsappUrl }}">Book Enterprise Demo</a>
                    <a href="{{ $whatsappUrl }}">Contact Sales</a>
                </div>
            </div>
            <div class="nx-footer-bottom">
                <span>© {{ date('Y') }} NexusScale AI. All rights reserved.</span>
                <span>Modern SaaS Dark Mode Concept • Juki SEOFAST Showcase</span>
            </div>
        </div>
    </footer>
</main>
<script>
document.querySelectorAll('.nx-card, .nx-faq-item').forEach((el) => {
    el.style.opacity = '0'; el.style.transform = 'translateY(15px)';
    const reveal = () => { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; el.style.transition = 'opacity .4s ease, transform .4s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .1 }).observe(el);
});
</script>
@endsection
