@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/industrial-authority');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Tri Marzuki, saya tertarik dengan desain Industrial Authority untuk website perusahaan manufaktur dan industrial.');

    $metrics = [
        ['num' => '45,000 m²', 'lbl' => 'Production Capacity', 'sub' => 'Advanced fabrication facility'],
        ['num' => 'ISO 9001', 'lbl' => 'Quality Assurance', 'sub' => 'Certified precision manufacturing'],
        ['num' => '18+', 'lbl' => 'Years Experience', 'sub' => 'Heavy industrial deployment'],
        ['num' => '24/7', 'lbl' => 'Service Coverage', 'sub' => 'Plant maintenance & telemetry'],
    ];

    $capabilities = [
        [
            'num' => '01',
            'name' => 'Advanced Manufacturing',
            'desc' => 'High-precision CNC machining, robotic welding, and automated component stamping for heavy industrial machinery.',
            'app' => 'Eliminates dimensional variance and ensures maximum tolerance compliance across large production runs.'
        ],
        [
            'num' => '02',
            'name' => 'Industrial Engineering',
            'desc' => 'Custom mechanical design, structural load analysis, and rigorous finite element testing for harsh operational environments.',
            'app' => 'Mitigates structural failure risks and optimizes equipment lifespan under continuous heavy duty loads.'
        ],
        [
            'num' => '03',
            'name' => 'Project Management',
            'desc' => 'End-to-end turnkey project execution, multi-site logistics coordination, and strict milestone governance.',
            'app' => 'Prevents budget overruns and schedule delays in complex multi-million dollar capital deployments.'
        ],
        [
            'num' => '04',
            'name' => 'Technical Support & Spares',
            'desc' => 'Rapid deployment of field engineers, rapid CNC tooling replacement, and predictive IoT telemetry retrofitting.',
            'app' => 'Reduces unplanned facility downtime and ensures zero disruption to primary production cycles.'
        ],
    ];

    $specs = [
        ['param' => 'Material Grades', 'val' => 'AISI 316L, Titanium Grade 5, Structural Steel Q345B, Hardox 500'],
        ['param' => 'Operating Temperature', 'val' => '-40°C to +650°C continuous duty tolerance'],
        ['param' => 'Machining Tolerance', 'val' => '±0.005 mm micro-precision calibration'],
        ['param' => 'Load Capacity', 'val' => 'Up to 120 metric tons static load testing'],
        ['param' => 'Quality Certifications', 'val' => 'ISO 9001:2015, ISO 14001, OHSAS 18001, ASME Stamp'],
        ['param' => 'Inspection Standard', 'val' => 'Ultrasonic Testing (UT), Magnetic Particle (MT), X-Ray Radiography'],
    ];

    $industries = [
        [
            'title' => 'Manufacturing & Fabrication',
            'desc' => 'Heavy assembly lines, robotic stamping cells, and custom industrial machinery building.',
            'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80',
            'need' => 'High throughput and zero-defect component repeatability.'
        ],
        [
            'title' => 'Construction & Civil Engineering',
            'desc' => 'Structural steel framing, precast concrete molds, and mega-infrastructure support.',
            'img' => 'https://images.unsplash.com/photo-1541888946425-d0fbb18f244c?auto=format&fit=crop&w=800&q=80',
            'need' => 'Rigorous load testing and certified structural compliance.'
        ],
        [
            'title' => 'Logistics & Warehousing',
            'desc' => 'Automated sorting conveyors, high-bay storage racks, and heavy material handling gear.',
            'img' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80',
            'need' => 'Durability under 24/7 continuous belt and crane operations.'
        ],
        [
            'title' => 'Energy & Utilities',
            'desc' => 'Grid substation enclosures, turbine components, and pipeline valve assemblies.',
            'img' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=800&q=80',
            'need' => 'Extreme temperature resistance and corrosive environment protection.'
        ],
        [
            'title' => 'Mining & Mineral Processing',
            'desc' => 'Crusher wear plates, slurry pump housings, and heavy conveyor pulleys.',
            'img' => 'https://images.unsplash.com/photo-1578328819058-b69f3a3b0f6b?auto=format&fit=crop&w=800&q=80',
            'need' => 'High abrasion resistance and impact durability.'
        ],
        [
            'title' => 'Industrial Supply Chain',
            'desc' => 'Vendor-managed inventory, precision hardware kits, and custom OEM replacement parts.',
            'img' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=800&q=80',
            'need' => 'JIT delivery reliability and stringent traceability.'
        ],
    ];

    $projects = [
        [
            'name' => 'Automated Heavy Press Line Retrofit',
            'industry' => 'Manufacturing',
            'location' => 'Cikarang Industrial Estate, West Java',
            'year' => '2025',
            'scope' => 'Complete mechanical overhaul and PLC telemetry integration for three 2,000-ton hydraulic presses.',
            'challenge' => 'Frequent seal failures and 4-second cycle jitter causing inconsistent stamped part geometry.',
            'solution' => 'Fabricated custom high-pressure manifolds, upgraded proportional valves, and installed closed-loop linear encoders.',
            'outcome' => 'Eliminated jitter entirely, reduced cycle time by 18%, and extended seal service life to 12,000 operating hours.',
            'img' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80'
        ],
        [
            'name' => 'Offshore Pipeline Valve Assembly',
            'industry' => 'Energy & Utilities',
            'location' => 'Balikpapan, East Kalimantan',
            'year' => '2024',
            'scope' => 'Engineering, fabrication, and hydrostatic testing of twenty-four 48-inch subsea ball valves.',
            'challenge' => 'Extreme corrosive seawater exposure and 250 bar operating pressure requirements.',
            'solution' => 'Utilized Inconel 625 weld overlay, tungsten carbide ball coatings, and dual Viton-metal barrier seals.',
            'outcome' => 'Passed 100% API 6D destructive and non-destructive testing on first factory acceptance trial.',
            'img' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=80'
        ],
    ];

    $standards = [
        ['code' => 'ISO 9001:2015', 'desc' => 'Certified quality management system ensuring end-to-end traceability of raw materials and finished parts.'],
        ['code' => 'ISO 14001:2015', 'desc' => 'Environmental management standards minimizing factory waste, energy consumption, and emissions.'],
        ['code' => 'ISO 45001:2018', 'desc' => 'Occupational health and safety management providing zero-accident operational governance on site.'],
        ['code' => 'ASME Section VIII', 'desc' => 'Boiler and pressure vessel manufacturing certification with rigorous hydrostatic burst testing.'],
    ];

    $process = [
        ['num' => '01', 'title' => 'Assess', 'desc' => 'Understand project requirements, operational load conditions, and exact metallurgical specifications.'],
        ['num' => '02', 'title' => 'Specify', 'desc' => 'Define technical blueprints, material grades, tolerance limits, and milestone delivery schedules.'],
        ['num' => '03', 'title' => 'Execute', 'desc' => 'Deliver precision fabrication and assembly governed by ISO-certified shopfloor quality checks.'],
        ['num' => '04', 'title' => 'Verify', 'desc' => 'Conduct nondestructive testing, load testing, and official factory acceptance certification.'],
    ];

    $faq = [
        ['q' => 'What are your primary manufacturing capabilities?', 'a' => 'We specialize in heavy CNC machining, robotic welding, structural steel fabrication, and custom industrial equipment building across a 45,000 sqm facility.'],
        ['q' => 'What material standards and grades do you work with?', 'a' => 'We routinely fabricate using structural steel (Q345B, ASTM A36), stainless steel (304, 316L), Hardox abrasion-resistant plates, and specialized alloys like Inconel.'],
        ['q' => 'How do you guarantee quality and compliance?', 'a' => 'Every component undergoes strict dimensional inspection, ultrasonic testing (UT), and magnetic particle inspection (MT) under our ISO 9001:2015 certified quality system.'],
        ['q' => 'Can you handle custom turnkey industrial projects?', 'a' => 'Yes. Our multidisciplinary engineering team manages projects from initial technical assessment and CAD blueprinting to fabrication, site installation, and telemetry setup.'],
        ['q' => 'What is your typical project lead time?', 'a' => 'Lead times range from 3 weeks for standard precision parts to 4-16 months for large-scale custom machinery and turnkey plant retrofits based on engineering complexity.'],
        ['q' => 'How can we request a formal quotation?', 'a' => 'You can submit your technical drawings and volume requirements via our procurement inquiry form or contact our engineering sales desk directly via WhatsApp.'],
    ];

    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Industrial Authority — Engineering Precision & Industrial Manufacturing')
