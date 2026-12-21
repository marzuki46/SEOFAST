@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $mainUrl = url('/jasa/website');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/b2b-capability');
    
    $heroImage = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1400&q=80';
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Aurelia Studio, saya ingin mendiskusikan kebutuhan proyek arsitektur dan interior B2B.');

    $projects = [
        [
            'id' => 'monolith', 
            'num' => '01', 
            'type' => 'RESIDENTIAL', 
            'name' => 'The Monolith Residence', 
            'loc' => 'Jakarta Selatan', 
            'year' => '2025', 
            'area' => '650 m²', 
            'scope' => 'Architecture & Interior', 
            'desc' => 'An exploration of exposed concrete, natural light voids, and private dry landscape.',
            'img' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
            'client_brief' => 'The client commissioned Aurelia Studio to create a monumental private sanctuary that integrates raw concrete architecture with seamless tropical microclimates. The brief required high privacy, unobstructed sightlines, and durable materials that withstand coastal humidity.',
            'concept' => 'We designed a series of interlocking volumes separated by reflection ponds and vertical light wells. This creates natural cross-ventilation and dramatic play of shadows throughout the day.',
            'material' => 'Board-formed exposed concrete, local Sukabumi stone, sustainable teak joinery, and custom blackened steel framing.'
        ],
        [
            'id' => 'senopati', 
            'num' => '02', 
            'type' => 'COMMERCIAL', 
            'name' => 'Senopati Private Gallery', 
            'loc' => 'Jakarta Pusat', 
            'year' => '2026', 
            'area' => '820 m²', 
            'scope' => 'Full Design & Build', 
            'desc' => 'Travertine walls, black steel detailing, and museum-grade climate illumination.',
            'img' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=80',
            'client_brief' => 'To design a high-security, acoustically balanced private art gallery and executive reception hall in the heart of Senopati commercial district.',
            'concept' => 'Layered travertine stone facades with recessed linear warm lighting that emphasizes texture and monumental scale.',
            'material' => 'Roman travertine, blackened structural steel, acoustic plaster, and museum-grade track lighting.'
        ],
        [
            'id' => 'uluwatu', 
            'num' => '03', 
            'type' => 'HOSPITALITY', 
            'name' => 'Uluwatu Cliff Pavilion', 
            'loc' => 'Bali', 
            'year' => '2025', 
            'area' => '1,400 m²', 
            'scope' => 'Master Plan & Architecture', 
            'desc' => 'Cantilevered limestone structure overlooking the Indian Ocean.',
            'img' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1200&q=80',
            'client_brief' => 'A luxury hospitality pavilion perched 70 meters above sea level, requiring structural engineering precision against severe wind loads.',
            'concept' => 'A striking 12-meter cantilever structure extending over the cliff edge, framing uninterrupted ocean horizons from every interior angle.',
            'material' => 'Local Palimanan limestone, marine-grade stainless steel, frameless structural low-iron glass, and weathered ironwood.'
        ],
        [
            'id' => 'menteng', 
            'num' => '04', 
            'type' => 'HERITAGE', 
            'name' => 'Menteng Executive Office', 
            'loc' => 'Jakarta Pusat', 
            'year' => '2024', 
            'area' => '950 m²', 
            'scope' => 'Restoration & Interior', 
            'desc' => 'Colonial restoration infused with warm teak joinery and austere minimalism.',
            'img' => 'https://images.unsplash.com/photo-1600566753376-12c8ab7fb75b?auto=format&fit=crop&w=1200&q=80',
            'client_brief' => 'Adaptive reuse of a 1920s Dutch colonial heritage building into a contemporary private investment headquarters.',
            'concept' => 'Preserving exterior heritage facade while carving out an ultra-minimalist interior core wrapped in warm vertical teak battens.',
            'material' => 'Restored brick masonry, recycled teak timber, terrazzo flooring, and brushed brass fixtures.'
        ],
    ];

    $capabilities = [
        ['num' => '01', 'title' => 'Architecture & Planning', 'desc' => 'Comprehensive architectural concepts, master planning, spatial programming, and rigorous technical documentation.'],
        ['num' => '02', 'title' => 'Interior & Material Curation', 'desc' => 'Bespoke interior concepts, material specifications, custom furniture detailing, and artisanal finishes.'],
        ['num' => '03', 'title' => 'Landscape & Environment', 'desc' => 'Outdoor environments, dry gardens, hardscape integration, and reflection ponds designed for microclimate harmony.'],
        ['num' => '04', 'title' => 'Integrated Project Delivery', 'desc' => 'End-to-end construction coordination, site monitoring, budget control, and meticulous quality assurance.'],
    ];

    $services = [
        ['num' => '01.', 'name' => 'Residential Architecture', 'desc' => 'Private luxury estates and urban villas designed with monumental minimalist rigor.'],
        ['num' => '02.', 'name' => 'Commercial Spaces', 'desc' => 'Corporate headquarters, executive offices, and private galleries that reflect brand prestige.'],
        ['num' => '03.', 'name' => 'Hospitality & Resorts', 'desc' => 'Cliffside pavilions, boutique resorts, and wellness sanctuaries tuned to landscape.'],
        ['num' => '04.', 'name' => 'Heritage Restoration', 'desc' => 'Careful modernization of historical structures while preserving architectural integrity.'],
    ];

    $process = [
        ['num' => '01', 'title' => 'Consultation & Briefing', 'desc' => 'Understanding your operational needs, business objectives, spatial vision, site orientation, and budget expectations.'],
        ['num' => '02', 'title' => 'Concept & Strategy', 'desc' => 'Developing foundational architectural volumes, massing studies, moodboards, and comprehensive spatial strategy.'],
        ['num' => '03', 'title' => 'Design Development', 'desc' => 'Refining 3D visualisations, structural engineering integration, material sample boards, and spatial flow.'],
        ['num' => '04', 'title' => 'Technical Documentation', 'desc' => 'Issuing comprehensive construction drawing packages, MEP integration, and detailed specifications.'],
        ['num' => '05', 'title' => 'Project Execution', 'desc' => 'On-site construction coordination, contractor supervision, quality inspections, and final handover.'],
    ];

    $testimonials = [
        ['quote' => 'Aurelia Studio transformed our property into a monumental sanctuary of light and concrete. Their attention to detail and commercial reliability is peerless.', 'author' => 'Dr. Hendra Wirawan', 'role' => 'Principal Investor, Jakarta'],
        ['quote' => 'The spatial clarity and material honesty brought to our corporate headquarters exceeded every expectation we had on schedule and budget.', 'author' => 'Clara Setiawan', 'role' => 'Managing Director, Senopati Group'],
    ];

    $faq = [
        ['q' => 'What types of projects does Aurelia Studio handle?', 'a' => 'We handle high-end residential estates, commercial headquarters, private galleries, boutique hospitality, and heritage restoration projects across Indonesia.'],
        ['q' => 'Do you provide architecture and interior design together?', 'a' => 'Yes. We believe in an integrated practice where exterior massing and interior spatial flow are conceived concurrently for absolute harmony.'],
        ['q' => 'Can you manage projects from concept to completion?', 'a' => 'Yes. Through our Integrated Project Delivery service, we manage everything from initial feasibility and schematics to on-site construction supervision.'],
        ['q' => 'What is the typical project timeline?', 'a' => 'Concept design through technical documentation typically spans 3 to 6 months. Construction duration varies based on scale, generally ranging from 12 to 24 months.'],
        ['q' => 'Do you work outside Jakarta and Bali?', 'a' => 'Yes. We routinely undertake selected commissions across major Indonesian regions and international destinations subject to feasibility review.'],
        ['q' => 'How is the project budget determined?', 'a' => 'Budgets are established during the initial briefing phase based on spatial program, material tier, structural complexity, and finish grade.'],
        ['q' => 'What information is needed for an initial consultation?', 'a' => 'Location details, land or building dimensions, target timeline, approximate budget, and your core spatial vision or brief.'],
        ['q' => 'How can we start a project with Aurelia Studio?', 'a' => 'You can connect directly with our studio desk via WhatsApp or by submitting the project inquiry form below to schedule a private meeting.'],
    ];

    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Aurelia Studio — Enterprise Architecture & Interior B2B Practice')
