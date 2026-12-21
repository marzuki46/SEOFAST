@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/b2b-capability');
    $heroImage = asset('assets/website-designs/saka-timber.svg');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo, saya tertarik dengan template Saka Timber Trade Portal untuk website B2B furniture exporter.');
    
    $skus = [
        ['sku' => 'SK-8801', 'name' => 'Jepara Teak Dining Table', 'material' => 'Solid Grade-A Teak', 'moq' => '20 pcs', 'cbm' => '0.45 CBM', 'lead' => '8 wks', 'badge' => 'Best Seller'],
        ['sku' => 'SK-8802', 'name' => 'Bali Rattan Lounge Chair', 'material' => 'Natural Kubu Rattan', 'moq' => '40 pcs', 'cbm' => '0.30 CBM', 'lead' => '6 wks', 'badge' => 'New Arrival'],
        ['sku' => 'SK-8803', 'name' => 'Merapi Sideboard Console', 'material' => 'Indonesian Mahogany', 'moq' => '15 pcs', 'cbm' => '0.62 CBM', 'lead' => '9 wks', 'badge' => 'Contract Grade'],
        ['sku' => 'SK-8804', 'name' => 'Java Stackable Bar Stool', 'material' => 'Teak & Iron Frame', 'moq' => '50 pcs', 'cbm' => '0.20 CBM', 'lead' => '6 wks', 'badge' => 'High Volume'],
    ];

    $faq = [
        ['q' => 'How does Saka Timber manage container consolidation?', 'a' => 'We combine mixed SKUs into 20ft or 40ft high-cube containers with protective master carton packaging and drop-test certification.'],
        ['q' => 'Can we request custom private label stamping?', 'a' => 'Yes. OEM/ODM branding, custom brass plaques, laser-etched SKU codes, and bespoke hangtags are available for wholesale partners.'],
        ['q' => 'What are the payment and LC terms?', 'a' => 'Standard export terms are 30% deposit upon order confirmation and 70% against Bill of Lading copy or Irrevocable LC at sight.'],
        ['q' => 'Are material legal timber certificates included?', 'a' => 'Yes. All teak and mahogany shipments include SVLK (Indonesia Legal Wood) certification and V-Legal document sets.'],
    ];

    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Saka Timber Trade Portal — B2B Furniture Exporter')
