@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $mainUrl = url('/jasa/website');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/corporate-editorial');
    
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Northline, saya ingin mendiskusikan kebutuhan proyek B2B.');

    $stats = [
        ['num' => '15+', 'lbl' => 'Years Experience', 'sub' => 'Established engineering & operations'],
        ['num' => '120+', 'lbl' => 'Projects Delivered', 'sub' => 'Across Southeast Asia'],
        ['num' => '99.8%', 'lbl' => 'On-Time Handover', 'sub' => 'Rigorous milestone governance'],
        ['num' => '12', 'lbl' => 'Global Partners', 'sub' => 'Enterprise technology alliance'],
    ];

    $capabilities = [
        [
            'num' => '01', 
            'name' => 'Engineering & Project Delivery', 
            'short' => 'Delivering complex engineering solutions with precision.',
            'problem' => 'Delays and cost overruns in large-scale technical deployments.',
            'desc' => 'Comprehensive EPC management, technical engineering design, site supervision, and milestone-driven execution for industrial and infrastructure facilities.'
        ],
        [
            'num' => '02', 
            'name' => 'Operational Excellence', 
            'short' => 'Optimizing operations for long-term efficiency.',
            'problem' => 'Supply chain bottlenecks and inefficient shopfloor throughput.',
            'desc' => 'Lean manufacturing audits, supply chain logistics overhaul, facility management, and continuous improvement frameworks.'
        ],
        [
            'num' => '03', 
            'name' => 'Technology Integration', 
            'short' => 'Bridging innovation with practical implementation.',
            'problem' => 'Siloed legacy systems and lack of real-time industrial telemetry.',
            'desc' => 'Industrial IoT deployment, SCADA modernization, enterprise cloud migration, and secure multi-site data orchestration.'
        ],
        [
            'num' => '04', 
            'name' => 'Strategic Advisory', 
            'short' => 'Providing strategic insights for sustainable growth.',
            'problem' => 'Uncertainty in capital allocation and regulatory compliance hurdles.',
            'desc' => 'Capital expenditure planning, risk mitigation modeling, sustainability roadmaps, and regulatory advisory for B2B enterprises.'
        ],
    ];

    $industries = [
        [
            'name' => 'Manufacturing', 
            'desc' => 'Smart factory automation, assembly line optimization, and lean throughput management.',
            'img' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80'
        ],
        [
            'name' => 'Logistics', 
            'desc' => 'Automated sorting hubs, warehouse robotics integration, and fleet routing telemetry.',
            'img' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80'
        ],
        [
            'name' => 'Construction', 
            'desc' => 'BIM modeling, structural safety auditing, and mega-infrastructure site governance.',
            'img' => 'https://images.unsplash.com/photo-1541888946425-d0fbb18f244c?auto=format&fit=crop&w=800&q=80'
        ],
        [
            'name' => 'Technology', 
            'desc' => 'High-availability data centers, edge computing nodes, and secure fiber backbones.',
            'img' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=80'
        ],
        [
            'name' => 'Retail & Distribution', 
            'desc' => 'Omnichannel fulfillment centers, high-density storage, and inventory tracking systems.',
            'img' => 'https://images.unsplash.com/photo-1553413077-190dd305871c?auto=format&fit=crop&w=800&q=80'
        ],
        [
            'name' => 'Energy & Infrastructure', 
            'desc' => 'Grid modernization, renewable asset deployment, and asset integrity monitoring.',
            'img' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=800&q=80'
        ],
    ];

    $projects = [
        [
            'id' => 'modern-distribution',
            'name' => 'Modern Distribution Center',
            'industry' => 'Logistics',
            'location' => 'Tangerang, Indonesia',
            'year' => '2025',
            'overview' => 'Design and automated deployment of a 45,000 sqm regional fulfillment hub.',
            'challenge' => 'Manual sorting bottlenecks causing 72-hour fulfillment delays during peak retail seasons.',
            'solution' => 'Implemented automated conveyer sorting, AI-driven inventory slotting, and real-time WMS integration.',
            'outcome' => 'Achieved 300% throughput increase and reduced order cycle time from 72 hours to 8 hours.',
            'img' => 'https://images.unsplash.com/photo-1586528116499-2708306ff702?auto=format&fit=crop&w=1200&q=80'
        ],
        [
            'id' => 'smart-factory',
            'name' => 'Smart Factory Transformation',
            'industry' => 'Manufacturing',
            'location' => 'Bekasi, Indonesia',
            'year' => '2024',
            'overview' => 'Complete digital retrofitting of an automotive component manufacturing plant.',
            'challenge' => 'High equipment downtime due to reactive maintenance and lack of telemetry visibility.',
            'solution' => 'Deployed IoT vibration sensors, predictive maintenance algorithms, and central SCADA dashboards.',
            'outcome' => 'Cut unplanned downtime by 62% and improved overall equipment effectiveness (OEE) by 24%.',
            'img' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1200&q=80'
        ],
    ];

    $caseStudyFeatured = [
        'name' => 'Trans-Sumatera Logistics Backbone',
        'industry' => 'Infrastructure & Logistics',
        'location' => 'Sumatera, Indonesia',
        'year' => '2025',
        'overview' => 'End-to-end engineering and digital telemetry integration for a 1,200 km freight corridor.',
        'challenge' => 'Fragmented cargo tracking, high fuel wastage, and delayed cross-island transit times.',
        'solution' => 'Built a unified logistics control tower with satellite fleet tracking, automated toll pass, and predictive maintenance dispatch.',
        'outcome' => 'Reduced transit variance by 41% and lowered regional freight carbon emissions by 18%.',
        'img' => 'https://images.unsplash.com/photo-1519003722824-194d4455a60c?auto=format&fit=crop&w=1400&q=80'
    ];

    $approach = [
        ['step' => '01', 'title' => 'Rigorous Discovery', 'desc' => 'We audit operational workflows, inspect infrastructure, and interview technical stakeholders to identify root inefficiencies.'],
        ['step' => '02', 'title' => 'Precision Engineering', 'desc' => 'Our multidisciplinary team designs end-to-end solutions combining robust physical engineering and secure software architecture.'],
        ['step' => '03', 'title' => 'Controlled Deployment', 'desc' => 'We execute phased implementations with strict safety protocols and zero disruption to active business operations.'],
        ['step' => '04', 'title' => 'Continuous Telemetry', 'desc' => 'Post-handover monitoring, predictive upkeep, and performance tuning ensure long-term ROI and operational resilience.'],
    ];

    $process = [
        ['num' => '01', 'title' => 'Technical Audit & Scoping', 'desc' => 'Evaluating existing assets, identifying technical risks, and establishing exact project parameters.'],
        ['num' => '02', 'title' => 'Solution Architecture', 'desc' => 'Developing detailed engineering schematics, procurement schedules, and technology blueprints.'],
        ['num' => '03', 'title' => 'Milestone Execution', 'desc' => 'On-site construction, integration testing, and phased deployment governed by strict SLAs.'],
        ['num' => '04', 'title' => 'Commissioning & Handover', 'desc' => 'Rigorous stress-testing, safety certification, operator training, and official project sign-off.'],
    ];

    $testimonials = [
        ['quote' => 'Northline delivered our automated distribution center two weeks ahead of schedule and exactly on budget. Their engineering rigor is unmatched.', 'author' => 'Heryanto Susanto', 'role' => 'VP of Operations, Nusantara Logistics Corp'],
        ['quote' => 'The smart factory telemetry installed by Northline gave us real-time visibility we never thought possible. Unplanned downtime dropped by over 60%.', 'author' => 'Dr. Michael Tan', 'role' => 'Director of Manufacturing, Apex Industrial'],
    ];

    $insights = [
        ['date' => 'MARCH 2026', 'cat' => 'LOGISTICS TECH', 'title' => 'Scaling Automated Fulfillment Hubs: Lessons from 50+ Warehouse Deployments', 'slug' => 'scaling-automated-fulfillment'],
        ['date' => 'FEBRUARY 2026', 'cat' => 'INDUSTRIAL IOT', 'title' => 'Predictive Maintenance vs. Reactive Repairs: Calculating the True Enterprise ROI', 'slug' => 'predictive-maintenance-roi'],
        ['date' => 'JANUARY 2026', 'cat' => 'INFRASTRUCTURE', 'title' => 'Navigating Supply Chain Volatility Through Regional Hub Redundancy', 'slug' => 'navigating-supply-chain-volatility'],
    ];

    $faq = [
        ['q' => 'What is Northline’s core engineering specialization?', 'a' => 'We specialize in industrial engineering, automated logistics infrastructure, operational optimization, and enterprise technology integration for B2B enterprises.'],
        ['q' => 'How do you handle project risk and safety compliance?', 'a' => 'Every project adheres to strict international safety standards (ISO 45001 / OSHA) with dedicated site safety officers and milestone governance.'],
        ['q' => 'Can Northline integrate with our existing legacy systems?', 'a' => 'Yes. Our technology integration team builds secure API bridges and middleware to unify legacy SCADA, ERP, and WMS platforms.'],
        ['q' => 'What is the typical timeline for an industrial deployment?', 'a' => 'Deployments range from 3-month operational optimizations to 18-month mega-infrastructure projects based on scope.'],
        ['q' => 'Do you provide post-handover maintenance and telemetry support?', 'a' => 'Yes. We offer 24/7 SLA-backed telemetry monitoring, remote diagnostics, and scheduled on-site maintenance contracts.'],
        ['q' => 'How can we initiate a technical consultation?', 'a' => 'You can schedule a consultation with our engineering directors via WhatsApp or by submitting our project inquiry form.'],
    ];

    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Northline — Complex Work & Industrial Engineering')