@section('meta_description', 'Industrial Authority is an enterprise-grade industrial engineering and manufacturing company profile featuring advanced fabrication, technical specs, and B2B procurement.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $projects[0]['img'])

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Industrial Authority Technical Company Profile',
        'description' => 'Heavy industrial engineering, precision manufacturing, and procurement solutions.',
        'url' => $canonicalUrl, 'image' => $projects[0]['img'],
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700;800&display=swap');
    
    body:has(.ia-page) > header.glass-nav, body:has(.ia-page) > header:not(.ia-nav), body:has(.ia-page) > footer, body:has(.ia-page) > .glow-orb { display:none !important; }
    
    .ia-page { 
        --ia-graphite: #171D23; 
        --ia-steel: #29343D; 
        --ia-paper: #F2F3F1; 
        --ia-white: #FFFFFF; 
        --ia-orange: #F28C28; 
        --ia-grey: #A8AFBA; 
        --ia-border: #D9DEE2; 
        color: var(--ia-graphite); 
        background: var(--ia-paper); 
        font-family: 'IBM Plex Sans', 'Inter', sans-serif; 
    }
    .ia-container { width: min(1280px, calc(100% - 64px)); margin-inline: auto; }
    
    /* Demo Top Bar */
    .ia-demo-bar { background: #11151B; color: #D9DEE2; padding: 10px 24px; font-size: .78rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #29343D; }
    .ia-demo-bar a { color: #F28C28; text-decoration: none; font-weight: 600; }

    /* Navigation */
    .ia-nav { position: sticky; top: 0; z-index: 50; background: var(--ia-graphite); border-bottom: 1px solid #29343D; }
    .ia-nav-inner { display: flex; align-items: center; justify-content:space-between; height: 80px; }
    .ia-logo { font-family: 'Inter', sans-serif; font-size: 1.25rem; font-weight: 800; letter-spacing: -0.02em; color: #fff; text-decoration: none; display: flex; align-items: center; gap: 10px; }
    .ia-logo-box { width: 32px; height: 32px; background: var(--ia-orange); color: #fff; display: grid; place-items: center; font-weight: 800; font-size: .8rem; }
    .ia-menu { display: flex; align-items: center; gap: 32px; }
    .ia-menu a { color: var(--ia-grey); font-size: .8rem; font-weight: 600; text-decoration: none; text-transform: uppercase; letter-spacing: .08em; transition: color .2s; }
    .ia-menu a:hover { color: #fff; }
    .ia-nav-cta { padding: 12px 24px; background: var(--ia-orange); color: #fff; font-size: .8rem; font-weight: 700; text-decoration: none; text-transform: uppercase; letter-spacing: .08em; transition: background .2s; }
    .ia-nav-cta:hover { background: #d7781e; }

    /* Hero */
    .ia-hero { background: var(--ia-graphite); color: #fff; padding: 90px 0 0; position: relative; overflow: hidden; border-bottom: 4px solid var(--ia-orange); }
    .ia-hero::before { content:''; position: absolute; inset: 0; background-image: linear-gradient(rgba(242,140,40,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(242,140,40,0.05) 1px, transparent 1px); background-size: 60px 60px; pointer-events: none; }
    .ia-hero-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 60px; align-items: center; padding-bottom: 80px; position: relative; z-index: 1; }
    .ia-eyebrow { display: inline-flex; align-items: center; gap: 8px; font-size: .75rem; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; color: var(--ia-orange); margin-bottom: 20px; }
    .ia-eyebrow::before { content:''; width: 14px; height: 3px; background: var(--ia-orange); display: inline-block; }
    .ia-hero h1 { font-size: clamp(3rem, 5.5vw, 5.2rem); font-weight: 800; line-height: 1.05; letter-spacing: -0.03em; margin: 0 0 24px; }
    .ia-hero p { color: var(--ia-grey); font-size: 1.1rem; line-height: 1.7; margin: 0 0 35px; max-width: 540px; }
    .ia-hero-actions { display: flex; gap: 16px; flex-wrap: wrap; }
    .ia-btn { display: inline-flex; align-items: center; gap: 8px; padding: 15px 28px; font-size: .8rem; font-weight: 700; text-decoration: none; text-transform: uppercase; letter-spacing: .08em; transition: all .2s; }
    .ia-btn-orange { background: var(--ia-orange); color: #fff; }
    .ia-btn-orange:hover { background: #d7781e; transform: translateY(-1px); }
    .ia-btn-outline { background: transparent; border: 1px solid var(--ia-border); color: #fff; }
    .ia-btn-outline:hover { border-color: #fff; }
    .ia-hero-img-wrap { position: relative; }
    .ia-hero-img { width: 100%; height: 480px; object-fit: cover; border: 1px solid var(--ia-steel); display: block; filter: contrast(1.05); }
    
    /* Metrics Strip */
    .ia-metrics { background: var(--ia-steel); border-top: 1px solid #364350; }
    .ia-metrics-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0; }
    .ia-metric-card { padding: 30px; border-right: 1px solid #364350; }
    .ia-metric-card:last-child { border-right: none; }
    .ia-metric-val { font-size: 2.2rem; font-weight: 800; color: #fff; letter-spacing: -0.03em; font-family: 'Inter', sans-serif; margin-bottom: 6px; display: block; }
    .ia-metric-lbl { font-size: .85rem; font-weight: 700; text-transform: uppercase; color: var(--ia-orange); margin-bottom: 4px; }
    .ia-metric-sub { font-size: .78rem; color: var(--ia-grey); }

    /* Section Global */
    .ia-section { padding: 100px 0; border-bottom: 1px solid var(--ia-border); background: var(--ia-white); }
    .ia-section.alt { background: var(--ia-paper); }
    .ia-section-header { margin-bottom: 60px; }
    .ia-section-header h2 { font-size: clamp(2.2rem, 4vw, 3.5rem); font-weight: 800; letter-spacing: -0.03em; margin: 12px 0 0; color: var(--ia-graphite); }

    /* Capabilities Rows */
    .ia-caps-list { display: flex; flex-direction: column; }
    .ia-cap-row { display: grid; grid-template-columns: 80px 1.2fr 1.5fr 1fr; gap: 30px; align-items: center; padding: 35px 0; border-bottom: 1px solid var(--ia-border); transition: background .2s; }
    .ia-cap-row:hover { background: var(--ia-paper); padding-inline: 20px; }
    .ia-cap-num { font-family: monospace; font-size: 1.5rem; font-weight: 800; color: var(--ia-orange); }
    .ia-cap-name h3 { font-size: 1.25rem; font-weight: 700; margin: 0; color: var(--ia-graphite); }
    .ia-cap-desc { color: var(--ia-steel); font-size: .92rem; line-height: 1.6; margin: 0; }
    .ia-cap-app { font-size: .82rem; color: var(--ia-graphite); background: var(--ia-paper); padding: 12px 16px; border: 1px solid var(--ia-border); }

    /* Technical Specs Table */
    .ia-spec-box { background: var(--ia-graphite); color: #fff; border: 1px solid var(--ia-steel); overflow: hidden; }
    .ia-spec-table { width: 100%; border-collapse: collapse; }
    .ia-spec-table th, .ia-spec-table td { padding: 22px 30px; text-align: left; border-bottom: 1px solid var(--ia-steel); font-size: .95rem; }
    .ia-spec-table th { background: var(--ia-steel); font-size: .78rem; text-transform: uppercase; letter-spacing: .1em; color: var(--ia-orange); font-weight: 700; }
    .ia-spec-table td:first-child { font-weight: 700; color: #fff; width: 35%; }
    .ia-spec-table td:last-child { color: var(--ia-grey); }

    /* Industries Grid */
    .ia-ind-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
    .ia-ind-card { border: 1px solid var(--ia-border); background: var(--ia-white); overflow: hidden; }
    .ia-ind-card img { width: 100%; height: 220px; object-fit: cover; display: block; border-bottom: 1px solid var(--ia-border); }
    .ia-ind-body { padding: 25px; }
    .ia-ind-body h3 { font-size: 1.2rem; font-weight: 700; margin: 0 0 10px; color: var(--ia-graphite); }
    .ia-ind-body p { color: var(--ia-steel); font-size: .9rem; line-height: 1.6; margin: 0 0 15px; }
    .ia-ind-need { font-size: .78rem; color: var(--ia-orange); font-weight: 700; text-transform: uppercase; letter-spacing: .05em; border-top: 1px solid var(--ia-border); padding-top: 12px; }

    /* Projects Grid */
    .ia-proj-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; }
    .ia-proj-card { border: 1px solid var(--ia-border); background: var(--ia-white); padding: 30px; }
    .ia-proj-card img { width: 100%; height: 300px; object-fit: cover; margin-bottom: 25px; border: 1px solid var(--ia-border); display: block; }
    .ia-proj-meta { display: flex; justify-content: space-between; font-size: .75rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: var(--ia-orange); margin-bottom: 12px; }
    .ia-proj-card h3 { font-size: 1.5rem; font-weight: 800; margin: 0 0 12px; color: var(--ia-graphite); }
    .ia-proj-card p { color: var(--ia-steel); font-size: .92rem; line-height: 1.7; margin: 0 0 20px; }
    .ia-proj-scope { font-size: .85rem; background: var(--ia-paper); padding: 15px; border-left: 3px solid var(--ia-orange); margin-bottom: 20px; }

    /* Standards Grid */
    .ia-std-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 30px; }
    .ia-std-card { border: 1px solid var(--ia-border); background: var(--ia-white); padding: 35px; border-top: 4px solid var(--ia-orange); }
    .ia-std-card h3 { font-size: 1.3rem; font-weight: 800; margin: 0 0 12px; color: var(--ia-graphite); font-family: monospace; }
    .ia-std-card p { color: var(--ia-steel); font-size: .95rem; line-height: 1.7; margin: 0; }

    /* Process Timeline */
    .ia-proc-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .ia-proc-card { border: 1px solid var(--ia-border); padding: 30px; background: var(--ia-white); position: relative; }
    .ia-proc-num { font-family: monospace; font-size: 2rem; font-weight: 800; color: var(--ia-orange); margin-bottom: 15px; display: block; }
    .ia-proc-card h4 { font-size: 1.1rem; font-weight: 700; margin: 0 0 8px; color: var(--ia-graphite); }
    .ia-proc-card p { color: var(--ia-steel); font-size: .88rem; line-height: 1.6; margin: 0; }

    /* FAQ */
    .ia-faq-grid { display: grid; grid-template-columns: 1fr; gap: 16px; max-width: 900px; margin: 0 auto; }
    .ia-faq-item { border: 1px solid var(--ia-border); padding: 24px 30px; background: var(--ia-white); }
    .ia-faq-item h4 { font-size: 1.1rem; font-weight: 700; margin: 0 0 8px; color: var(--ia-graphite); }
    .ia-faq-item p { color: var(--ia-steel); font-size: .95rem; line-height: 1.7; margin: 0; }

    /* Inquiry Form */
    .ia-form-box { background: var(--ia-graphite); color: #fff; border: 1px solid var(--ia-steel); padding: 50px; max-width: 900px; margin: 0 auto; }
    .ia-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
    .ia-form-group { display: flex; flex-direction: column; gap: 8px; }
    .ia-form-group.full { grid-column: span 2; }
    .ia-form-group label { font-size: .78rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: var(--ia-orange); }
    .ia-form-group input, .ia-form-group select, .ia-form-group textarea { padding: 14px 18px; background: var(--ia-steel); border: 1px solid #364350; color: #fff; font-family: 'IBM Plex Sans', sans-serif; font-size: .95rem; }
    .ia-form-group input:focus, .ia-form-group select:focus, .ia-form-group textarea:focus { outline: none; border-color: var(--ia-orange); }

    /* Footer */
    .ia-footer { background: #11151B; color: var(--ia-grey); padding: 80px 0 40px; font-size: .9rem; border-top: 1px solid var(--ia-steel); }
    .ia-footer-grid { display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 50px; margin-bottom: 50px; }
    .ia-footer h4 { color: #FFFFFF; font-size: 1rem; font-weight: 700; margin: 0 0 16px; letter-spacing: .05em; text-transform: uppercase; }
    .ia-footer a { display: block; color: var(--ia-grey); text-decoration: none; margin-bottom: 10px; transition: color .2s; }
    .ia-footer a:hover { color: #fff; }
    .ia-footer-bottom { border-top: 1px solid #1f2833; padding-top: 25px; display: flex; justify-content: space-between; align-items: center; font-size: .78rem; color: #6b7280; }

    @media(max-width:1024px) { .ia-hero-grid, .ia-cap-row, .ia-ind-grid, .ia-proj-grid, .ia-std-grid, .ia-proc-grid, .ia-metrics-grid, .ia-footer-grid, .ia-form-grid { grid-template-columns: 1fr; } .ia-menu { display: none; } }
</style>
@endsection

@section('content')
<div class=\"ia-demo-bar\">
    <span>⚙️ <strong>Demo Template Preview:</strong> Industrial Authority (Technical B2B Engineering & Manufacturing)</span>
    <div>
        <a href=\"{{ $galleryUrl }}\">← Back to Design Gallery</a> | 
        <a href=\"{{ $mainUrl }}\">Juki Website Services</a>
    </div>
</div>

<main class=\"ia-page\">
    <nav class=\"ia-nav\">
        <div class=\"ia-container ia-nav-inner\">
            <a href=\"{{ $canonicalUrl }}\" class=\"ia-logo\">
                <div class=\"ia-logo-box\">IA</div>
                INDUSTRIAL AUTHORITY
            </a>
            <div class=\"ia-menu\">
                <a href=\"#capabilities\">Capabilities</a>
                <a href=\"#specifications\">Specifications</a>
                <a href=\"#industries\">Industries</a>
                <a href=\"#projects\">Projects</a>
                <a href=\"#standards\">Standards</a>
                <a href=\"#process\">Process</a>
                <a href=\"#inquiry\" class=\"ia-nav-cta\">Request a Quote</a>
            </div>
        </div>
    </nav>

    <header class=\"ia-hero\">
        <div class=\"ia-container\">
            <div class=\"ia-hero-grid\">
                <div>
                    <div class=\"ia-eyebrow\">Industrial Systems / Company Profile</div>
                    <h1>Built for <em>serious work.</em></h1>
                    <p>Engineering excellence, advanced manufacturing, and reliable project delivery for demanding industrial operations across Indonesia.</p>
                    <div class=\"ia-hero-actions\">
                        <a href=\"#capabilities\" class=\"ia-btn ia-btn-orange\">Explore Capabilities →</a>
                        <a href=\"#inquiry\" class=\"ia-btn ia-btn-outline\">Request a Quote ↗</a>
                    </div>
                </div>
                <div class=\"ia-hero-img-wrap\">
                    <img src=\"https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80\" alt=\"Industrial Manufacturing Facility\" class=\"ia-hero-img\" width=\"1200\" height=\"800\" fetchpriority=\"high\">
                </div>
            </div>
        </div>
        <div class=\"ia-metrics\">
            <div class=\"ia-container ia-metrics-grid\" style=\"width:100%; max-width:100%; padding:0;\">
                @foreach($metrics as $m)
                <div class=\"ia-metric-card\" style=\"padding-left: calc((100vw - min(1280px, 100% - 64px)) / 2); @if($loop->first) padding-left: 32px; @endif\">
                    <span class=\"ia-metric-val\">{{ $m['num'] }}</span>
                    <div class=\"ia-metric-lbl\">{{ $m['lbl'] }}</div>
                    <div class=\"ia-metric-sub\">{{ $m['sub'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </header>

    <section id=\"capabilities\" class=\"ia-section\">
        <div class=\"ia-container\">
            <div class=\"ia-section-header\">
                <div class=\"ia-label\">01 — Our Capabilities</div>
                <h2>Capability, documented.</h2>
            </div>
            <div class=\"ia-caps-list\">
                @foreach($capabilities as $cap)
                <div class=\"ia-cap-row\">
                    <span class=\"ia-cap-num\">{{ $cap['num'] }}</span>
                    <div class=\"ia-cap-name\">
                        <h3>{{ $cap['name'] }}</h3>
                    </div>
                    <p class=\"ia-cap-desc\">{{ $cap['desc'] }}</p>
                    <div class=\"ia-cap-app\">
                        <strong>Impact:</strong> {{ $cap['app'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id=\"specifications\" class=\"ia-section alt\">
        <div class=\"ia-container\">
            <div class=\"ia-section-header\">
                <div class=\"ia-label\">02 — Technical Specifications</div>
                <h2>Engineered for extreme performance.</h2>
                <p style=\"color:var(--ia-steel); margin-top:10px;\">Standard operational thresholds and material tolerances maintained across our fabrication facilities.</p>
            </div>
            <div class=\"ia-spec-box\">
                <table class=\"ia-spec-table\">
                    <thead>
                        <tr>
                            <th>Parameter / Specification</th>
                            <th>Industrial Standard / Rating</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($specs as $spec)
                        <tr>
                            <td>{{ $spec['param'] }}</td>
                            <td>{{ $spec['val'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id=\"industries\" class=\"ia-section\">
        <div class=\"ia-container\">
            <div class=\"ia-section-header\">
                <div class=\"ia-label\">03 — Industries We Serve</div>
                <h2>Sector-specific industrial engineering.</h2>
            </div>
            <div class=\"ia-ind-grid\">
                @foreach($industries as $ind)
                <div class=\"ia-ind-card\">
                    <img src=\"{{ $ind['img'] }}\" alt=\"{{ $ind['title'] }}\" width=\"800\" height=\"220\" loading=\"lazy\">
                    <div class=\"ia-ind-body\">
                        <h3>{{ $ind['title'] }}</h3>
                        <p>{{ $ind['desc'] }}</p>
                        <div class=\"ia-ind-need\">Core Need: {{ $ind['need'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id=\"projects\" class=\"ia-section alt\">
        <div class=\"ia-container\">
            <div class=\"ia-section-header\">
                <div class=\"ia-label\">04 — Selected Projects</div>
                <h2>Proof in industrial operation.</h2>
            </div>
            <div class=\"ia-proj-grid\">
                @foreach($projects as $proj)
                <div class=\"ia-proj-card\">
                    <img src=\"{{ $proj['img'] }}\" alt=\"{{ $proj['name'] }}\" width=\"1200\" height=\"800\" loading=\"lazy\">
                    <div class=\"ia-proj-meta\">
                        <span>{{ $proj['industry'] }}</span>
                        <span>{{ $proj['location'] }} ({{ $proj['year'] }})</span>
                    </div>
                    <h3>{{ $proj['name'] }}</h3>
                    <p><strong>Overview:</strong> {{ $proj['scope'] }}</p>
                    <div class=\"ia-proj-scope\">
                        <strong>Challenge:</strong> {{ $proj['challenge'] }}<br><br>
                        <strong>Solution:</strong> {{ $proj['solution'] }}<br><br>
                        <strong>Outcome:</strong> <span style=\"color:var(--ia-orange); font-weight:700;\">{{ $proj['outcome'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id=\"standards\" class=\"ia-section\">
        <div class=\"ia-container\">
            <div class=\"ia-section-header\">
                <div class=\"ia-label\">05 — Standards & Certifications</div>
                <h2>Rigorous quality assurance governance.</h2>
            </div>
            <div class=\"ia-std-grid\">
                @foreach($standards as $std)
                <div class=\"ia-std-card\">
                    <h3>{{ $std['code'] }}</h3>
                    <p>{{ $std['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id=\"process\" class=\"ia-section alt\">
        <div class=\"ia-container\">
            <div class=\"ia-section-header\">
                <div class=\"ia-label\">06 — Our Process</div>
                <h2>A clear framework for complex projects.</h2>
            </div>
            <div class=\"ia-proc-grid\">
                @foreach($process as $proc)
                <div class=\"ia-proc-card\">
                    <span class=\"ia-proc-num\">{{ $proc['num'] }}</span>
                    <h4>{{ $proc['title'] }}</h4>
                    <p>{{ $proc['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class=\"ia-section\">
        <div class=\"ia-container\">
            <div class=\"ia-section-header\">
                <div class=\"ia-label\">07 — Frequently Asked Questions</div>
                <h2>Technical procurement FAQ.</h2>
            </div>
            <div class=\"ia-faq-grid\">
                @foreach($faq as $item)
                <div class=\"ia-faq-item\">
                    <h4>{{ $item['q'] }}</h4>
                    <p>{{ $item['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id=\"inquiry\" class=\"ia-section alt\" style=\"background:var(--ia-graphite); color:#fff;\">
        <div class=\"ia-container\">
            <div class=\"ia-section-header\" style=\"text-align:center;\">
                <div class=\"ia-label\">08 — Project Quotation</div>
                <h2 style=\"color:#fff;\">Discuss your next industrial requirement.</h2>
                <p style=\"color:var(--ia-grey); max-width:600px; margin:12px auto 0;\">Submit your technical parameters, material specifications, and volume expectations. Our engineering desk responds within 24 hours.</p>
            </div>
            <div class=\"ia-form-box\">
                <form action=\"{{ $whatsappUrl }}\" method=\"GET\" target=\"_blank\">
                    <div class=\"ia-form-grid\">
                        <div class=\"ia-form-group\">
                            <label>Full Name *</label>
                            <input type=\"text\" placeholder=\"e.g. Ir. Budi Santoso\" required>
                        </div>
                        <div class=\"ia-form-group\">
                            <label>Company / Plant *</label>
                            <input type=\"text\" placeholder=\"e.g. PT Baja Nusantara\" required>
                        </div>
                        <div class=\"ia-form-group\">
                            <label>Email Address *</label>
                            <input type=\"email\" placeholder=\"budi@bajanusantara.com\" required>
                        </div>
                        <div class=\"ia-form-group\">
                            <label>Industry Sector *</label>
                            <select required>
                                <option value=\"\">Select sector...</option>
                                <option>Manufacturing & Fabrication</option>
                                <option>Construction & Civil Engineering</option>
                                <option>Logistics & Warehousing</option>
                                <option>Energy & Utilities</option>
                                <option>Mining & Mineral Processing</option>
                            </select>
                        </div>
                        <div class=\"ia-form-group full\">
                            <label>Technical Specifications & Requirements *</label>
                            <textarea rows=\"4\" placeholder=\"Describe material grades, dimensions, operating loads, and estimated quantities...\" required></textarea>
                        </div>
                    </div>
                    <button type=\"submit\" class=\"ia-btn ia-btn-orange\" style=\"width:100%; justify-content:center; padding:16px;\">Submit Procurement Inquiry via WhatsApp →</button>
                </form>
            </div>
        </div>
    </section>

    <footer class=\"ia-footer\">
        <div class=\"ia-container\">
            <div class=\"ia-footer-grid\">
                <div>
                    <h4>Industrial Authority</h4>
                    <p style=\"margin-top:15px; line-height:1.7;\">Heavy industrial engineering, precision machining, and advanced manufacturing solutions for demanding enterprises.</p>
                </div>
                <div>
                    <h4>Navigation</h4>
                    <a href=\"#capabilities\">Capabilities</a>
                    <a href=\"#specifications\">Specifications</a>
                    <a href=\"#industries\">Industries</a>
                    <a href=\"#projects\">Projects</a>
                </div>
                <div>
                    <h4>Cross Links</h4>
                    <a href=\"{{ $categoryUrl }}\">Company Profile Categories</a>\n                    <a href=\"{{ $galleryUrl }}\">All Design Concepts</a>\n                    <a href=\"{{ $mainUrl }}\">Website Services</a>\n                </div>
                <div>
                    <h4>Engineering Desk</h4>
                    <a href=\"{{ $whatsappUrl }}\">WhatsApp Direct</a>\n                    <a href=\"#inquiry\">Quotation Form</a>\n                    <a href=\"{{ $whatsappUrl }}\">Book Technical Call</a>\n                </div>
            </div>
            <div class=\"ia-footer-bottom\">
                <span>© {{ date('Y') }} Industrial Authority. All rights reserved.</span>
                <span>Industrial Technical Authority Concept • Juki SEOFAST Showcase</span>\n            </div>
        </div>
    </footer>
</main>
<script>
document.querySelectorAll('.ia-cap-row, .ia-ind-card, .ia-proj-card, .ia-std-card, .ia-proc-card, .ia-faq-item').forEach((el) => {
    el.style.opacity = '0'; el.style.transform = 'translateY(15px)';
    const reveal = () => { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; el.style.transition = 'opacity .4s ease, transform .4s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .1 }).observe(el);
});
</script>
@endsection