@section('meta_description', 'B2B Trade Portal for Saka Timber, Indonesian sustainable teak and mahogany furniture exporter. Live spec sheet, container load calculator, MOQ rules, and instant RFQ.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Saka Timber Trade Portal',
        'description' => 'B2B Trade Portal for Indonesian sustainable teak and mahogany furniture exporter.',
        'url' => $canonicalUrl, 'image' => $heroImage,
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
    body:has(.st-page) > header.glass-nav, body:has(.st-page) > footer, body:has(.st-page) > .glow-orb { display:none; }
    .st-page { --st-bg:#020617; --st-surface:#0f172a; --st-card:#1e293b; --st-border:#334155; --st-primary:#22c55e; --st-cyan:#38bdf8; --st-text:#f8fafc; --st-muted:#94a3b8; color:var(--st-text); background:var(--st-bg); font-family:'Plus Jakarta Sans',sans-serif; }
    .st-page h1, .st-page h2, .st-page h3, .st-page .mono { font-family:'JetBrains Mono',monospace; }
    .st-container { width:min(1280px, calc(100% - 48px)); margin-inline:auto; }
    .st-nav { position:sticky; top:0; z-index:40; background:rgba(2,6,23,0.9); border-bottom:1px solid var(--st-border); backdrop-filter:blur(16px); }
    .st-nav-inner { display:flex; align-items:center; justify-content:space-between; height:76px; }
    .st-logo { display:flex; align-items:center; gap:12px; color:#fff; text-decoration:none; font-weight:800; letter-spacing:.05em; }
    .st-logo-badge { width:34px; height:34px; display:grid; place-items:center; background:var(--st-primary); color:#020617; font-weight:900; font-size:.85rem; }
    .st-menu { display:flex; align-items:center; gap:28px; }
    .st-menu a { color:var(--st-muted); font-size:.82rem; font-weight:600; text-decoration:none; transition:color .2s; }
    .st-menu a:hover { color:var(--st-primary); }
    .st-nav-cta { padding:10px 18px; background:var(--st-primary); color:#020617; font-weight:700; font-size:.82rem; text-decoration:none; border-radius:4px; }
    .st-hero { padding:80px 0 90px; border-bottom:1px solid var(--st-border); background:linear-gradient(180deg, #090d16 0%, #020617 100%); }
    .st-hero-grid { display:grid; grid-template-columns:1.1fr .9fr; gap:60px; align-items:center; }
    .st-tag { display:inline-flex; align-items:center; gap:8px; padding:6px 12px; background:rgba(34,197,94,0.1); border:1px solid rgba(34,197,94,0.3); color:var(--st-primary); font-size:.72rem; font-weight:700; letter-spacing:.1em; text-transform:uppercase; margin-bottom:20px; }
    .st-hero h1 { font-size:clamp(2.5rem, 4.5vw, 4.2rem); line-height:1.05; letter-spacing:-.03em; margin:0 0 20px; }
    .st-hero h1 span { color:var(--st-primary); }
    .st-hero p { color:var(--st-muted); font-size:1.05rem; line-height:1.7; max-width:560px; margin:0 0 30px; }
    .st-actions { display:flex; gap:16px; flex-wrap:wrap; }
    .st-btn { padding:14px 24px; font-weight:700; font-size:.85rem; text-decoration:none; border-radius:4px; display:inline-flex; align-items:center; justify-content:center; transition:all .2s; }
    .st-btn-primary { background:var(--st-primary); color:#020617; }
    .st-btn-primary:hover { opacity:.9; transform:translateY(-1px); }
    .st-btn-outline { background:transparent; border:1px solid var(--st-border); color:#fff; }
    .st-btn-outline:hover { border-color:var(--st-primary); color:var(--st-primary); }
    .st-hero-card { background:var(--st-surface); border:1px solid var(--st-border); border-radius:8px; padding:24px; position:relative; box-shadow:0 25px 50px -12px rgba(0,0,0,0.5); }
    .st-hero-card img { width:100%; border-radius:4px; border:1px solid var(--st-border); display:block; }
    .st-metrics { display:grid; grid-template-columns:repeat(4, 1fr); border-bottom:1px solid var(--st-border); background:var(--st-surface); }
    .st-metric { padding:24px; border-right:1px solid var(--st-border); text-align:center; }
    .st-metric:last-child { border-right:0; }
    .st-metric .num { display:block; font-size:1.5rem; font-weight:800; color:#fff; font-family:'JetBrains Mono',monospace; }
    .st-metric .lbl { display:block; font-size:.75rem; color:var(--st-muted); margin-top:4px; text-transform:uppercase; letter-spacing:.05em; }
    .st-section { padding:100px 0; }
    .st-section-title { margin-bottom:50px; }
    .st-section-title h2 { font-size:2.4rem; margin:10px 0 15px; letter-spacing:-.02em; }
    .st-section-title p { color:var(--st-muted); max-width:600px; font-size:1rem; line-height:1.6; }
    .st-sku-grid { display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; }
    .st-sku-card { background:var(--st-surface); border:1px solid var(--st-border); border-radius:8px; overflow:hidden; display:flex; flex-direction:column; transition:border-color .2s, transform .2s; }
    .st-sku-card:hover { border-color:var(--st-primary); transform:translateY(-4px); }
    .st-sku-header { padding:16px; background:var(--st-card); border-bottom:1px solid var(--st-border); display:flex; justify-content:space-between; align-items:center; }
    .st-sku-code { font-size:.75rem; color:var(--st-primary); font-weight:700; }
    .st-sku-badge { font-size:.65rem; padding:3px 8px; background:rgba(56,189,248,0.1); color:var(--st-cyan); border-radius:3px; font-weight:600; }
    .st-sku-body { padding:20px; flex:1; display:flex; flex-direction:column; justify-content:space-between; }
    .st-sku-body h3 { font-size:1.1rem; margin:0 0 8px; }
    .st-sku-body p { color:var(--st-muted); font-size:.85rem; margin:0 0 16px; }
    .st-sku-specs { display:grid; grid-template-columns:1fr 1fr; gap:8px; padding-top:14px; border-top:1px solid var(--st-border); font-size:.78rem; }
    .st-sku-specs span { color:var(--st-muted); display:block; }
    .st-sku-specs strong { color:#fff; display:block; margin-top:2px; font-family:'JetBrains Mono',monospace; }
    .st-sku-btn { display:block; width:100%; margin-top:16px; padding:10px; background:var(--st-card); border:1px solid var(--st-border); color:#fff; text-align:center; font-weight:700; font-size:.78rem; text-decoration:none; border-radius:4px; transition:background .2s, border-color .2s; }
    .st-sku-btn:hover { background:var(--st-primary); color:#020617; border-color:var(--st-primary); }
    .st-calc { background:var(--st-surface); border:1px solid var(--st-border); border-radius:12px; padding:40px; display:grid; grid-template-columns:1fr 1fr; gap:40px; align-items:center; }
    .st-calc h3 { font-size:1.8rem; margin:0 0 15px; }
    .st-calc p { color:var(--st-muted); line-height:1.7; margin:0 0 25px; }
    .st-calc-box { background:var(--st-card); border:1px solid var(--st-border); border-radius:8px; padding:25px; }
    .st-calc-row { display:flex; justify-content:space-between; padding:12px 0; border-bottom:1px solid var(--st-border); font-size:.9rem; }
    .st-calc-row:last-child { border-bottom:0; }
    .st-faq-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .st-faq-card { background:var(--st-surface); border:1px solid var(--st-border); border-radius:8px; padding:24px; }
    .st-faq-card h4 { font-size:1.05rem; margin:0 0 10px; color:#fff; }
    .st-faq-card p { color:var(--st-muted); font-size:.9rem; line-height:1.6; margin:0; }
    .st-footer { border-top:1px solid var(--st-border); background:#010409; padding:60px 0 30px; color:var(--st-muted); font-size:.85rem; }
    .st-footer-grid { display:grid; grid-template-columns:2fr 1fr 1fr 1fr; gap:40px; margin-bottom:40px; }
    .st-footer h4 { color:#fff; font-size:.95rem; margin:0 0 15px; }
    .st-footer a { display:block; color:var(--st-muted); text-decoration:none; margin-bottom:10px; }
    .st-footer a:hover { color:var(--st-primary); }
    .st-footer-bottom { border-top:1px solid var(--st-border); padding-top:25px; display:flex; justify-content:space-between; align-items:center; font-size:.78rem; }
    @media(max-width:1024px) { .st-sku-grid { grid-template-columns:1fr 1fr; } .st-hero-grid, .st-calc { grid-template-columns:1fr; } .st-metrics { grid-template-columns:1fr 1fr; } .st-metric:nth-child(2) { border-right:0; } .st-metric:nth-child(-n+2) { border-bottom:1px solid var(--st-border); } }
    @media(max-width:768px) { .st-sku-grid, .st-faq-grid, .st-footer-grid { grid-template-columns:1fr; } .st-menu { display:none; } }
</style>
@endsection

@section('content')
<main class="st-page">
    <nav class="st-nav">
        <div class="st-container st-nav-inner">
            <a href="{{ $canonicalUrl }}" class="st-logo">
                <span class="st-logo-badge">ST</span>
                Saka Timber Trade Portal
            </a>
            <div class="st-menu">
                <a href="#katalog">Live SKUs</a>
                <a href="#calculator">Container Calc</a>
                <a href="#compliance">SVLK Compliance</a>
                <a href="#faq">Trade FAQ</a>
                <a href="{{ $whatsappUrl }}" class="st-nav-cta">Instant RFQ →</a>
            </div>
        </div>
    </nav>

    <header class="st-hero">
        <div class="st-container st-hero-grid">
            <div>
                <div class="st-tag">Verified Exporter Portal • Jepara, Indonesia</div>
                <h1>Sustainable Teak & Mahogany <span>Wholesale Sourcing.</span></h1>
                <p>Direct B2B trade portal for international furniture retailers and project developers. Live SKU specifications, container load metrics, and instant quotation dispatch.</p>
                <div class="st-actions">
                    <a href="{{ $whatsappUrl }}" class="st-btn st-btn-primary">Request Wholesale Price List →</a>
                    <a href="#katalog" class="st-btn st-btn-outline">Browse Live SKUs</a>
                </div>
            </div>
            <div class="st-hero-card">
                <img src="{{ $heroImage }}" alt="Saka Timber B2B Trade Portal Interface" width="1200" height="760" fetchpriority="high">
            </div>
        </div>
    </header>

    <div class="st-metrics">
        <div class="st-container" style="display:contents">
            <div class="st-metric">
                <span class="num">20ft / 40ft</span>
                <span class="lbl">Container Optimization</span>
            </div>
            <div class="st-metric">
                <span class="num">100% SVLK</span>
                <span class="lbl">Legal Indonesian Wood</span>
            </div>
            <div class="st-metric">
                <span class="num">OEM / ODM</span>
                <span class="lbl">Private Label Stamping</span>
            </div>
            <div class="st-metric">
                <span class="num">7-10 Weeks</span>
                <span class="lbl">Production Lead Time</span>
            </div>
        </div>
    </div>

    <section id="katalog" class="st-section">
        <div class="st-container">
            <div class="st-section-title">
                <span style="color:var(--st-primary); font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em;">Live Sourcing Line Sheet</span>
                <h2>Active export SKUs with verified MOQ & CBM.</h2>
                <p>Select items for your project brief or request mixed-container quotations directly through secure trade channels.</p>
            </div>
            <div class="st-sku-grid">
                @foreach($skus as $sku)
                <div class="st-sku-card">
                    <div class="st-sku-header">
                        <span class="st-sku-code mono">{{ $sku['sku'] }}</span>
                        <span class="st-sku-badge">{{ $sku['badge'] }}</span>
                    </div>
                    <div class="st-sku-body">
                        <div>
                            <h3>{{ $sku['name'] }}</h3>
                            <p>{{ $sku['material'] }}</p>
                        </div>
                        <div class="st-sku-specs">
                            <div>
                                <span>MOQ</span>
                                <strong class="mono">{{ $sku['moq'] }}</strong>
                            </div>
                            <div>
                                <span>CBM / Unit</span>
                                <strong class="mono">{{ $sku['cbm'] }}</strong>
                            </div>
                        </div>
                        <a href="{{ $whatsappUrl }}" class="st-sku-btn">Inquire for SKU →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="calculator" class="st-section" style="background:var(--st-surface); border-top:1px solid var(--st-border); border-bottom:1px solid var(--st-border);">
        <div class="st-container">
            <div class="st-calc">
                <div>
                    <span style="color:var(--st-primary); font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em;">Logistics Engine</span>
                    <h3>Container Load & Volume Estimator</h3>
                    <p>Accurate CBM calculation ensures zero wasted space in 20ft Standard or 40ft High-Cube shipments. Mix dining tables, seating, and storage units with precise carton dimension metrics.</p>
                    <a href="{{ $whatsappUrl }}" class="st-btn st-btn-primary">Calculate Container Load →</a>
                </div>
                <div class="st-calc-box">
                    <div class="st-calc-row">
                        <span style="color:var(--st-muted)">Container Type</span>
                        <strong class="mono" style="color:#fff">40ft High-Cube (40HC)</strong>
                    </div>
                    <div class="st-calc-row">
                        <span style="color:var(--st-muted)">Max Volumetric Capacity</span>
                        <strong class="mono" style="color:var(--st-primary)">68.0 CBM</strong>
                    </div>
                    <div class="st-calc-row">
                        <span style="color:var(--st-muted)">Recommended Load Limit</span>
                        <strong class="mono" style="color:#fff">61.2 CBM (90% Safe)</strong>
                    </div>
                    <div class="st-calc-row">
                        <span style="color:var(--st-muted)">Drop Test Certification</span>
                        <strong class="mono" style="color:var(--st-cyan)">ISTA 3A Passed</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="compliance" class="st-section">
        <div class="st-container">
            <div class="st-section-title">
                <span style="color:var(--st-primary); font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em;">Global Trade Compliance</span>
                <h2>SVLK Legal Wood & Export Standards.</h2>
                <p>Fully compliant with EU Timber Regulation (EUTR), Lacey Act (USA), and UK Timber Regulations.</p>
            </div>
            <div class="st-faq-grid">
                @foreach($faq as $item)
                <div class="st-faq-card">
                    <h4>{{ $item['q'] }}</h4>
                    <p>{{ $item['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="st-section" style="background:var(--st-primary); color:#020617; text-align:center; padding:90px 0;">
        <div class="st-container" style="max-width:700px;">
            <span style="font-size:.75rem; font-weight:800; text-transform:uppercase; letter-spacing:.15em; color:#064e3b;">Wholesale Partnership</span>
            <h2 style="font-size:clamp(2.2rem, 4vw, 3.5rem); margin:15px 0 20px; letter-spacing:-.03em;">Ready to source your next furniture collection?</h2>
            <p style="font-size:1.05rem; line-height:1.7; margin-bottom:30px; color:#064e3b;">Send your project specification, target SKUs, or container volume requirements to our export desk in Jepara.</p>
            <a href="{{ $whatsappUrl }}" class="st-btn" style="background:#020617; color:#fff; padding:16px 32px; font-size:.95rem;">Connect with Export Desk →</a>
        </div>
    </section>

    <footer class="st-footer">
        <div class="st-container">
            <div class="st-footer-grid">
                <div>
                    <h4>Saka Timber Trade Portal</h4>
                    <p>Sustainable Indonesian teak and mahogany furniture exporter serving international wholesale brands, hospitality projects, and design distributors.</p>
                </div>
                <div>
                    <h4>Navigation</h4>
                    <a href="#katalog">Live SKUs</a>
                    <a href="#calculator">Container Calc</a>
                    <a href="#compliance">SVLK Compliance</a>
                    <a href="#faq">Trade FAQ</a>
                </div>
                <div>
                    <h4>Cross Links</h4>
                    <a href="{{ $categoryUrl }}">Company Profile Categories</a>
                    <a href="{{ $galleryUrl }}">All Design Concepts</a>
                    <a href="{{ $mainUrl }}">Website Services</a>
                </div>
                <div>
                    <h4>Export Desk</h4>
                    <a href="{{ $whatsappUrl }}">WhatsApp Inquiry</a>
                    <a href="{{ $whatsappUrl }}">Request Price List</a>
                    <a href="{{ $whatsappUrl }}">Book Factory Visit</a>
                </div>
            </div>
            <div class="st-footer-bottom">
                <span>© {{ date('Y') }} Saka Timber Trade Portal. All rights reserved.</span>
                <span>Simulated B2B Trade Portal Concept • Juki SEOFAST Showcase</span>
            </div>
        </div>
    </footer>
</main>
<script>
document.querySelectorAll('.st-sku-card, .st-faq-card, .st-calc-box').forEach((el) => {
    el.style.opacity = '0'; el.style.transform = 'translateY(15px)';
    const reveal = () => { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; el.style.transition = 'opacity .4s ease, transform .4s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .1 }).observe(el);
});
</script>
@endsection
