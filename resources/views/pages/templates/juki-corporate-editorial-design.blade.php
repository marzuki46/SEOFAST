@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $mainUrl = url('/jasa/website');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/corporate-editorial');
    
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Northline Corporate, saya ingin mendiskusikan konsultasi bisnis dan strategi korporat B2B.');

    $stats = [
        ['num' => '15+', 'lbl' => 'Years of Experience', 'sub' => 'Established advisory'],
        ['num' => '120+', 'lbl' => 'Completed Projects', 'sub' => 'Enterprise & mid-market'],
        ['num' => '08', 'lbl' => 'Industries Served', 'sub' => 'Cross-sector expertise'],
        ['num' => '12', 'lbl' => 'Strategic Partners', 'sub' => 'Global alliance network'],
    ];

    $capabilities = [
        ['num' => '01', 'title' => 'Business Consulting', 'desc' => 'Strategic advisory, market expansion planning, digital transformation roadmaps, and enterprise restructuring.', 'scope' => 'Strategy, Roadmap, Execution'],
        ['num' => '02', 'title' => 'Project Management', 'desc' => 'End-to-end operational execution, PMO establishment, agile transformation, and milestone governance.', 'scope' => 'Governance, PMO, Delivery'],
        ['num' => '03', 'title' => 'Technology Solutions', 'desc' => 'Enterprise software architecture, cloud migration strategy, AI automation integration, and IT security audits.', 'scope' => 'Architecture, Cloud, Security'],
        ['num' => '04', 'title' => 'Strategic Development', 'desc' => 'Mergers & acquisitions advisory, joint venture structuring, sustainable ESG frameworks, and capital allocation.', 'scope' => 'M&A, ESG, Growth'],
    ];

    $industries = [
        ['name' => 'Manufacturing & Industrial', 'desc' => 'Supply chain resilience, plant automation, and lean manufacturing optimization.'],
        ['name' => 'Construction & Engineering', 'desc' => 'Megaproject risk management, cost control, and contractor governance.'],
        ['name' => 'Retail & Distribution', 'desc' => 'Omnichannel transformation, inventory algorithms, and logistics scaling.'],
        ['name' => 'Energy & Infrastructure', 'desc' => 'Transition roadmaps, regulatory compliance, and capital project auditing.'],
        ['name' => 'Financial Services', 'desc' => 'Fintech integration, risk assessment models, and compliance framework upgrades.'],
        ['name' => 'Technology & Telecom', 'desc' => 'SaaS scaling strategies, product-market expansion, and technical due diligence.'],
    ];

    $projects = [
        [
            'id' => 'supply-chain', 
            'type' => 'MANUFACTURING', 
            'name' => 'Regional Supply Chain Restructuring', 
            'loc' => 'Southeast Asia', 
            'year' => '2025', 
            'impact' => '+28% Cost Efficiency', 
            'desc' => 'Complete operational overhaul and logistics redesign for a multi-national manufacturer across 4 countries.',
            'img' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80'
        ],
        [
            'id' => 'fintech-scale', 
            'type' => 'FINANCIAL SERVICES', 
            'name' => 'Enterprise Cloud Migration & Core Banking Upgrade', 
            'loc' => 'Jakarta', 
            'year' => '2025', 
            'impact' => '99.999% Uptime', 
            'desc' => 'Zero-downtime transition of legacy core banking infrastructure to a secure, scalable multi-cloud environment.',
            'img' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=1200&q=80'
        ],
        [
            'id' => 'energy-transition', 
            'type' => 'ENERGY & INFRASTRUCTURE', 
            'name' => 'ESG Framework & Decarbonization Roadmap', 
            'loc' => 'Kalimantan', 
            'year' => '2024', 
            'impact' => '-40% Carbon Footprint', 
            'desc' => 'Strategic advisory and operational roadmap for an industrial energy conglomerate transitioning to renewable power.',
            'img' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1200&q=80'
        ],
    ];

    $process = [
        ['num' => '01', 'title' => 'Discover', 'desc' => 'Immersive stakeholder interviews, operational audits, and deep-dive data analysis to uncover underlying bottlenecks.'],
        ['num' => '02', 'title' => 'Strategize', 'desc' => 'Formulating rigorous, actionable blueprints with quantified milestones, risk matrices, and ROI projections.'],
        ['num' => '03', 'title' => 'Execute', 'desc' => 'Hands-on operational implementation alongside internal teams, ensuring seamless knowledge transfer and governance.'],
        ['num' => '04', 'title' => 'Optimize', 'desc' => 'Continuous telemetry, post-implementation reviews, and fine-tuning to secure sustainable long-term performance.'],
    ];

    $testimonials = [
        ['quote' => 'Northline brought an exceptional level of operational clarity and financial rigor to our expansion. Their strategic roadmap saved us months of trial and error.', 'author' => 'Marcus Sterling', 'role' => 'CEO, Sterling Industrial Group'],
        ['quote' => 'The digital transformation framework implemented by Northline modernized our core infrastructure without a single hour of downtime. Truly world-class advisory.', 'author' => 'Dewi Puspitasari', 'role' => 'COO, Nusantara Financial Corp'],
    ];

    $faq = [
        ['q' => 'What types of organizations does Northline Advisory partner with?', 'a' => 'We partner with established mid-market enterprises, industrial conglomerates, financial institutions, and ambitious growth-stage corporations.'],
        ['q' => 'How does the initial engagement begin?', 'a' => 'Every engagement begins with an executive discovery session to evaluate your current operational challenges, strategic objectives, and scope.'],
        ['q' => 'Are your consulting engagements tailored or standardized?', 'a' => 'All strategies and frameworks are 100% custom-tailored to your operational reality, market positioning, and governance structure.'],
        ['q' => 'What is the typical duration of a strategic advisory project?', 'a' => 'Projects range from 8-week diagnostic sprints to 12-month comprehensive transformation programs, depending on organizational scale.'],
        ['q' => 'Do you assist with post-implementation execution?', 'a' => 'Yes. Unlike traditional firms that only deliver reports, our senior partners work alongside your team through full operational execution.'],
        ['q' => 'How can we initiate a project discussion?', 'a' => 'You can schedule an executive consultation via WhatsApp or complete our secure project inquiry form below.'],
    ];

    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Northline Advisory — Modern Corporate Editorial B2B Consulting')
