@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/b2b-capability');
    $heroImage = asset('assets/website-designs/aurelia-editorial.svg');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Aurelia Studio, saya tertarik menjadwalkan konsultasi arsitektur dan interior.');

    $projects = [
        ['num' => '01', 'type' => 'RESIDENTIAL', 'name' => 'The Monolith Residence', 'loc' => 'Jakarta Selatan', 'year' => '2025', 'desc' => 'An exploration of exposed concrete, natural light, and private landscape.'],
        ['num' => '02', 'type' => 'COMMERCIAL', 'name' => 'Senopati Private Gallery', 'loc' => 'Jakarta Pusat', 'year' => '2026', 'desc' => 'Travertine walls, black steel detailing, and museum-grade illumination.'],
        ['num' => '03', 'type' => 'HOSPITALITY', 'name' => 'Uluwatu Cliff Pavilion', 'loc' => 'Bali', 'year' => '2025', 'desc' => 'Cantilevered limestone structure overlooking the Indian Ocean.'],
        ['num' => '04', 'type' => 'HERITAGE', 'name' => 'Menteng Executive Office', 'loc' => 'Jakarta Pusat', 'year' => '2024', 'desc' => 'Colonial restoration infused with warm teak joinery and austere minimalism.'],
    ];

    $services = [
        ['num' => '01.', 'name' => 'Architecture Design', 'desc' => 'Residential and commercial architectural planning with rigorous spatial proportions.'],
        ['num' => '02.', 'name' => 'Interior Design', 'desc' => 'Bespoke interior concepts, material curation, and custom furniture detailing.'],
        ['num' => '03.', 'name' => 'Landscape Design', 'desc' => 'Outdoor spaces, dry gardens, hardscape integration, and reflection ponds.'],
        ['num' => '04.', 'name' => 'Project Management', 'desc' => 'End-to-end construction coordination and meticulous quality assurance.'],
    ];

    $process = [
        ['num' => '01', 'title' => 'Discovery & Consultation', 'desc' => 'Understanding your spatial philosophy, lifestyle or operational requirements, site orientation, and budget expectations.'],
        ['num' => '02', 'title' => 'Concept Development', 'desc' => 'Crafting foundational architectural volumes, moodboards, and spatial narrative.'],
        ['num' => '03', 'title' => 'Design Development', 'desc' => 'Refining 3D visualisations, structural integration, and material palettes.'],
        ['num' => '04', 'title' => 'Technical Documentation', 'desc' => 'Issuing comprehensive construction drawings and engineering specifications.'],
        ['num' => '05', 'title' => 'Project Execution', 'desc' => 'On-site coordination, artisan supervision, and final handover.'],
    ];

    $testimonials = [
        ['quote' => 'Aurelia Studio transformed our property into a monumental sanctuary of light and concrete. Their attention to detail is truly peerless.', 'author' => 'Dr. Hendra Wirawan', 'role' => 'Principal Investor, Jakarta'],
        ['quote' => 'The spatial clarity and material honesty brought to our corporate headquarters exceeded every expectation we had.', 'author' => 'Clara Setiawan', 'role' => 'Managing Director, Senopati Group'],
    ];

    $faq = [
        ['q' => 'How does the architectural design process begin?', 'a' => 'The process starts with an initial consultation to understand the project scope, location, design objectives, and budget.'],
        ['q' => 'Do you provide construction management?', 'a' => 'Yes, we oversee the execution phase to ensure exact adherence to architectural specifications and material quality.'],
        ['q' => 'How long does a typical project take?', 'a' => 'Concept to technical drawings typically spans 3 to 6 months depending on scale and complexity.'],
    ];

    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Aurelia Studio — Editorial Luxury Architecture & Interior')