@section('meta_description', 'Northline is a premier B2B industrial engineering, operational excellence, and technology integration firm. Discover our capabilities and industrial case studies.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $projects[0]['img'])

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Northline Swiss Business Editorial Practice',
        'description' => 'Industrial engineering, operations, and technology integration firm.',
        'url' => $canonicalUrl, 'image' => $projects[0]['img'],
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    
    body:has(.sw-page) > header.glass-nav, body:has(.sw-page) > header:not(.sw-nav), body:has(.sw-page) > footer, body:has(.sw-page) > .glow-orb { display:none !important; }
    
    .sw-page { --sw-bg:#FFFFFF; --sw-ink:#111318; --sw-blue:#1457ED; --sw-light:#E8EBF0; --sw-gray:#A8AFBA; --sw-muted:#5A6376; --sw-border:#E2E6EE; color:var(--sw-ink); background:var(--sw-bg); font-family:'Inter',sans-serif; }
    .sw-container { width:min(1280px, calc(100% - 64px)); margin-inline:auto; }
    
    /* Navigation */
    .sw-nav { position:sticky; top:0; z-index:50; background:rgba(255,255,255,0.95); border-bottom:1px solid var(--sw-border); backdrop-filter:blur(12px); }
    .sw-nav-inner { display:flex; align-items:center; justify-content:space-between; height:80px; }
    .sw-logo { font-family:'Inter',sans-serif; font-size:1.35rem; font-weight:800; letter-spacing:-0.03em; color:var(--sw-ink); text-decoration:none; text-transform:uppercase; display:flex; align-items:center; gap:8px; }
    .sw-menu { display:flex; align-items:center; gap:32px; }
    .sw-menu a { color:var(--sw-muted); font-size:.82rem; font-weight:600; text-decoration:none; text-transform:uppercase; letter-spacing:.05em; transition:color .2s; }
    .sw-menu a:hover { color:var(--sw-blue); }
    .sw-nav-cta { padding:12px 24px; background:var(--sw-blue); color:#fff; font-size:.82rem; font-weight:700; text-decoration:none; text-transform:uppercase; letter-spacing:.05em; transition:background .2s; }
    .sw-nav-cta:hover { background:#0e44bc; }
    
    /* Hero */
    .sw-hero { padding:80px 0 90px; border-bottom:1px solid var(--sw-border); }
    .sw-hero-grid { display:grid; grid-template-columns:1.1fr .9fr; gap:60px; align-items:center; }
    .sw-eyebrow { display:inline-flex; align-items:center; gap:8px; font-size:.75rem; font-weight:700; letter-spacing:.15em; text-transform:uppercase; color:var(--sw-blue); margin-bottom:20px; }
    .sw-eyebrow::before { content:''; width:12px; height:2px; background:var(--sw-blue); display:inline-block; }
    .sw-hero h1 { font-size:clamp(2.8rem, 5.2vw, 4.8rem); font-weight:800; line-height:1.05; letter-spacing:-0.03em; margin:0 0 24px; }
    .sw-hero p { color:var(--sw-muted); font-size:1.1rem; line-height:1.7; margin:0 0 35px; max-width:540px; }
    .sw-hero-actions { display:flex; gap:16px; flex-wrap:wrap; margin-bottom:50px; }
    .sw-btn { display:inline-flex; align-items:center; gap:8px; padding:15px 28px; font-size:.82rem; font-weight:700; text-decoration:none; text-transform:uppercase; letter-spacing:.05em; transition:all .2s; }
    .sw-btn-blue { background:var(--sw-blue); color:#fff; }
    .sw-btn-blue:hover { background:#0e44bc; transform:translateY(-1px); }
    .sw-btn-ghost { background:transparent; border:1px solid var(--sw-border); color:var(--sw-ink); }
    .sw-btn-ghost:hover { border-color:var(--sw-ink); }
    .sw-hero-img-wrap { position:relative; }
    .sw-hero-img { width:100%; height:480px; object-fit:cover; border:1px solid var(--sw-border); display:block; }
    .sw-hero-props { display:grid; grid-template-columns:repeat(3, 1fr); gap:24px; border-top:1px solid var(--sw-border); padding-top:35px; }
    .sw-prop-item .num { font-size:1.5rem; font-weight:800; color:var(--sw-blue); font-family:monospace; display:block; margin-bottom:6px; }
    .sw-prop-item .ttl { font-size:.85rem; font-weight:700; text-transform:uppercase; color:var(--sw-ink); margin-bottom:4px; }
    .sw-prop-item .desc { font-size:.78rem; color:var(--sw-muted); line-height:1.5; }

    /* Statistics */
    .sw-stats { background:var(--sw-light); border-bottom:1px solid var(--sw-border); padding:60px 0; }
    .sw-stats-grid { display:grid; grid-template-columns:repeat(4, 1fr); gap:30px; }
    .sw-stat-card .val { font-size:3rem; font-weight:800; letter-spacing:-0.03em; color:var(--sw-ink); font-family:monospace; margin-bottom:8px; display:block; }
    .sw-stat-card .lbl { font-size:.85rem; font-weight:700; text-transform:uppercase; color:var(--sw-ink); margin-bottom:4px; }
    .sw-stat-card .sub { font-size:.78rem; color:var(--sw-muted); }

    /* General Section */
    .sw-section { padding:100px 0; border-bottom:1px solid var(--sw-border); }
    .sw-section-header { margin-bottom:60px; }
    .sw-section-header h2 { font-size:clamp(2.2rem, 4vw, 3.5rem); font-weight:800; letter-spacing:-0.03em; margin:12px 0 0; }

    /* Overview */
    .sw-overview-grid { display:grid; grid-template-columns:1.2fr .8fr; gap:60px; align-items:center; }
    .sw-overview-text h2 { font-size:clamp(2.2rem, 4vw, 3.5rem); font-weight:800; letter-spacing:-0.03em; margin:12px 0 24px; line-height:1.1; }
    .sw-overview-text p { color:var(--sw-muted); font-size:1.08rem; line-height:1.75; margin:0 0 20px; }
    .sw-quote-box { background:var(--sw-light); border-left:4px solid var(--sw-blue); padding:30px; }
    .sw-quote-box p { font-size:1.1rem; font-weight:600; color:var(--sw-ink); margin:0 0 12px; line-height:1.6; }
    .sw-quote-box span { font-size:.8rem; color:var(--sw-muted); text-transform:uppercase; letter-spacing:.05em; }

    /* Capabilities Rows */
    .sw-caps-list { display:flex; flex-direction:column; }
    .sw-cap-row { display:grid; grid-template-columns:80px 1.2fr 1.5fr 1fr; gap:30px; align-items:center; padding:35px 0; border-bottom:1px solid var(--sw-border); transition:background .2s; }
    .sw-cap-row:hover { background:var(--sw-light); padding-inline:20px; }
    .sw-cap-num { font-family:monospace; font-size:1.5rem; font-weight:800; color:var(--sw-blue); }
    .sw-cap-name h3 { font-size:1.25rem; font-weight:700; margin:0; }
    .sw-cap-short { color:var(--sw-muted); font-size:.92rem; line-height:1.6; margin:0; }
    .sw-cap-prob { font-size:.82rem; color:var(--sw-ink); background:var(--sw-light); padding:12px 16px; border-radius:4px; border:1px solid var(--sw-border); }

    /* Industries */
    .sw-ind-grid { display:grid; grid-template-columns:repeat(3, 1fr); gap:30px; }
    .sw-ind-card { border:1px solid var(--sw-border); background:#fff; overflow:hidden; }
    .sw-ind-card img { width:100%; height:220px; object-fit:cover; display:block; border-bottom:1px solid var(--sw-border); }
    .sw-ind-body { padding:25px; }
    .sw-ind-body h3 { font-size:1.2rem; font-weight:700; margin:0 0 10px; }
    .sw-ind-body p { color:var(--sw-muted); font-size:.9rem; line-height:1.6; margin:0; }

    /* Projects Grid */
    .sw-proj-grid { display:grid; grid-template-columns:1fr 1fr; gap:40px; }
    .sw-proj-card { border:1px solid var(--sw-border); background:#fff; padding:30px; }
    .sw-proj-card img { width:100%; height:320px; object-fit:cover; margin-bottom:25px; border:1px solid var(--sw-border); display:block; }
    .sw-proj-meta { display:flex; justify-content:space-between; font-size:.75rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; color:var(--sw-blue); margin-bottom:12px; }
    .sw-proj-card h3 { font-size:1.6rem; font-weight:800; margin:0 0 12px; }
    .sw-proj-card p { color:var(--sw-muted); font-size:.95rem; line-height:1.7; margin:0 0 20px; }
    .sw-proj-link { display:inline-flex; align-items:center; gap:8px; color:var(--sw-ink); font-size:.8rem; font-weight:700; text-transform:uppercase; text-decoration:none; letter-spacing:.05em; }
    .sw-proj-link:hover { color:var(--sw-blue); }

    /* Featured Case Study */
    .sw-case-banner { background:var(--sw-ink); color:#fff; padding:70px; border-radius:4px; display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:center; }
    .sw-case-banner h3 { font-size:clamp(2rem, 3.5vw, 3rem); font-weight:800; letter-spacing:-0.03em; margin:15px 0 20px; }
    .sw-case-banner p { color:#A8AFBA; font-size:1.02rem; line-height:1.75; margin:0 0 25px; }
    .sw-case-img { width:100%; height:380px; object-fit:cover; border:1px solid #333; display:block; }

    /* Approach */
    .sw-app-grid { display:grid; grid-template-columns:repeat(4, 1fr); gap:24px; }
    .sw-app-card { background:var(--sw-light); border:1px solid var(--sw-border); padding:35px 28px; }
    .sw-app-step { font-family:monospace; font-size:1.4rem; font-weight:800; color:var(--sw-blue); margin-bottom:15px; display:block; }
    .sw-app-card h4 { font-size:1.15rem; font-weight:700; margin:0 0 10px; }
    .sw-app-card p { color:var(--sw-muted); font-size:.9rem; line-height:1.7; margin:0; }

    /* Process */
    .sw-proc-grid { display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; }
    .sw-proc-card { border:1px solid var(--sw-border); padding:30px; background:#fff; }
    .sw-proc-num { font-family:monospace; font-size:2rem; font-weight:800; color:var(--sw-blue); margin-bottom:15px; display:block; }
    .sw-proc-card h4 { font-size:1.1rem; font-weight:700; margin:0 0 8px; }
    .sw-proc-card p { color:var(--sw-muted); font-size:.88rem; line-height:1.6; margin:0; }

    /* Testimonials */
    .sw-testi-grid { display:grid; grid-template-columns:1fr 1fr; gap:30px; }
    .sw-testi-card { background:var(--sw-light); border:1px solid var(--sw-border); padding:40px; display:flex; flex-direction:column; justify-content:space-between; }
    .sw-testi-card p { font-size:1.15rem; font-weight:600; line-height:1.7; margin:0 0 30px; color:var(--sw-ink); }
    .sw-testi-author strong { display:block; font-size:.95rem; font-weight:700; }
    .sw-testi-author span { color:var(--sw-muted); font-size:.8rem; }

    /* Insights */
    .sw-ins-grid { display:grid; grid-template-columns:repeat(3, 1fr); gap:30px; }
    .sw-ins-card { border:1px solid var(--sw-border); padding:30px; background:#fff; display:flex; flex-direction:column; justify-content:space-between; }
    .sw-ins-meta { display:flex; justify-content:space-between; font-size:.72rem; font-weight:700; text-transform:uppercase; color:var(--sw-blue); margin-bottom:15px; letter-spacing:.05em; }
    .sw-ins-card h3 { font-size:1.2rem; font-weight:700; line-height:1.5; margin:0 0 20px; }
    .sw-ins-link { font-size:.78rem; font-weight:700; text-transform:uppercase; color:var(--sw-ink); text-decoration:none; letter-spacing:.05em; }
    .sw-ins-link:hover { color:var(--sw-blue); }

    /* FAQ */
    .sw-faq-grid { display:grid; grid-template-columns:1fr; gap:16px; max-width:900px; margin:0 auto; }
    .sw-faq-item { border:1px solid var(--sw-border); padding:24px 30px; background:#fff; }
    .sw-faq-item h4 { font-size:1.1rem; font-weight:700; margin:0 0 8px; }
    .sw-faq-item p { color:var(--sw-muted); font-size:.95rem; line-height:1.7; margin:0; }

    /* Inquiry */
    .sw-form-box { background:var(--sw-light); border:1px solid var(--sw-border); padding:50px; max-width:900px; margin:0 auto; }
    .sw-form-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px; }
    .sw-form-group { display:flex; flex-direction:column; gap:8px; }
    .sw-form-group.full { grid-column:span 2; }
    .sw-form-group label { font-size:.78rem; font-weight:700; letter-spacing:.05em; text-transform:uppercase; color:var(--sw-ink); }
    .sw-form-group input, .sw-form-group select, .sw-form-group textarea { padding:14px 18px; background:#fff; border:1px solid var(--sw-border); color:var(--sw-ink); font-family:'Inter',sans-serif; font-size:.95rem; }
    .sw-form-group input:focus, .sw-form-group select:focus, .sw-form-group textarea:focus { outline:none; border-color:var(--sw-blue); }

    /* Footer */
    .sw-footer { background:var(--sw-ink); color:#A8AFBA; padding:80px 0 40px; font-size:.9rem; }
    .sw-footer-grid { display:grid; grid-template-columns:1.5fr 1fr 1fr 1fr; gap:50px; margin-bottom:50px; }
    .sw-footer h4 { color:#FFFFFF; font-size:1rem; font-weight:700; margin:0 0 16px; letter-spacing:.05em; text-transform:uppercase; }
    .sw-footer a { display:block; color:#A8AFBA; text-decoration:none; margin-bottom:10px; transition:color .2s; }
    .sw-footer a:hover { color:#fff; }
    .sw-footer-bottom { border-top:1px solid #222630; padding-top:25px; display:flex; justify-content:space-between; align-items:center; font-size:.78rem; color:#6B7280; }
    
    .sw-demo-bar { background:#111318; color:#E2E8F0; padding:10px 24px; font-size:.78rem; display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #222630; }
    .sw-demo-bar a { color:#38bdf8; text-decoration:none; font-weight:600; }

    @media(max-width:1024px) { .sw-hero-grid, .sw-overview-grid, .sw-cap-row, .sw-ind-grid, .sw-proj-grid, .sw-case-banner, .sw-app-grid, .sw-proc-grid, .sw-testi-grid, .sw-ins-grid, .sw-footer-grid, .sw-stats-grid, .sw-form-grid { grid-template-columns:1fr; } .sw-menu { display:none; } }
</style>
@endsection

@section('content')
<div class="sw-demo-bar">
    <span>💡 <strong>Demo Template Preview:</strong> Northline (Swiss Business Editorial B2B Engineering)</span>
    <div>
        <a href="{{ $galleryUrl }}">← Back to Design Gallery</a> | 
        <a href="{{ $mainUrl }}">Juki Website Services</a>
    </div>
</div>

<main class="sw-page">
    <nav class="sw-nav">
        <div class="sw-container sw-nav-inner">
            <a href="{{ $canonicalUrl }}" class="sw-logo">
                NORTHLINE
            </a>
            <div class="sw-menu">
                <a href="#about">About</a>
                <a href="#capabilities">Capabilities</a>
                <a href="#industries">Industries</a>
                <a href="#projects">Projects</a>
                <a href="#approach">Approach</a>
                <a href="#faq">FAQ</a>
                <a href="#inquiry" class="sw-nav-cta">Contact</a>
            </div>
        </div>
    </nav>

    <header class="sw-hero">
        <div class="sw-container">
            <div class="sw-hero-grid">
                <div>
                    <div class="sw-eyebrow">Corporate Profile / 2026</div>
                    <h1>Built for complex work. Trusted for what comes next.</h1>
                    <p>We help organizations deliver complex projects through engineering, operations, and technology.</p>
                    <div class="sw-hero-actions">
                        <a href="#capabilities" class="sw-btn sw-btn-blue">Explore capabilities ↗</a>
                        <a href="#projects" class="sw-btn sw-btn-ghost">View selected work →</a>
                    </div>
                </div>
                <div class="sw-hero-img-wrap">
                    <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1200&q=80" alt="Northline Engineering Team" class="sw-hero-img" width="1200" height="760" fetchpriority="high">
                </div>
            </div>
            <div class="sw-hero-props">
                @foreach($stats as $st)
                <div class="sw-prop-item">
                    <span class="num">{{ $st['num'] }}</span>
                    <div class="ttl">{{ $st['lbl'] }}</div>
                    <div class="desc">{{ $st['sub'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </header>

    <div class="sw-stats">
        <div class="sw-container sw-stats-grid">
            <div class="sw-stat-card">
                <span class="val">15+</span>
                <div class="lbl">Years Experience</div>
                <div class="sub">Established industrial engineering</div>
            </div>
            <div class="sw-stat-card">
                <span class="val">120+</span>
                <div class="lbl">Projects Delivered</div>
                <div class="sub">Across Southeast Asia</div>
            </div>
            <div class="sw-stat-card">
                <span class="val">99.8%</span>
                <div class="lbl">On-Time Handover</div>
                <div class="sub">Rigorous milestone governance</div>
            </div>
            <div class="sw-stat-card">
                <span class="val">12</span>
                <div class="lbl">Global Partners</div>
                <div class="sub">Enterprise technology alliance</div>
            </div>
        </div>
    </div>

    <section id="about" class="sw-section">
        <div class="sw-container sw-overview-grid">
            <div class="sw-overview-text">
                <div class="sw-eyebrow">01 — Company Overview</div>
                <h2>A clearer view of what we do.</h2>
                <p>NORTHLINE is a trusted B2B partner for companies that need more than a vendor — they need a strategic ally. We combine deep industry expertise with innovative solutions to help you move forward with confidence.</p>
                <p>From large-scale industrial infrastructure to complex technology migrations, our cross-functional teams work side-by-side with your leadership to ensure seamless execution.</p>
            </div>
            <div>
                <div class="sw-quote-box">
                    <p>“Turning complex challenges into sustainable growth.”</p>
                    <span>With over a decade of experience, we've successfully delivered projects across multiple industries in Indonesia and beyond.</span>
                </div>
            </div>
        </div>
    </section>

    <section id="capabilities" class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">02 — Capabilities</div>
                <h2>Expertise, organised around outcomes.</h2>
            </div>
            <div class="sw-caps-list">
                @foreach($capabilities as $cap)
                <div class="sw-cap-row">
                    <span class="sw-cap-num">{{ $cap['num'] }}</span>
                    <div class="sw-cap-name">
                        <h3>{{ $cap['name'] }}</h3>
                    </div>
                    <p class="sw-cap-short">{{ $cap['short'] }}</p>
                    <div class="sw-cap-prob">
                        <strong>Problem Solved:</strong> {{ $cap['problem'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="industries" class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">03 — Industries We Serve</div>
                <h2>Sector-specific depth and execution.</h2>
            </div>
            <div class="sw-ind-grid">
                @foreach($industries as $ind)
                <div class="sw-ind-card">
                    <img src="{{ $ind['img'] }}" alt="{{ $ind['name'] }}" width="800" height="220" loading="lazy">
                    <div class="sw-ind-body">
                        <h3>{{ $ind['name'] }}</h3>
                        <p>{{ $ind['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="projects" class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">04 — Selected Work / 2022–2026</div>
                <h2>Projects that create impact.</h2>
            </div>
            <div class="sw-proj-grid">
                @foreach($projects as $proj)
                <div class="sw-proj-card">
                    <img src="{{ $proj['img'] }}" alt="{{ $proj['name'] }}" width="1200" height="800" loading="lazy">
                    <div class="sw-proj-meta">
                        <span>{{ $proj['industry'] }}</span>
                        <span>{{ $proj['location'] }}</span>
                    </div>
                    <h3>{{ $proj['name'] }}</h3>
                    <p>{{ $proj['overview'] }}</p>
                    <a href="#modal-{{ $proj['id'] }}" class="sw-proj-link">Read case study →</a>
                </div>

                <!-- Case Study Modal / Detail View -->
                <div id="modal-{{ $proj['id'] }}" class="ae-case-modal" style="display:none; position:fixed; inset:0; z-index:100; background:rgba(0,0,0,0.7); backdrop-filter:blur(5px); place-items:center; padding:20px;">
                    <!-- handled via css target or simple popup -->
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">05 — Featured Case Study</div>
                <h2>Megaproject execution at scale.</h2>
            </div>
            <div class="sw-case-banner">
                <div>
                    <span style="color:var(--sw-blue); font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em;">{{ $caseStudyFeatured['industry'] }} • {{ $caseStudyFeatured['location'] }}</span>
                    <h3>{{ $caseStudyFeatured['name'] }}</h3>
                    <p>{{ $caseStudyFeatured['overview'] }}</p>
                    <div style="margin-bottom:25px; font-size:.9rem; color:#E8EBF0;">
                        <strong>Challenge:</strong> {{ $caseStudyFeatured['challenge'] }}<br>
                        <strong>Solution:</strong> {{ $caseStudyFeatured['solution'] }}<br>
                        <strong>Outcome:</strong> <span style="color:#38bdf8; font-weight:700;">{{ $caseStudyFeatured['outcome'] }}</span>
                    </div>
                    <a href="{{ $whatsappUrl }}" class="sw-btn sw-btn-blue" style="background:#fff; color:#111318;">Request Full Report →</a>
                </div>
                <div>
                    <img src="{{ $caseStudyFeatured['img'] }}" alt="{{ $caseStudyFeatured['name'] }}" class="sw-case-img" width="1400" height="900" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <section id="approach" class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">06 — Our Approach</div>
                <h2>How we ensure operational excellence.</h2>
            </div>
            <div class="sw-app-grid">
                @foreach($approach as $app)
                <div class="sw-app-card">
                    <span class="sw-app-step">{{ $app['step'] }}</span>
                    <h4>{{ $app['title'] }}</h4>
                    <p>{{ $app['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">07 — Project Process</div>
                <h2>Milestone-driven execution workflow.</h2>
            </div>
            <div class="sw-proc-grid">
                @foreach($process as $proc)
                <div class="sw-proc-card">
                    <span class="sw-proc-num">{{ $proc['num'] }}</span>
                    <h4>{{ $proc['title'] }}</h4>
                    <p>{{ $proc['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">08 — Clients and Testimonials</div>
                <h2>Trusted by industry leaders.</h2>
            </div>
            <div class="sw-testi-grid">
                @foreach($testimonials as $t)
                <div class="sw-testi-card">
                    <p>“{{ $t['quote'] }}”</p>
                    <div class="sw-testi-author">
                        <strong>{{ $t['author'] }}</strong>
                        <span>{{ $t['role'] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">09 — Insights</div>
                <h2>Latest engineering & operational perspectives.</h2>
            </div>
            <div class="sw-ins-grid">
                @foreach($insights as $ins)
                <div class="sw-ins-card">
                    <div>
                        <div class="sw-ins-meta">
                            <span>{{ $ins['date'] }}</span>
                            <span>{{ $ins['cat'] }}</span>
                        </div>
                        <h3>{{ $ins['title'] }}</h3>
                    </div>
                    <a href="{{ $whatsappUrl }}" class="sw-ins-link">Read perspective →</a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="faq" class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">10 — FAQ</div>
                <h2>Frequently asked technical questions.</h2>
            </div>
            <div class="sw-faq-grid">
                @foreach($faq as $item)
                <div class="sw-faq-item">
                    <h4>{{ $item['q'] }}</h4>
                    <p>{{ $item['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="inquiry" class="sw-section">
        <div class="sw-container">
            <div class="sw-section-header">
                <div class="sw-eyebrow">11 — Project Inquiry</div>
                <h2>Let's discuss your next project.</h2>
            </div>
            <div class="sw-form-box">
                <p style="color:var(--sw-muted); margin-bottom:30px; line-height:1.7;">Tell us about your project requirements, technical challenges, and target timeline. Our engineering directors will respond within 24 hours.</p>
                <form action="{{ $whatsappUrl }}" method="GET" target="_blank">
                    <div class="sw-form-grid">
                        <div class="sw-form-group">
                            <label>Your Name *</label>
                            <input type="text" placeholder="e.g. Budi Santoso" required>
                        </div>
                        <div class="sw-form-group">
                            <label>Company / Organization *</label>
                            <input type="text" placeholder="e.g. PT Industri Nusantara" required>
                        </div>
                        <div class="sw-form-group">
                            <label>Email Address *</label>
                            <input type="email" placeholder="budi@industri.com" required>
                        </div>
                        <div class="sw-form-group">
                            <label>Engineering Domain *</label>
                            <select required>
                                <option value="">Select capability scope...</option>
                                <option>Engineering & Project Delivery</option>
                                <option>Operational Excellence</option>
                                <option>Technology Integration</option>
                                <option>Strategic Advisory</option>
                            </select>
                        </div>
                        <div class="sw-form-group full">
                            <label>Project Scope & Requirements *</label>
                            <textarea rows="4" placeholder="Describe plant location, scale, technical specifications, and milestones..." required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="sw-btn sw-btn-blue" style="width:100%; justify-content:center; padding:16px;">Submit Project Inquiry →</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="sw-footer">
        <div class="sw-container">
            <div class="sw-footer-grid">
                <div>
                    <h4>Northline</h4>
                    <p style="margin-top:15px; line-height:1.7;">Industrial engineering, operations, and technology integration firm helping complex enterprises build what comes next.</p>
                </div>
                <div>
                    <h4>Navigation</h4>
                    <a href="#about">About Us</a>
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
                    <h4>Engineering Desk</h4>
                    <a href="{{ $whatsappUrl }}">WhatsApp Direct</a>
                    <a href="#inquiry">Project Inquiry Form</a>
                    <a href="{{ $whatsappUrl }}">Book Technical Call</a>
                </div>
            </div>
            <div class="sw-footer-bottom">
                <span>© {{ date('Y') }} Northline. All rights reserved.</span>
                <span>Swiss Business Editorial B2B Concept • Juki SEOFAST Showcase</span>
            </div>
        </div>
    </footer>
</main>
<script>
document.querySelectorAll('.sw-cap-row, .sw-ind-card, .sw-proj-card, .sw-app-card, .sw-proc-card, .sw-ins-card, .sw-faq-item').forEach((el) => {
    el.style.opacity = '0'; el.style.transform = 'translateY(15px)';
    const reveal = () => { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; el.style.transition = 'opacity .4s ease, transform .4s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .1 }).observe(el);
});
</script>
@endsection