@section('meta_description', 'Northline Advisory is a premier business consulting and strategic execution firm. Discover our corporate capabilities, industry expertise, case studies, and inquiry form.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $projects[0]['img'])

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Northline Corporate Editorial Practice',
        'description' => 'Modern corporate editorial advisory and strategic execution firm.',
        'url' => $canonicalUrl, 'image' => $projects[0]['img'],
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Manrope:wght@300;400;500;600;700&display=swap');
    
    body:has(.nc-page) > header.glass-nav, body:has(.nc-page) > footer, body:has(.nc-page) > .glow-orb { display:none; }
    
    .nc-page { --nc-bg:#F4F1EA; --nc-ink:#202722; --nc-muted:#606863; --nc-accent:#A77D50; --nc-stone:#D8D2C5; --nc-white:#FFFFFF; --nc-border:#E0DCD3; color:var(--nc-ink); background:var(--nc-bg); font-family:'Manrope',sans-serif; }
    .nc-page h1, .nc-page h2, .nc-page h3, .nc-page .serif { font-family:'DM Serif Display',serif; }
    .nc-container { width:min(1280px, calc(100% - 64px)); margin-inline:auto; }
    
    /* Header */
    .nc-nav { position:sticky; top:0; z-index:40; background:rgba(244,241,234,0.95); border-bottom:1px solid var(--nc-border); backdrop-filter:blur(12px); }
    .nc-nav-inner { display:flex; align-items:center; justify-content:space-between; height:80px; }
    .nc-logo { font-family:'DM Serif Display',serif; font-size:1.45rem; font-weight:700; letter-spacing:.12em; color:var(--nc-ink); text-decoration:none; text-transform:uppercase; display:flex; flex-direction:column; line-height:1.1; }
    .nc-logo span { font-family:'Manrope',sans-serif; font-size:.6rem; letter-spacing:.25em; color:var(--nc-muted); font-weight:600; margin-top:3px; }
    .nc-menu { display:flex; align-items:center; gap:28px; }
    .nc-menu a { color:var(--nc-muted); font-size:.8rem; font-weight:500; letter-spacing:.08em; text-decoration:none; text-transform:uppercase; transition:color .2s; }
    .nc-menu a:hover { color:var(--nc-accent); }
    .nc-nav-cta { padding:10px 20px; background:var(--nc-ink); color:var(--nc-white); font-size:.75rem; font-weight:600; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; transition:background .2s; }
    .nc-nav-cta:hover { background:var(--nc-accent); }
    
    /* Hero */
    .nc-hero { padding:80px 0 100px; }
    .nc-hero-top { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:24px; }
    .nc-hero-kicker { font-size:.75rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--nc-accent); }
    .nc-hero h1 { font-size:clamp(2.8rem, 5.5vw, 5.4rem); font-weight:400; line-height:1.05; letter-spacing:-.02em; margin:0 0 24px; max-width:920px; }
    .nc-hero h1 em { font-style:italic; font-family:'DM Serif Display',serif; color:var(--nc-accent); }
    .nc-hero-grid { display:grid; grid-template-columns:1fr 380px; gap:60px; align-items:end; margin-bottom:45px; }
    .nc-hero p { color:var(--nc-muted); font-size:1.1rem; line-height:1.75; margin:0; }
    .nc-hero-actions { display:flex; gap:16px; flex-wrap:wrap; }
    .nc-btn { display:inline-flex; align-items:center; justify-content:center; padding:15px 28px; font-size:.78rem; font-weight:600; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; transition:all .2s; cursor:pointer; }
    .nc-btn-primary { background:var(--nc-accent); color:var(--nc-white); }
    .nc-btn-primary:hover { opacity:.9; transform:translateY(-1px); }
    .nc-btn-outline { background:transparent; border:1px solid var(--nc-ink); color:var(--nc-ink); }
    .nc-btn-outline:hover { background:var(--nc-ink); color:var(--nc-white); }
    .nc-hero-img { width:100%; border:1px solid var(--nc-border); display:block; height:540px; object-fit:cover; }
    
    /* Statistics */
    .nc-stats { display:grid; grid-template-columns:repeat(4, 1fr); border-top:1px solid var(--nc-border); border-bottom:1px solid var(--nc-border); padding:45px 0; margin:80px 0; background:var(--nc-stone); }
    .nc-stat-item { padding:0 30px; border-right:1px solid var(--nc-border); }
    .nc-stat-item:last-child { border-right:0; }
    .nc-stat-item .num { font-family:'DM Serif Display',serif; font-size:3.2rem; font-weight:400; color:var(--nc-accent); line-height:1; }
    .nc-stat-item .lbl { font-size:.78rem; font-weight:700; letter-spacing:.15em; text-transform:uppercase; color:var(--nc-ink); margin-top:10px; }
    .nc-stat-item .sub { font-size:.75rem; color:var(--nc-muted); margin-top:3px; }
    
    .nc-section { padding:100px 0; }
    .nc-section-header { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:50px; border-bottom:1px solid var(--nc-border); padding-bottom:20px; }
    .nc-section-header h2 { font-size:clamp(2.2rem, 3.5vw, 3.8rem); font-weight:400; margin:0; }
    .nc-section-header span { font-size:.75rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--nc-accent); }
    
    /* Overview Split */
    .nc-overview { display:grid; grid-template-columns:1fr 1fr; gap:70px; align-items:center; }
    .nc-overview h2 { font-size:clamp(2.2rem, 3.5vw, 3.8rem); font-weight:400; margin:0 0 20px; line-height:1.2; }
    .nc-overview p { color:var(--nc-muted); font-size:1.08rem; line-height:1.8; margin:0 0 20px; }

    /* Capabilities */
    .nc-caps-grid { display:grid; grid-template-columns:1fr 1fr; gap:30px; }
    .nc-cap-card { background:var(--nc-stone); border:1px solid var(--nc-border); padding:40px; transition:transform .3s; }
    .nc-cap-card:hover { transform:translateY(-3px); }
    .nc-cap-card .num { font-family:'DM Serif Display',serif; font-size:2rem; color:var(--nc-accent); font-weight:400; margin-bottom:15px; }
    .nc-cap-card h3 { font-size:1.5rem; font-weight:600; margin:0 0 12px; }
    .nc-cap-card p { color:var(--nc-muted); font-size:0.98rem; line-height:1.7; margin:0 0 20px; }
    .nc-cap-scope { font-size:.75rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--nc-accent); border-top:1px solid var(--nc-border); padding-top:15px; display:block; }

    /* Industries */
    .nc-ind-grid { display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; }
    .nc-ind-card { background:var(--nc-stone); border:1px solid var(--nc-border); padding:32px 28px; }
    .nc-ind-card h3 { font-size:1.25rem; font-weight:600; margin:0 0 10px; }
    .nc-ind-card p { color:var(--nc-muted); font-size:.92rem; line-height:1.6; margin:0; }

    /* Projects */
    .nc-proj-grid { display:grid; grid-template-columns:1fr 1fr; gap:40px; }
    .nc-proj-card { background:var(--nc-stone); border:1px solid var(--nc-border); padding:30px; }
    .nc-proj-card img { width:100%; height:320px; object-fit:cover; margin-bottom:20px; border:1px solid var(--nc-border); }
    .nc-proj-meta { display:flex; justify-content:space-between; font-size:.75rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; color:var(--nc-accent); margin-bottom:10px; }
    .nc-proj-card h3 { font-size:1.6rem; font-weight:400; margin:0 0 10px; }
    .nc-proj-card p { color:var(--nc-muted); font-size:.95rem; line-height:1.6; margin:0 0 20px; }
    .nc-proj-impact { display:inline-block; padding:6px 12px; background:var(--nc-ink); color:var(--nc-white); font-size:.75rem; font-weight:700; letter-spacing:.08em; margin-bottom:20px; }

    /* Process */
    .nc-process-grid { display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; }
    .nc-process-step { background:var(--nc-stone); border:1px solid var(--nc-border); padding:36px 28px; }
    .nc-process-step .step-num { font-family:'DM Serif Display',serif; font-size:2rem; color:var(--nc-accent); font-weight:400; margin-bottom:15px; }
    .nc-process-step h4 { font-size:1.15rem; font-weight:600; margin:0 0 10px; }
    .nc-process-step p { color:var(--nc-muted); font-size:.9rem; line-height:1.7; margin:0; }

    /* Testimonials */
    .nc-testimonials { display:grid; grid-template-columns:1fr 1fr; gap:30px; }
    .nc-testi-card { background:var(--nc-stone); border:1px solid var(--nc-border); padding:40px; display:flex; flex-direction:column; justify-content:space-between; }
    .nc-testi-card p { font-family:'DM Serif Display',serif; font-size:1.35rem; font-style:italic; line-height:1.6; margin:0 0 25px; }
    .nc-testi-author strong { display:block; font-size:.95rem; font-weight:600; }
    .nc-testi-author span { color:var(--nc-muted); font-size:.8rem; letter-spacing:.05em; }

    /* FAQ */
    .nc-faq-grid { display:grid; grid-template-columns:1fr; gap:16px; max-width:900px; margin:0 auto; }
    .nc-faq-item { background:var(--nc-stone); border:1px solid var(--nc-border); padding:24px 30px; }
    .nc-faq-item h4 { font-size:1.1rem; font-weight:600; margin:0 0 8px; }
    .nc-faq-item p { color:var(--nc-muted); font-size:.95rem; line-height:1.7; margin:0; }

    /* Inquiry Form */
    .nc-form-box { background:var(--nc-stone); border:1px solid var(--nc-border); padding:50px; max-width:900px; margin:0 auto; }
    .nc-form-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px; }
    .nc-form-group { display:flex; flex-direction:column; gap:8px; }
    .nc-form-group.full { grid-column:span 2; }
    .nc-form-group label { font-size:.78rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--nc-ink); }
    .nc-form-group input, .nc-form-group select, .nc-form-group textarea { padding:14px 18px; background:var(--nc-bg); border:1px solid var(--nc-border); color:var(--nc-ink); font-family:'Manrope',sans-serif; font-size:.95rem; }
    .nc-form-group input:focus, .nc-form-group select:focus, .nc-form-group textarea:focus { outline:none; border-color:var(--nc-accent); }

    /* Footer */
    .nc-footer { border-top:1px solid var(--nc-border); background:#202722; color:#B0B5B1; padding:80px 0 40px; font-size:.9rem; }
    .nc-footer-grid { display:grid; grid-template-columns:1.5fr 1fr 1fr 1fr; gap:50px; margin-bottom:50px; }
    .nc-footer h4 { color:#FFFFFF; font-family:'DM Serif Display',serif; font-size:1.1rem; margin:0 0 16px; letter-spacing:.1em; }
    .nc-footer a { display:block; color:#B0B5B1; text-decoration:none; margin-bottom:10px; transition:color .2s; }
    .nc-footer a:hover { color:var(--nc-accent); }
    .nc-footer-bottom { border-top:1px solid #313A33; padding-top:25px; display:flex; justify-content:space-between; align-items:center; font-size:.78rem; color:#848B87; }
    
    .nc-demo-bar { background:#202722; color:#E2E8F0; padding:10px 24px; font-size:.78rem; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #313A33; }
    .nc-demo-bar a { color:#A77D50; text-decoration:none; font-weight:600; }

    @media(max-width:1024px) { .nc-proj-grid, .nc-overview, .nc-caps-grid, .nc-ind-grid, .nc-process-grid, .nc-testimonials, .nc-footer-grid, .nc-hero-grid, .nc-stats, .nc-form-grid { grid-template-columns:1fr; } .nc-menu { display:none; } }
</style>
@endsection

@section('content')
<div class="nc-demo-bar">
    <span>💡 <strong>Demo Template Preview:</strong> Northline Advisory (Modern Corporate Editorial B2B Consulting)</span>
    <div>
        <a href="{{ $galleryUrl }}">← Back to Design Gallery</a> | 
        <a href="{{ $mainUrl }}">Juki Website Services</a>
    </div>
</div>

<main class="nc-page">
    <nav class="nc-nav">
        <div class="nc-container nc-nav-inner">
            <a href="{{ $canonicalUrl }}" class="nc-logo">
                Northline
                <span>Advisory & Execution</span>
            </a>
            <div class="nc-menu">
                <a href="#about">About</a>
                <a href="#capabilities">Capabilities</a>
                <a href="#industries">Industries</a>
                <a href="#projects">Projects</a>
                <a href="#process">Process</a>
                <a href="#faq">FAQ</a>
                <a href="#inquiry" class="nc-nav-cta">Contact ↗</a>
            </div>
        </div>
    </nav>

    <header class="nc-hero">
        <div class="nc-container">
            <div class="nc-hero-top">
                <span class="nc-hero-kicker">Strategic Business Partner · Est. 2008</span>
                <span class="nc-hero-kicker">Jakarta & Singapore</span>
            </div>
            <h1>Building better businesses through <em>clarity and execution.</em></h1>
            <div class="nc-hero-grid">
                <p>We help ambitious organizations solve complex operational challenges through integrated business consulting, strategic planning, and operational excellence.</p>
                <div class="nc-hero-actions">
                    <a href="#inquiry" class="nc-btn nc-btn-primary">Discuss a Project →</a>
                    <a href="#capabilities" class="nc-btn nc-btn-outline">Explore Capabilities ↗</a>
                </div>
            </div>
            <img src="{{ $projects[0]['img'] }}" alt="Northline Corporate Advisory Practice" class="nc-hero-img" width="1200" height="760" fetchpriority="high">
        </div>
    </header>

    <div class="nc-container">
        <div class="nc-stats">
            @foreach($stats as $st)
            <div class="nc-stat-item">
                <div class="num">{{ $st['num'] }}</div>
                <div class="lbl">{{ $st['lbl'] }}</div>
                <div class="sub">{{ $st['sub'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <section id="about" class="nc-section">
        <div class="nc-container nc-overview">
            <div>
                <span style="font-size:.75rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--nc-accent);">Who We Are</span>
                <h2>Experience built on understanding. Results shaped by execution.</h2>
                <p>Northline Advisory is an independent management consulting and strategic execution firm partnering with mid-market enterprises and industrial conglomerates.</p>
                <p>We bridge the critical gap between high-level advisory and hands-on operational delivery, ensuring every strategic roadmap translates into quantifiable business impact.</p>
            </div>
            <div>
                <img src="{{ $projects[1]['img'] }}" alt="Northline Executive Team" width="600" height="500" style="width:100%; border:1px solid var(--nc-border); display:block;">
            </div>
        </div>
    </section>

    <section id="capabilities" class="nc-section" style="background:var(--nc-stone); border-top:1px solid var(--nc-border); border-bottom:1px solid var(--nc-border);">
        <div class="nc-container">
            <div class="nc-section-header">
                <h2>Core Capabilities</h2>
                <span>02 — Advisory & Execution</span>
            </div>
            <div class="nc-caps-grid">
                @foreach($capabilities as $cap)
                <div class="nc-cap-card">
                    <div class="num">{{ $cap['num'] }}</div>
                    <h3>{{ $cap['title'] }}</h3>
                    <p>{{ $cap['desc'] }}</p>
                    <span class="nc-cap-scope">Scope: {{ $cap['scope'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="industries" class="nc-section">
        <div class="nc-container">
            <div class="nc-section-header">
                <h2>Industries We Serve</h2>
                <span>03 — Sector Expertise</span>
            </div>
            <div class="nc-ind-grid">
                @foreach($industries as $ind)
                <div class="nc-ind-card">
                    <h3>{{ $ind['name'] }}</h3>
                    <p>{{ $ind['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="projects" class="nc-section" style="background:var(--nc-stone); border-top:1px solid var(--nc-border); border-bottom:1px solid var(--nc-border);">
        <div class="nc-container">
            <div class="nc-section-header">
                <h2>Selected Case Studies</h2>
                <span>04 — Proven Impact</span>
            </div>
            <div class="nc-proj-grid">
                @foreach($projects as $proj)
                <div class="nc-proj-card">
                    <img src="{{ $proj['img'] }}" alt="{{ $proj['name'] }}" width="600" height="320">
                    <div class="nc-proj-meta">
                        <span>{{ $proj['type'] }}</span>
                        <span>{{ $proj['loc'] }} · {{ $proj['year'] }}</span>
                    </div>
                    <span class="nc-proj-impact">{{ $proj['impact'] }}</span>
                    <h3>{{ $proj['name'] }}</h3>
                    <p>{{ $proj['desc'] }}</p>
                    <a href="{{ $whatsappUrl }}" class="nc-btn nc-btn-outline" style="padding:10px 20px; font-size:.75rem;">Discuss Similar Challenge →</a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="process" class="nc-section">
        <div class="nc-container">
            <div class="nc-section-header">
                <h2>Our Advisory Process</h2>
                <span>05 — Methodology</span>
            </div>
            <div class="nc-process-grid">
                @foreach($process as $proc)
                <div class="nc-process-step">
                    <div class="step-num">{{ $proc['num'] }}</div>
                    <h4>{{ $proc['title'] }}</h4>
                    <p>{{ $proc['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="nc-section" style="background:var(--nc-stone); border-top:1px solid var(--nc-border); border-bottom:1px solid var(--nc-border);">
        <div class="nc-container">
            <div class="nc-section-header">
                <h2>Client Testimonials</h2>
                <span>06 — Trust & Proof</span>
            </div>
            <div class="nc-testimonials">
                @foreach($testimonials as $t)
                <div class="nc-testi-card">
                    <p>“{{ $t['quote'] }}”</p>
                    <div class="nc-testi-author">
                        <strong>{{ $t['author'] }}</strong>
                        <span>{{ $t['role'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="faq" class="nc-section">
        <div class="nc-container">
            <div class="nc-section-header">
                <h2>Frequently Asked Questions</h2>
                <span>07 — Advisory FAQ</span>
            </div>
            <div class="nc-faq-grid">
                @foreach($faq as $item)
                <div class="nc-faq-item">
                    <h4>{{ $item['q'] }}</h4>
                    <p>{{ $item['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="inquiry" class="nc-section" style="background:var(--nc-stone); border-top:1px solid var(--nc-border);">
        <div class="nc-container">
            <div class="nc-section-header">
                <h2>Project Inquiry</h2>
                <span>08 — Start a Conversation</span>
            </div>
            <div class="nc-form-box">
                <p style="color:var(--nc-muted); margin-bottom:30px; line-height:1.7;">Have a business challenge worth solving? Tell us about your goals, operational scope, and timeline. Our partners will respond within 24 hours.</p>
                <form action="{{ $whatsappUrl }}" method="GET" target="_blank">
                    <div class="nc-form-grid">
                        <div class="nc-form-group">
                            <label>Your Name *</label>
                            <input type="text" placeholder="e.g. Hendra Gunawan" required>
                        </div>
                        <div class="nc-form-group">
                            <label>Company / Organization *</label>
                            <input type="text" placeholder="e.g. PT Industri Prima" required>
                        </div>
                        <div class="nc-form-group">
                            <label>Email Address *</label>
                            <input type="email" placeholder="hendra@industriprima.com" required>
                        </div>
                        <div class="nc-form-group">
                            <label>Primary Need *</label>
                            <select required>
                                <option value="">Select advisory scope...</option>
                                <option>Business Consulting & Strategy</option>
                                <option>Project Management & PMO</option>
                                <option>Technology Solutions & Cloud</option>
                                <option>Strategic Development & M&A</option>
                            </select>
                        </div>
                        <div class="nc-form-group full">
                            <label>Project Scope & Objectives *</label>
                            <textarea rows="4" placeholder="Describe your current business challenge, target timeline, and expectations..." required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="nc-btn nc-btn-primary" style="width:100%; padding:16px;">Submit Project Inquiry →</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="nc-footer">
        <div class="nc-container">
            <div class="nc-footer-grid">
                <div>
                    <h4>Northline Advisory</h4>
                    <p style="margin-top:15px; line-height:1.7;">Independent management consulting and strategic execution firm helping enterprises solve complex operational challenges.</p>
                </div>
                <div>
                    <h4>Navigation</h4>
                    <a href="#about">About</a>
                    <a href="#capabilities">Capabilities</a>
                    <a href="#industries">Industries</a>
                    <a href="#projects">Projects</a>
                </div>
                <div>
                    <h4>Cross Links</h4>
                    <a href="{{ $categoryUrl }}">Company Profile Categories</a>
                    <a href="{{ $galleryUrl }}">All Design Concepts</a>
                    <a href="{{ $mainUrl }}">Website Services</a>
                </div>
                <div>
                    <h4>Advisory Desk</h4>
                    <a href="{{ $whatsappUrl }}">WhatsApp Consultation</a>
                    <a href="#inquiry">Submit Inquiry Form</a>
                    <a href="{{ $whatsappUrl }}">Book Executive Call</a>
                </div>
            </div>
            <div class="nc-footer-bottom">
                <span>© {{ date('Y') }} Northline Advisory. All rights reserved.</span>
                <span>Modern Corporate Editorial Concept • Juki SEOFAST Showcase</span>
            </div>
        </div>
    </footer>
</main>
<script>
document.querySelectorAll('.nc-cap-card, .nc-ind-card, .nc-proj-card, .nc-process-step, .nc-faq-item').forEach((el) => {
    el.style.opacity = '0'; el.style.transform = 'translateY(15px)';
    const reveal = () => { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; el.style.transition = 'opacity .45s ease, transform .45s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .1 }).observe(el);
});
</script>
@endsection