@section('meta_description', 'Aurelia Studio editorial architecture practice. Monumental minimalist design, warm ivory palette, Cormorant Garamond typography, and selected portfolio works.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Aurelia Studio Editorial',
        'description' => 'Editorial luxury architecture and interior practice in Jakarta and Bali.',
        'url' => $canonicalUrl, 'image' => $heroImage,
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Manrope:wght@300;400;500;600;700&display=swap');
    body:has(.ae-page) > header.glass-nav, body:has(.ae-page) > footer, body:has(.ae-page) > .glow-orb { display:none; }
    .ae-page { --ae-bg:#F3F0E9; --ae-ink:#242521; --ae-muted:#66645E; --ae-accent:#A58B68; --ae-stone:#D9D3C8; --ae-white:#FFFFFF; --ae-border:#E5E1D8; color:var(--ae-ink); background:var(--ae-bg); font-family:'Manrope',sans-serif; }
    .ae-page h1, .ae-page h2, .ae-page h3, .ae-page .serif { font-family:'Cormorant Garamond',serif; }
    .ae-container { width:min(1280px, calc(100% - 64px)); margin-inline:auto; }
    .ae-nav { position:sticky; top:0; z-index:40; background:rgba(243,240,233,0.92); border-bottom:1px solid var(--ae-border); backdrop-filter:blur(12px); }
    .ae-nav-inner { display:flex; align-items:center; justify-content:space-between; height:80px; }
    .ae-logo { font-family:'Cormorant Garamond',serif; font-size:1.35rem; font-weight:700; letter-spacing:.18em; color:var(--ae-ink); text-decoration:none; text-transform:uppercase; display:flex; flex-direction:column; line-height:1.1; }
    .ae-logo span { font-family:'Manrope',sans-serif; font-size:.6rem; letter-spacing:.25em; color:var(--ae-muted); font-weight:600; margin-top:3px; }
    .ae-menu { display:flex; align-items:center; gap:32px; }
    .ae-menu a { color:var(--ae-muted); font-size:.82rem; font-weight:500; letter-spacing:.08em; text-decoration:none; text-transform:uppercase; transition:color .2s; }
    .ae-menu a:hover { color:var(--ae-accent); }
    .ae-nav-cta { padding:10px 20px; background:var(--ae-ink); color:var(--ae-white); font-size:.75rem; font-weight:600; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; transition:background .2s; }
    .ae-nav-cta:hover { background:var(--ae-accent); }
    .ae-hero { padding:70px 0 90px; }
    .ae-hero-top { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:30px; }
    .ae-hero-kicker { font-size:.75rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--ae-accent); }
    .ae-hero h1 { font-size:clamp(2.8rem, 5.5vw, 5.5rem); font-weight:500; line-height:1.02; letter-spacing:-.02em; margin:0 0 24px; max-width:900px; }
    .ae-hero h1 em { font-style:italic; font-family:'Cormorant Garamond',serif; color:var(--ae-accent); }
    .ae-hero-grid { display:grid; grid-template-columns:1fr 340px; gap:60px; align-items:end; margin-bottom:40px; }
    .ae-hero p { color:var(--ae-muted); font-size:1.1rem; line-height:1.75; margin:0; }
    .ae-hero-actions { display:flex; gap:16px; flex-wrap:wrap; }
    .ae-btn { display:inline-flex; align-items:center; justify-content:center; padding:15px 28px; font-size:.78rem; font-weight:600; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; transition:all .2s; }
    .ae-btn-primary { background:var(--ae-accent); color:var(--ae-white); }
    .ae-btn-primary:hover { opacity:.9; transform:translateY(-1px); }
    .ae-btn-outline { background:transparent; border:1px solid var(--ae-ink); color:var(--ae-ink); }
    .ae-btn-outline:hover { background:var(--ae-ink); color:var(--ae-white); }
    .ae-hero-img { width:100%; border:1px solid var(--ae-border); display:block; height:520px; object-fit:cover; }
    .ae-stats { display:grid; grid-template-columns:repeat(4, 1fr); border-top:1px solid var(--ae-border); border-bottom:1px solid var(--ae-border); padding:40px 0; margin:80px 0; }
    .ae-stat-item .num { font-family:'Cormorant Garamond',serif; font-size:3rem; font-weight:600; color:var(--ae-accent); line-height:1; }
    .ae-stat-item .lbl { font-size:.75rem; font-weight:600; letter-spacing:.15em; text-transform:uppercase; color:var(--ae-muted); margin-top:8px; }
    .ae-section { padding:100px 0; }
    .ae-section-header { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:50px; border-bottom:1px solid var(--ae-border); padding-bottom:20px; }
    .ae-section-header h2 { font-size:clamp(2.2rem, 3.5vw, 3.8rem); font-weight:500; margin:0; }
    .ae-section-header span { font-size:.75rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--ae-accent); }
    .ae-portfolio-grid { display:grid; grid-template-columns:1fr 1fr; gap:40px; }
    .ae-portfolio-card { background:var(--ae-stone); border:1px solid var(--ae-border); padding:30px; transition:transform .3s; }
    .ae-portfolio-card:hover { transform:translateY(-4px); }
    .ae-portfolio-card img { width:100%; height:320px; object-fit:cover; margin-bottom:20px; border:1px solid var(--ae-border); }
    .ae-portfolio-meta { display:flex; justify-content:space-between; font-size:.75rem; font-weight:600; letter-spacing:.12em; text-transform:uppercase; color:var(--ae-accent); margin-bottom:10px; }
    .ae-portfolio-card h3 { font-size:1.6rem; font-weight:500; margin:0 0 10px; }
    .ae-portfolio-card p { color:var(--ae-muted); font-size:.95rem; line-height:1.6; margin:0 0 20px; }
    .ae-portfolio-card a { display:inline-flex; align-items:center; gap:8px; color:var(--ae-ink); font-size:.78rem; font-weight:600; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; }
    .ae-portfolio-card a:hover { color:var(--ae-accent); }
    .ae-split { display:grid; grid-template-columns:1fr 1fr; gap:70px; align-items:center; }
    .ae-split h2 { font-size:clamp(2.2rem, 3.5vw, 3.8rem); font-weight:500; margin:0 0 20px; line-height:1.15; }
    .ae-split p { color:var(--ae-muted); font-size:1.05rem; line-height:1.8; margin:0 0 20px; }
    .ae-principles { display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; margin-top:40px; }
    .ae-principle-box { background:var(--ae-stone); border:1px solid var(--ae-border); padding:24px; }
    .ae-principle-box h4 { font-size:1.1rem; font-weight:600; margin:0 0 8px; }
    .ae-principle-box p { font-size:.88rem; color:var(--ae-muted); margin:0; line-height:1.6; }
    .ae-services-grid { display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; }
    .ae-service-box { background:var(--ae-stone); border:1px solid var(--ae-border); padding:30px 24px; }
    .ae-service-box .num { font-family:'Cormorant Garamond',serif; font-size:2rem; font-weight:600; color:var(--ae-accent); margin-bottom:15px; }
    .ae-service-box h3 { font-size:1.25rem; font-weight:600; margin:0 0 10px; }
    .ae-service-box p { color:var(--ae-muted); font-size:.9rem; line-height:1.6; margin:0; }
    .ae-process-grid { display:grid; grid-template-columns:repeat(5, 1fr); gap:16px; margin-top:40px; }
    .ae-process-step { background:var(--ae-stone); border:1px solid var(--ae-border); padding:24px 20px; }
    .ae-process-step .step-num { font-family:'Cormorant Garamond',serif; font-size:1.5rem; color:var(--ae-accent); font-weight:700; margin-bottom:12px; }
    .ae-process-step h4 { font-size:1rem; font-weight:600; margin:0 0 8px; }
    .ae-process-step p { color:var(--ae-muted); font-size:.84rem; line-height:1.5; margin:0; }
    .ae-testimonials { display:grid; grid-template-columns:1fr 1fr; gap:30px; }
    .ae-testimonial-card { background:var(--ae-stone); border:1px solid var(--ae-border); padding:40px; display:flex; flex-direction:column; justify-content:space-between; }
    .ae-testimonial-card p { font-family:'Cormorant Garamond',serif; font-size:1.3rem; font-style:italic; line-height:1.6; margin:0 0 25px; }
    .ae-testimonial-author strong { display:block; font-size:.95rem; font-weight:600; }
    .ae-testimonial-author span { color:var(--ae-muted); font-size:.8rem; letter-spacing:.05em; }
    .ae-faq-grid { display:grid; grid-template-columns:1fr; gap:16px; max-width:900px; margin:0 auto; }
    .ae-faq-item { background:var(--ae-stone); border:1px solid var(--ae-border); padding:24px 30px; }
    .ae-faq-item h4 { font-size:1.1rem; font-weight:600; margin:0 0 8px; }
    .ae-faq-item p { color:var(--ae-muted); font-size:.95rem; line-height:1.7; margin:0; }
    .ae-footer { border-top:1px solid var(--ae-border); background:#1A1B18; color:#A3A19B; padding:80px 0 40px; font-size:.9rem; }
    .ae-footer-grid { display:grid; grid-template-columns:1.5fr 1fr 1fr 1fr; gap:50px; margin-bottom:50px; }
    .ae-footer h4 { color:#FFFFFF; font-family:'Cormorant Garamond',serif; font-size:1.1rem; margin:0 0 16px; letter-spacing:.1em; }
    .ae-footer a { display:block; color:#A3A19B; text-decoration:none; margin-bottom:10px; transition:color .2s; }
    .ae-footer a:hover { color:var(--ae-accent); }
    .ae-footer-bottom { border-top:1px solid #2E2F2B; padding-top:25px; display:flex; justify-content:space-between; align-items:center; font-size:.78rem; color:#73716B; }
    @media(max-width:1024px) { .ae-portfolio-grid, .ae-split, .ae-services-grid, .ae-process-grid, .ae-testimonials, .ae-footer-grid, .ae-hero-grid, .ae-stats, .ae-principles { grid-template-columns:1fr; } .ae-menu { display:none; } }
</style>
@endsection

@section('content')
<main class="ae-page">
    <nav class="ae-nav">
        <div class="ae-container ae-nav-inner">
            <a href="{{ $canonicalUrl }}" class="ae-logo">
                Aurelia Studio
                <span>Architecture Practice</span>
            </a>
            <div class="ae-menu">
                <a href="#projects">Projects</a>
                <a href="#philosophy">Philosophy</a>
                <a href="#services">Services</a>
                <a href="#process">Process</a>
                <a href="#faq">FAQ</a>
                <a href="{{ $whatsappUrl }}" class="ae-nav-cta">Let's Talk ↗</a>
            </div>
        </div>
    </nav>

    <header class="ae-hero">
        <div class="ae-container">
            <div class="ae-hero-top">
                <span class="ae-hero-kicker">Architecture & Interior Practice</span>
                <span class="ae-hero-kicker">Jakarta & Bali, Indonesia</span>
            </div>
            <h1>Spaces designed to <em>stand beyond time.</em></h1>
            <div class="ae-hero-grid">
                <p>We create architectural experiences through material honesty, rigorous proportion, natural light, and thoughtful craftsmanship.</p>
                <div class="ae-hero-actions">
                    <a href="{{ $whatsappUrl }}" class="ae-btn ae-btn-primary">Discuss Your Project →</a>
                    <a href="#projects" class="ae-btn ae-btn-outline">Explore Works ↗</a>
                </div>
            </div>
            <img src="{{ $heroImage }}" alt="Aurelia Studio Editorial Luxury Architecture" class="ae-hero-img" width="1200" height="760" fetchpriority="high">
        </div>
    </header>

    <div class="ae-container">
        <div class="ae-stats">
            <div class="ae-stat-item">
                <div class="num">14+</div>
                <div class="lbl">Years of Practice</div>
            </div>
            <div class="ae-stat-item">
                <div class="num">65+</div>
                <div class="lbl">Completed Projects</div>
            </div>
            <div class="ae-stat-item">
                <div class="num">08</div>
                <div class="lbl">Design Awards</div>
            </div>
            <div class="ae-stat-item">
                <div class="num">100%</div>
                <div class="lbl">Bespoke Design</div>
            </div>
        </div>
    </div>

    <section id="projects" class="ae-section">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Selected Works</h2>
                <span>01 — Portfolio</span>
            </div>
            <div class="ae-portfolio-grid">
                @foreach($projects as $proj)
                <div class="ae-portfolio-card">
                    <img src="{{ $heroImage }}" alt="{{ $proj['name'] }}" width="600" height="320">
                    <div class="ae-portfolio-meta">
                        <span>{{ $proj['num'] }} — {{ $proj['type'] }}</span>
                        <span>{{ $proj['loc'] }} · {{ $proj['year'] }}</span>
                    </div>
                    <h3>{{ $proj['name'] }}</h3>
                    <p>{{ $proj['desc'] }}</p>
                    <a href="{{ $whatsappUrl }}">Explore project ↗</a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="philosophy" class="ae-section" style="background:var(--ae-stone); border-top:1px solid var(--ae-border); border-bottom:1px solid var(--ae-border);">
        <div class="ae-container ae-split">
            <div>
                <span style="font-size:.75rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--ae-accent);">Spatial Philosophy</span>
                <h2>Architecture is not about filling space. It is about giving space meaning.</h2>
                <p>We believe that true luxury in the modern era is absolute tranquility. Every line drawn by Aurelia Studio is dedicated to filtering visual noise, welcoming natural light as a primary structural element, and employing materials that grow richer with time.</p>
                <p>Our approach prioritizes grounded monumental proportions, passive energy efficiency, and meticulous craftsmanship.</p>
                <div class="ae-principles">
                    <div class="ae-principle-box">
                        <h4>Material Honesty</h4>
                        <p>Authentic, raw materials.</p>
                    </div>
                    <div class="ae-principle-box">
                        <h4>Spatial Clarity</h4>
                        <p>Proportion and measured function.</p>
                    </div>
                    <div class="ae-principle-box">
                        <h4>Timeless Design</h4>
                        <p>Free from fleeting trends.</p>
                    </div>
                </div>
            </div>
            <div>
                <img src="{{ $heroImage }}" alt="Aurelia Studio Design Philosophy" width="600" height="700" style="width:100%; border:1px solid var(--ae-border); display:block;">
            </div>
        </div>
    </section>

    <section id="services" class="ae-section">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Expertise & Services</h2>
                <span>02 — Scope of Work</span>
            </div>
            <div class="ae-services-grid">
                @foreach($services as $srv)
                <div class="ae-service-box">
                    <div class="num">{{ $srv['num'] }}</div>
                    <h3>{{ $srv['name'] }}</h3>
                    <p>{{ $srv['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="process" class="ae-section" style="background:var(--ae-stone); border-top:1px solid var(--ae-border);">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Our Design Process</h2>
                <span>03 — Workflow</span>
            </div>
            <p style="color:var(--ae-muted); max-width:650px; margin-bottom:40px;">A transparent, rigorous 5-stage methodology designed to bring complex architectural visions into reality with precision.</p>
            <div class="ae-process-grid">
                @foreach($process as $proc)
                <div class="ae-process-step">
                    <div class="step-num">{{ $proc['num'] }}</div>
                    <h4>{{ $proc['title'] }}</h4>
                    <p>{{ $proc['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ae-section">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Client Testimonials</h2>
                <span>04 — Trust</span>
            </div>
            <div class="ae-testimonials">
                @foreach($testimonials as $t)
                <div class="ae-testimonial-card">
                    <p>“{{ $t['quote'] }}”</p>
                    <div class="ae-testimonial-author">
                        <strong>{{ $t['author'] }}</strong>
                        <span>{{ $t['role'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="faq" class="ae-section" style="background:var(--ae-stone); border-top:1px solid var(--ae-border);">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Frequently Asked Questions</h2>
                <span>05 — Inquiry FAQ</span>
            </div>
            <div class="ae-faq-grid">
                @foreach($faq as $item)
                <div class="ae-faq-item">
                    <h4>{{ $item['q'] }}</h4>
                    <p>{{ $item['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section style="padding:120px 0; background:var(--ae-ink); color:var(--ae-white); text-align:center;">
        <div class="ae-container" style="max-width:750px;">
            <span style="color:var(--ae-accent); font-size:.75srem; font-weight:700; letter-spacing:.25em; text-transform:uppercase;">Private Commission</span>
            <h2 class="serif" style="font-size:clamp(2.4rem, 4.5vw, 4.2rem); font-weight:500; margin:20px 0 25px;">Let's Create Something Timeless.</h2>
            <p style="color:#A3A19B; font-size:1.08rem; line-height:1.75; margin-bottom:35px;">Every remarkable space begins with a conversation. Tell us about your vision, and let's explore what's possible.</p>
            <a href="{{ $whatsappUrl }}" class="ae-btn ae-btn-primary" style="padding:18px 36px; font-size:.82rem;">Schedule a Private Consultation →</a>
        </div>
    </section>

    <footer class="ae-footer">
        <div class="ae-container">
            <div class="ae-footer-grid">
                <div>
                    <h4>Aurelia Studio</h4>
                    <p style="margin-top:15px; line-height:1.7;">Editorial architecture and interior practice based in Jakarta and Bali, designing monumental residential and commercial spaces.</p>
                </div>
                <div>
                    <h4>Navigation</h4>
                    <a href="#projects">Projects</a>
                    <a href="#philosophy">Philosophy</a>
                    <a href="#services">Services</a>
                    <a href="#process">Process</a>
                </div>
                <div>
                    <h4>Cross Links</h4>
                    <a href="{{ $categoryUrl }}">Company Profile Categories</a>
                    <a href="{{ $galleryUrl }}">All Design Concepts</a>
                    <a href="{{ $mainUrl }}">Website Services</a>
                </div>
                <div>
                    <h4>Studio Desk</h4>
                    <a href="{{ $whatsappUrl }}">WhatsApp Consultation</a>
                    <a href="{{ $whatsappUrl }}">Request Portfolio PDF</a>
                    <a href="{{ $whatsappUrl }}">Inquire Project</a>
                </div>
            </div>
            <div class="ae-footer-bottom">
                <span>© {{ date('Y') }} Aurelia Studio. All rights reserved.</span>
                <span>Editorial Luxury Architecture Concept • Juki SEOFAST Showcase</span>
            </div>
        </div>
    </footer>
</main>
<script>
document.querySelectorAll('.ae-portfolio-card, .ae-service-box, .ae-process-step, .ae-faq-item').forEach((el) => {
    el.style.opacity = '0'; el.style.transform = 'translateY(15px)';
    const reveal = () => { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; el.style.transition = 'opacity .45s ease, transform .45s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .1 }).observe(el);
});
</script>
@endsection