@section('meta_description', 'Aurelia Studio B2B enterprise architecture and interior practice. Comprehensive capabilities, detailed case studies, 5-stage workflow, and project inquiry.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Aurelia Studio Enterprise Practice',
        'description' => 'Enterprise architecture and interior design practice serving B2B and private clients.',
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
    
    .ae-nav { position:sticky; top:0; z-index:40; background:rgba(243,240,233,0.95); border-bottom:1px solid var(--ae-border); backdrop-filter:blur(12px); }
    .ae-nav-inner { display:flex; align-items:center; justify-content:space-between; height:80px; }
    .ae-logo { font-family:'Cormorant Garamond',serif; font-size:1.35rem; font-weight:700; letter-spacing:.18em; color:var(--ae-ink); text-decoration:none; text-transform:uppercase; display:flex; flex-direction:column; line-height:1.1; }
    .ae-logo span { font-family:'Manrope',sans-serif; font-size:.6rem; letter-spacing:.25em; color:var(--ae-muted); font-weight:600; margin-top:3px; }
    .ae-menu { display:flex; align-items:center; gap:28px; }
    .ae-menu a { color:var(--ae-muted); font-size:.8rem; font-weight:500; letter-spacing:.08em; text-decoration:none; text-transform:uppercase; transition:color .2s; }
    .ae-menu a:hover { color:var(--ae-accent); }
    .ae-nav-cta { padding:10px 20px; background:var(--ae-ink); color:var(--ae-white); font-size:.75rem; font-weight:600; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; transition:background .2s; }
    .ae-nav-cta:hover { background:var(--ae-accent); }
    
    .ae-hero { padding:70px 0 90px; }
    .ae-hero-top { display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:30px; }
    .ae-hero-kicker { font-size:.75rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; color:var(--ae-accent); }
    .ae-hero h1 { font-size:clamp(2.8rem, 5.5vw, 5.2rem); font-weight:500; line-height:1.03; letter-spacing:-.02em; margin:0 0 24px; max-width:950px; }
    .ae-hero h1 em { font-style:italic; font-family:'Cormorant Garamond',serif; color:var(--ae-accent); }
    .ae-hero-grid { display:grid; grid-template-columns:1fr 340px; gap:60px; align-items:end; margin-bottom:40px; }
    .ae-hero p { color:var(--ae-muted); font-size:1.08rem; line-height:1.75; margin:0; }
    .ae-hero-actions { display:flex; gap:16px; flex-wrap:wrap; }
    .ae-btn { display:inline-flex; align-items:center; justify-content:center; padding:15px 28px; font-size:.78rem; font-weight:600; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; transition:all .2s; cursor:pointer; }
    .ae-btn-primary { background:var(--ae-accent); color:var(--ae-white); }
    .ae-btn-primary:hover { opacity:.9; transform:translateY(-1px); }
    .ae-btn-outline { background:transparent; border:1px solid var(--ae-ink); color:var(--ae-ink); }
    .ae-btn-outline:hover { background:var(--ae-ink); color:var(--ae-white); }
    .ae-hero-img { width:100%; border:1px solid var(--ae-border); display:block; height:520px; object-fit:cover; }
    
    .ae-stats { display:grid; grid-template-columns:repeat(4, 1fr); border-top:1px solid var(--ae-border); border-bottom:1px solid var(--ae-border); padding:40px 0; margin:80px 0; }
    .ae-stat-item .num { font-family:'Cormorant Garamond',serif; font-size:3rem; font-weight:600; color:var(--ae-accent); line-height:1; }
    .ae-stat-item .lbl { font-size:.75rem; font-weight:600; letter-spacing:.15em; text-transform:uppercase; color:var(--ae-muted); margin-top:8px; }
    .ae-stat-item .sub { font-size:.7rem; color:#88857E; margin-top:2px; }
    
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
    .ae-portfolio-card-specs { display:grid; grid-template-columns:1fr 1fr; gap:10px; padding:15px 0; border-top:1px solid var(--ae-border); border-bottom:1px solid var(--ae-border); margin-bottom:20px; font-size:.8rem; }
    .ae-portfolio-card-specs span { color:var(--ae-muted); }
    .ae-portfolio-card-specs strong { display:block; color:var(--ae-ink); font-weight:600; }
    .ae-portfolio-links { display:flex; gap:16px; align-items:center; }
    .ae-portfolio-links a { font-size:.78rem; font-weight:600; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; }
    .ae-portfolio-links a.study { color:var(--ae-ink); }
    .ae-portfolio-links a.study:hover { color:var(--ae-accent); }
    .ae-portfolio-links a.wa { color:var(--ae-accent); }
    .ae-portfolio-links a.wa:hover { text-decoration:underline; }

    .ae-case-modal { display:none; position:fixed; inset:0; z-index:100; background:rgba(0,0,0,0.6); backdrop-filter:blur(5px); place-items:center; padding:20px; }
    .ae-case-modal:target { display:grid; }
    .ae-case-content { background:var(--ae-bg); border:1px solid var(--ae-border); max-width:850px; width:100%; max-height:90vh; overflow-y:auto; padding:50px; position:relative; }
    .ae-case-close { position:absolute; top:25px; right:25px; font-size:1.2rem; font-weight:700; color:var(--ae-ink); text-decoration:none; background:var(--ae-stone); width:36px; height:36px; display:grid; place-items:center; border:1px solid var(--ae-border); }
    .ae-case-content img { width:100%; height:340px; object-fit:cover; margin:20px 0; border:1px solid var(--ae-border); }

    .ae-split { display:grid; grid-template-columns:1fr 1fr; gap:70px; align-items:center; }
    .ae-split h2 { font-size:clamp(2.2rem, 3.5vw, 3.8rem); font-weight:500; margin:0 0 20px; line-height:1.15; }
    .ae-split p { color:var(--ae-muted); font-size:1.05rem; line-height:1.8; margin:0 0 20px; }
    .ae-principles { display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; margin-top:40px; }
    .ae-principle-box { background:var(--ae-stone); border:1px solid var(--ae-border); padding:24px; }
    .ae-principle-box h4 { font-size:1.1rem; font-weight:600; margin:0 0 8px; }
    .ae-principle-box p { font-size:.88rem; color:var(--ae-muted); margin:0; line-height:1.6; }

    .ae-caps-grid { display:grid; grid-template-columns:repeat(2, 1fr); gap:24px; }
    .ae-cap-card { background:var(--ae-stone); border:1px solid var(--ae-border); padding:36px; }
    .ae-cap-card .num { font-family:'Cormorant Garamond',serif; font-size:2.2rem; color:var(--ae-accent); font-weight:600; margin-bottom:12px; }
    .ae-cap-card h3 { font-size:1.4rem; font-weight:600; margin:0 0 12px; }
    .ae-cap-card p { color:var(--ae-muted); font-size:0.98rem; line-height:1.7; margin:0; }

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

    .ae-form-box { background:var(--ae-stone); border:1px solid var(--ae-border); padding:50px; max-width:900px; margin:0 auto; }
    .ae-form-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px; }
    .ae-form-group { display:flex; flex-direction:column; gap:8px; }
    .ae-form-group.full { grid-column:span 2; }
    .ae-form-group label { font-size:.78rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--ae-ink); }
    .ae-form-group input, .ae-form-group select, .ae-form-group textarea { padding:14px 18px; background:var(--ae-bg); border:1px solid var(--ae-border); color:var(--ae-ink); font-family:'Manrope',sans-serif; font-size:.95rem; }
    .ae-form-group input:focus, .ae-form-group select:focus, .ae-form-group textarea:focus { outline:none; border-color:var(--ae-accent); }

    .ae-footer { border-top:1px solid var(--ae-border); background:#1A1B18; color:#A3A19B; padding:80px 0 40px; font-size:.9rem; }
    .ae-footer-grid { display:grid; grid-template-columns:1.5fr 1fr 1fr 1fr; gap:50px; margin-bottom:50px; }
    .ae-footer h4 { color:#FFFFFF; font-family:'Cormorant Garamond',serif; font-size:1.1rem; margin:0 0 16px; letter-spacing:.1em; }
    .ae-footer a { display:block; color:#A3A19B; text-decoration:none; margin-bottom:10px; transition:color .2s; }
    .ae-footer a:hover { color:var(--ae-accent); }
    .ae-footer-bottom { border-top:1px solid #2E2F2B; padding-top:25px; display:flex; justify-content:space-between; align-items:center; font-size:.78rem; color:#73716B; }
    
    .ae-demo-bar { background:#0F172A; color:#E2E8F0; padding:10px 24px; font-size:.78rem; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #334155; }
    .ae-demo-bar a { color:#38bdf8; text-decoration:none; font-weight:600; }

    @media(max-width:1024px) { .ae-portfolio-grid, .ae-split, .ae-services-grid, .ae-process-grid, .ae-testimonials, .ae-footer-grid, .ae-hero-grid, .ae-stats, .ae-principles, .ae-caps-grid, .ae-form-grid { grid-template-columns:1fr; } .ae-menu { display:none; } }
</style>
@endsection

@section('content')
<div class="ae-demo-bar">
    <span>💡 <strong>Demo Template Preview:</strong> Aurelia Studio (B2B Architecture & Interior Practice)</span>
    <div>
        <a href="{{ $galleryUrl }}">← Back to Design Gallery</a> | 
        <a href="{{ $mainUrl }}">Juki Website Services</a>
    </div>
</div>

<main class="ae-page">
    <nav class="ae-nav">
        <div class="ae-container ae-nav-inner">
            <a href="{{ $canonicalUrl }}" class="ae-logo">
                Aurelia Studio
                <span>Architecture Practice</span>
            </a>
            <div class="ae-menu">
                <a href="#projects">Projects</a>
                <a href="#capabilities">Capabilities</a>
                <a href="#philosophy">Philosophy</a>
                <a href="#services">Services</a>
                <a href="#process">Process</a>
                <a href="#faq">FAQ</a>
                <a href="#inquiry" class="ae-nav-cta">Inquiry ↗</a>
            </div>
        </div>
    </nav>

    <header class="ae-hero">
        <div class="ae-container">
            <div class="ae-hero-top">
                <span class="ae-hero-kicker">Architecture · Interior · Project Delivery</span>
                <span class="ae-hero-kicker">Based in Jakarta & Bali</span>
            </div>
            <h1>Monumental minimalism <em>defined by light.</em></h1>
            <div class="ae-hero-grid">
                <p>An integrated architecture and interior practice delivering bespoke residential, commercial, and hospitality environments from concept to completion.</p>
                <div class="ae-hero-actions">
                    <a href="#inquiry" class="ae-btn ae-btn-primary">Discuss Your Project →</a>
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
                <div class="sub">Architectural practice</div>
            </div>
            <div class="ae-stat-item">
                <div class="num">65+</div>
                <div class="lbl">Projects Delivered</div>
                <div class="sub">Residential & commercial</div>
            </div>
            <div class="ae-stat-item">
                <div class="num">08</div>
                <div class="lbl">Industry Awards</div>
                <div class="sub">Recognized achievements</div>
            </div>
            <div class="ae-stat-item">
                <div class="num">03</div>
                <div class="lbl">Core Disciplines</div>
                <div class="sub">Architecture, interior & landscape</div>
            </div>
        </div>
    </div>

    <section id="projects" class="ae-section">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Selected Works</h2>
                <span>01 — Portfolio & Case Studies</span>
            </div>
            <div class="ae-portfolio-grid">
                @foreach($projects as $proj)
                <div class="ae-portfolio-card">
                    <img src="{{ $proj['img'] }}" alt="{{ $proj['name'] }}" width="600" height="320">
                    <div class="ae-portfolio-meta">
                        <span>{{ $proj['num'] }} — {{ $proj['type'] }}</span>
                        <span>{{ $proj['loc'] }} · {{ $proj['year'] }}</span>
                    </div>
                    <h3>{{ $proj['name'] }}</h3>
                    <p>{{ $proj['desc'] }}</p>
                    <div class="ae-portfolio-card-specs">
                        <div><span>Floor Area</span><strong>{{ $proj['area'] }}</strong></div>
                        <div><span>Scope</span><strong>{{ $proj['scope'] }}</strong></div>
                    </div>
                    <div class="ae-portfolio-links">
                        <a href="#modal-{{ $proj['id'] }}" class="ae-btn ae-btn-outline study" style="padding:10px 18px; font-size:.72rem;">Study Case ↗</a>
                        <a href="{{ $whatsappUrl }}" class="wa">Discuss via WhatsApp →</a>
                    </div>
                </div>

                <!-- Case Study Modal Popup -->
                <div id="modal-{{ $proj['id'] }}" class="ae-case-modal">
                    <div class="ae-case-content">
                        <a href="#projects" class="ae-case-close">✕</a>
                        <span style="color:var(--ae-accent); font-size:.75rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase;">Case Study // {{ $proj['type'] }}</span>
                        <h2 class="serif" style="font-size:2.5rem; margin:10px 0 10px;">{{ $proj['name'] }}</h2>
                        <p style="color:var(--ae-muted); margin-bottom:15px;">{{ $proj['loc'] }} • Completed in {{ $proj['year'] }} • Area: {{ $proj['area'] }} • Scope: {{ $proj['scope'] }}</p>
                        
                        <img src="{{ $proj['img'] }}" alt="{{ $proj['name'] }}" width="800" height="340">

                        <h3 class="serif" style="font-size:1.4rem; margin:20px 0 8px;">1. Project Overview & Client Brief</h3>
                        <p style="color:var(--ae-muted); line-height:1.7; margin-bottom:15px;">{{ $proj['client_brief'] }}</p>
                        
                        <h3 class="serif" style="font-size:1.4rem; margin:20px 0 8px;">2. Architectural Concept & Spatial Flow</h3>
                        <p style="color:var(--ae-muted); line-height:1.7; margin-bottom:15px;">{{ $proj['concept'] }}</p>
                        
                        <h3 class="serif" style="font-size:1.4rem; margin:20px 0 8px;">3. Material Selection & Execution</h3>
                        <p style="color:var(--ae-muted); line-height:1.7; margin-bottom:25px;">{{ $proj['material'] }}</p>
                        
                        <div style="display:flex; gap:16px;">
                            <a href="{{ $whatsappUrl }}" class="ae-btn ae-btn-primary">Inquire Similar Project →</a>
                            <a href="#projects" class="ae-btn ae-btn-outline">Close Case Study</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="capabilities" class="ae-section" style="background:var(--ae-stone); border-top:1px solid var(--ae-border); border-bottom:1px solid var(--ae-border);">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Company Capabilities</h2>
                <span>02 — Core Expertise</span>
            </div>
            <p style="color:var(--ae-muted); max-width:650px; margin-bottom:40px;">Integrated expertise for complex architectural, interior, and commercial construction projects.</p>
            <div class="ae-caps-grid">
                @foreach($capabilities as $cap)
                <div class="ae-cap-card">
                    <div class="num">{{ $cap['num'] }}</div>
                    <h3>{{ $cap['title'] }}</h3>
                    <p>{{ $cap['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="philosophy" class="ae-section">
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

    <section id="services" class="ae-section" style="background:var(--ae-stone); border-top:1px solid var(--ae-border);">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Services & Sectors</h2>
                <span>03 — Scope of Work</span>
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

    <section id="process" class="ae-section">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>How We Deliver</h2>
                <span>04 — Workflow & Execution</span>
            </div>
            <p style="color:var(--ae-muted); max-width:650px; margin-bottom:40px;">A transparent, rigorous 5-stage methodology designed to bring complex architectural visions into reality with absolute reliability.</p>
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

    <section class="ae-section" style="background:var(--ae-stone); border-top:1px solid var(--ae-border); border-bottom:1px solid var(--ae-border);">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Client Testimonials</h2>
                <span>05 — Trust & Credibility</span>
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

    <section id="faq" class="ae-section">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Frequently Asked Questions</h2>
                <span>06 — Inquiry FAQ</span>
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

    <section id="inquiry" class="ae-section" style="background:var(--ae-stone); border-top:1px solid var(--ae-border);">
        <div class="ae-container">
            <div class="ae-section-header">
                <h2>Project Inquiry</h2>
                <span>07 — Let's Collaborate</span>
            </div>
            <div class="ae-form-box">
                <p style="color:var(--ae-muted); margin-bottom:30px; line-height:1.7;">Tell us about your project requirements, scope, and timeline. Our studio team will review and respond within 24 business hours.</p>
                <form action="{{ $whatsappUrl }}" method="GET" target="_blank">
                    <div class="ae-form-grid">
                        <div class="ae-form-group">
                            <label>Your Name *</label>
                            <input type="text" placeholder="e.g. Budi Santoso" required>
                        </div>
                        <div class="ae-form-group">
                            <label>Company / Organization</label>
                            <input type="text" placeholder="e.g. PT Properti Nusantara">
                        </div>
                        <div class="ae-form-group">
                            <label>Email Address *</label>
                            <input type="email" placeholder="budi@properti.com" required>
                        </div>
                        <div class="ae-form-group">
                            <label>Project Type *</label>
                            <select required>
                                <option value="">Select project scope...</option>
                                <option>Residential Estate / Villa</option>
                                <option>Commercial Headquarters / Office</option>
                                <option>Hospitality / Resort</option>
                                <option>Heritage Restoration</option>
                            </select>
                        </div>
                        <div class="ae-form-group full">
                            <label>Project Details & Timeline *</label>
                            <textarea rows="4" placeholder="Describe location, land size, estimated budget, and target schedule..." required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="ae-btn ae-btn-primary" style="width:100%; padding:16px;">Submit Project Inquiry →</button>
                </form>
            </div>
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
                    <a href="#capabilities">Capabilities</a>
                    <a href="#philosophy">Philosophy</a>
                    <a href="#services">Services</a>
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
                    <a href="#inquiry">Submit Inquiry Form</a>
                    <a href="{{ $whatsappUrl }}">Book Studio Meeting</a>
                </div>
            </div>
            <div class="ae-footer-bottom">
                <span>© {{ date('Y') }} Aurelia Studio. All rights reserved.</span>
                <span>Editorial B2B Architecture Concept • Juki SEOFAST Showcase</span>
            </div>
        </div>
    </footer>
</main>
<script>
document.querySelectorAll('.ae-portfolio-card, .ae-cap-card, .ae-service-box, .ae-process-step, .ae-faq-item').forEach((el) => {
    el.style.opacity = '0'; el.style.transform = 'translateY(15px)';
    const reveal = () => { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; el.style.transition = 'opacity .45s ease, transform .45s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .1 }).observe(el);
});
</script>
@endsection
