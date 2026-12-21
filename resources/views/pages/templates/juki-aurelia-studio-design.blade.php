@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $categoryUrl = url('/jasa/website/contoh-desain/company-profile');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $canonicalUrl = url('/jasa/website/contoh-desain/company-profile/b2b-capability');
    $heroImage = asset('assets/website-designs/aurelia-studio.svg');
    $whatsappUrl = 'https://wa.me/'.$waNumber.'?text='.urlencode('Halo Aurelia Studio, saya tertarik mendiskusikan proyek arsitektur dan interior dengan pendekatan minimalis.');

    $projects = [
        ['num' => '01', 'name' => 'The Monolith Residence', 'loc' => 'Jakarta Selatan', 'year' => '2025', 'desc' => 'Eksplorasi beton ekspos, void cahaya alami, dan lanskap kering privat di tengah kota.'],
        ['num' => '02', 'name' => 'Senopati Private Gallery', 'loc' => 'Jakarta Pusat', 'year' => '2026', 'desc' => 'Ruang pamer seni privat dengan dinding travertine, baja hitam, dan pencahayaan museum.'],
        ['num' => '03', 'name' => 'Uluwatu Cliff Pavilion', 'loc' => 'Bali', 'year' => '2025', 'desc' => 'Struktur kantilever di atas tebing batu kapur dengan bukaan kaca tanpa bingkai menghadap Samudra Hindia.'],
        ['num' => '04', 'name' => 'Menteng Heritage Office', 'loc' => 'Jakarta Pusat', 'year' => '2024', 'desc' => 'Restorasi gedung kolonial menjadi kantor eksekutif dengan interior minimalis kayu jati tua.'],
    ];

    $faq = [
        ['q' => 'Bagaimana proses awal perancangan di Aurelia Studio?', 'a' => 'Kami memulainya dengan diskusi mendalam mengenai filosofi ruang, kebiasaan hidup atau kerja, orientasi tapak, dan batasan anggaran sebelum sketsa konsep pertama dibuat.'],
        ['q' => 'Apakah Aurelia Studio melayani konstruksi sekaligus?', 'a' => 'Ya. Kami menyediakan layanan terintegrasi mulai dari konsep arsitektur, desain interior, pengawasan struktur, hingga pemilihan material akhir.'],
        ['q' => 'Berapa rata-rata durasi pengerjaan desain arsitektur?', 'a' => 'Tahap konsep hingga dokumen kerja detail biasanya memerlukan waktu 3 hingga 6 bulan, bergantung pada skala dan kompleksitas proyek.'],
    ];

    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => collect($faq)->map(fn ($item) => ['@type' => 'Question', 'name' => $item['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a']]])->all()];
@endphp

@section('title', 'Aurelia Studio — Executive Minimal Architecture & Interior Design')
@section('meta_description', 'Aurelia Studio architecture and interior portfolio showcasing monumental minimalist design, spatial philosophy, selected projects, and private consultation.')
@section('canonical_url', $canonicalUrl)
@section('og_image', $heroImage)

@section('head_extra')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org', '@type' => 'WebPage', 'name' => 'Aurelia Studio Architecture',
        'description' => 'Executive minimal architecture and interior design studio portfolio.',
        'url' => $canonicalUrl, 'image' => $heroImage,
        'isPartOf' => ['@type' => 'WebPage', 'name' => 'Website Company Profile', 'url' => $categoryUrl],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
    <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Josefin+Sans:wght@300;400;500;600;700&display=swap');
    body:has(.as-page) > header.glass-nav, body:has(.as-page) > footer, body:has(.as-page) > .glow-orb { display:none; }
    .as-page { --as-bg:#FFFFFF; --as-ink:#171717; --as-muted:#737373; --as-accent:#A16207; --as-surface:#FAFAFA; --as-border:#E5E5E5; color:var(--as-ink); background:var(--as-bg); font-family:'Josefin Sans',sans-serif; }
    .as-page h1, .as-page h2, .as-page h3, .as-page .cinzel { font-family:'Cinzel',serif; }
    .as-container { width:min(1320px, calc(100% - 64px)); margin-inline:auto; }
    .as-nav { position:sticky; top:0; z-index:40; background:rgba(255,255,255,0.92); border-bottom:1px solid var(--as-border); backdrop-filter:blur(10px); }
    .as-nav-inner { display:flex; align-items:center; justify-content:space-between; height:84px; }
    .as-logo { font-family:'Cinzel',serif; font-size:1.15rem; font-weight:700; letter-spacing:.2em; color:var(--as-ink); text-decoration:none; text-transform:uppercase; }
    .as-menu { display:flex; align-items:center; gap:36px; }
    .as-menu a { color:var(--as-muted); font-size:.8rem; font-weight:600; letter-spacing:.1em; text-decoration:none; text-transform:uppercase; transition:color .2s; }
    .as-menu a:hover { color:var(--as-accent); }
    .as-nav-cta { padding:11px 22px; background:var(--as-ink); color:#fff; font-size:.75rem; font-weight:600; letter-spacing:.12em; text-decoration:none; text-transform:uppercase; }
    .as-hero { padding:110px 0 90px; border-bottom:1px solid var(--as-border); }
    .as-hero-grid { display:grid; grid-template-columns:1.2fr .8fr; gap:60px; align-items:end; }
    .as-hero h1 { font-size:clamp(3rem, 6.5vw, 6.2rem); line-height:.95; letter-spacing:-.03em; margin:0 0 24px; font-weight:600; }
    .as-hero h1 span { color:var(--as-accent); font-style:italic; font-family:'Cinzel',serif; }
    .as-hero p { color:var(--as-muted); font-size:1.15rem; line-height:1.75; max-width:540px; margin:0 0 35px; }
    .as-actions { display:flex; gap:16px; align-items:center; }
    .as-btn { display:inline-flex; align-items:center; justify-content:center; padding:16px 32px; font-size:.78rem; font-weight:700; letter-spacing:.15em; text-decoration:none; text-transform:uppercase; transition:all .2s; }
    .as-btn-primary { background:var(--as-accent); color:#fff; }
    .as-btn-primary:hover { opacity:.9; transform:translateY(-2px); }
    .as-btn-outline { background:transparent; border:1px solid var(--as-ink); color:var(--as-ink); }
    .as-btn-outline:hover { background:var(--as-ink); color:#fff; }
    .as-hero-card img { width:100%; border:1px solid var(--as-border); display:block; }
    .as-section { padding:120px 0; }
    .as-section-header { display:flex; justify-content:space-between; align-items:end; margin-bottom:60px; border-bottom:1px solid var(--as-border); padding-bottom:24px; }
    .as-section-header h2 { font-size:clamp(2rem, 3.5vw, 3.2rem); margin:0; font-weight:600; letter-spacing:-.02em; }
    .as-section-header span { color:var(--as-accent); font-size:.8rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; font-family:'Cinzel',serif; }
    .as-grid { display:grid; grid-template-columns:1fr 1fr; gap:40px; }
    .as-project { border:1px solid var(--as-border); background:var(--as-surface); padding:40px; transition:border-color .2s, transform .2s; }
    .as-project:hover { border-color:var(--as-accent); transform:translateY(-4px); }
    .as-project-top { display:flex; justify-content:space-between; align-items:start; margin-bottom:30px; }
    .as-project-num { font-family:'Cinzel',serif; font-size:1.5rem; color:var(--as-accent); font-weight:700; }
    .as-project-meta { text-align:right; color:var(--as-muted); font-size:.8rem; letter-spacing:.08em; }
    .as-project h3 { font-size:1.75rem; margin:0 0 12px; font-weight:600; }
    .as-project p { color:var(--as-muted); font-size:1rem; line-height:1.7; margin:0 0 25px; }
    .as-project a { display:inline-flex; align-items:center; gap:8px; color:var(--as-ink); font-size:.78rem; font-weight:700; letter-spacing:.15em; text-decoration:none; text-transform:uppercase; }
    .as-project a:hover { color:var(--as-accent); }
    .as-philosophy { background:var(--as-surface); border-top:1px solid var(--as-border); border-bottom:1px solid var(--as-border); padding:130px 0; }
    .as-philosophy-grid { display:grid; grid-template-columns:1fr 1fr; gap:80px; align-items:center; }
    .as-philosophy h2 { font-size:clamp(2.2rem, 4vw, 3.5rem); margin:0 0 25px; font-weight:600; line-height:1.15; }
    .as-philosophy p { color:var(--as-muted); font-size:1.1rem; line-height:1.8; margin:0 0 20px; }
    .as-faq-list { border-top:1px solid var(--as-border); margin-top:40px; }
    .as-faq-item { border-bottom:1px solid var(--as-border); padding:28px 0; }
    .as-faq-item h4 { font-size:1.2rem; margin:0 0 10px; font-weight:600; }
    .as-faq-item p { color:var(--as-muted); font-size:1rem; line-height:1.7; margin:0; }
    .as-footer { border-top:1px solid var(--as-border); background:#0F0F0F; color:#A3A3A3; padding:80px 0 40px; font-size:.9rem; }
    .as-footer-grid { display:grid; grid-template-columns:1.5fr 1fr 1fr; gap:60px; margin-bottom:50px; }
    .as-footer h4 { color:#fff; font-family:'Cinzel',serif; font-size:1rem; margin:0 0 20px; letter-spacing:.15em; }
    .as-footer a { display:block; color:#A3A3A3; text-decoration:none; margin-bottom:12px; transition:color .2s; }
    .as-footer a:hover { color:var(--as-accent); }
    .as-footer-bottom { border-top:1px solid #262626; padding-top:25px; display:flex; justify-content:space-between; align-items:center; font-size:.78rem; color:#737373; }
    @media(max-width:1024px) { .as-hero-grid, .as-grid, .as-philosophy-grid, .as-footer-grid { grid-template-columns:1fr; gap:40px; } .as-menu { display:none; } }
</style>
@endsection

@section('content')
<main class="as-page">
    <nav class="as-nav">
        <div class="as-container as-nav-inner">
            <a href="{{ $canonicalUrl }}" class="as-logo">Aurelia Studio</a>
            <div class="as-menu">
                <a href="#proyek">Selected Works</a>
                <a href="#filosofi">Philosophy</a>
                <a href="#faq">Consultation FAQ</a>
                <a href="{{ $whatsappUrl }}" class="as-nav-cta">Private Session</a>
            </div>
        </div>
    </nav>

    <header class="as-hero">
        <div class="as-container as-hero-grid">
            <div>
                <span style="color:var(--as-accent); font-size:.75rem; font-weight:700; letter-spacing:.25em; text-transform:uppercase; font-family:'Cinzel',serif;">Architecture & Interior Practice</span>
                <h1>Monumental minimalism <em>defined by light.</em></h1>
                <p>Aurelia Studio merancang ruang privat dan komersial dengan skala monumental, material jujur, dan ketenangan absolut yang berakar pada arsitektur kontemporer.</p>
                <div class="as-actions">
                    <a href="{{ $whatsappUrl }}" class="as-btn as-btn-primary">Jadwalkan Konsultasi →</a>
                    <a href="#proyek" class="as-btn as-btn-outline">Lihat Portofolio</a>
                </div>
            </div>
            <div class="as-hero-card">
                <img src="{{ $heroImage }}" alt="Aurelia Studio Minimalist Architecture Portfolio" width="1200" height="760" fetchpriority="high">
            </div>
        </div>
    </header>

    <div class="as-container" style="padding:60px 0; border-bottom:1px solid var(--as-border);">
        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:30px; text-align:center;">
            <div>
                <div class="cinzel" style="font-size:2.5rem; font-weight:700; color:var(--as-accent);">14+</div>
                <div style="color:var(--as-muted); font-size:.8rem; letter-spacing:.1em; text-transform:uppercase; margin-top:8px;">Tahun Praktik</div>
            </div>
            <div>
                <div class="cinzel" style="font-size:2.5rem; font-weight:700; color:var(--as-accent);">65+</div>
                <div style="color:var(--as-muted); font-size:.8rem; letter-spacing:.1em; text-transform:uppercase; margin-top:8px;">Proyek Selesai</div>
            </div>
            <div>
                <div class="cinzel" style="font-size:2.5rem; font-weight:700; color:var(--as-accent);">08</div>
                <div style="color:var(--as-muted); font-size:.8rem; letter-spacing:.1em; text-transform:uppercase; margin-top:8px;">Penghargaan Internasional</div>
            </div>
            <div>
                <div class="cinzel" style="font-size:2.5rem; font-weight:700; color:var(--as-accent);">100%</div>
                <div style="color:var(--as-muted); font-size:.8rem; letter-spacing:.1em; text-transform:uppercase; margin-top:8px;">Kustom & Eksklusif</div>
            </div>
        </div>
    </div>

    <section id="proyek" class="as-section">
        <div class="as-container">
            <div class="as-section-header">
                <h2>Selected Works</h2>
                <span>01 — Portfolio</span>
            </div>
            <div class="as-grid">
                @foreach($projects as $proj)
                <article class="as-project">
                    <div class="as-project-top">
                        <span class="as-project-num">{{ $proj['num'] }}</span>
                        <div class="as-project-meta">
                            <div>{{ $proj['loc'] }}</div>
                            <div style="margin-top:2px;">{{ $proj['year'] }}</div>
                        </div>
                    </div>
                    <h3>{{ $proj['name'] }}</h3>
                    <p>{{ $proj['desc'] }}</p>
                    <a href="{{ $whatsappUrl }}">Pelajari Studi Kasus →</a>
                </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="filosofi" class="as-philosophy">
        <div class="as-container as-philosophy-grid">
            <div>
                <span style="color:var(--as-accent); font-size:.75rem; font-weight:700; letter-spacing:.2em; text-transform:uppercase; font-family:'Cinzel',serif;">Spatial Philosophy</span>
                <h2>Ruang bukan sekadar dinding, melainkan keheningan yang terstruktur.</h2>
                <p>Kami percaya bahwa kemewahan tertinggi di era modern adalah ketenangan. Setiap garis rancangan Aurelia Studio didedikasikan untuk menyaring kebisingan visual, menghadirkan cahaya alami sebagai elemen arsitektur utama, dan menggunakan material yang semakin indah seiring bertambahnya waktu.</p>
                <p>Pendekatan kami mengutamakan proporsi monumental yang membumi, efisiensi energi pasif, serta detail pengerjaan tangan oleh perajin lokal pilihan.</p>
            </div>
            <div>
                <div style="background:var(--as-bg); border:1px solid var(--as-border); padding:50px;">
                    <h3 class="cinzel" style="font-size:1.5rem; margin:0 0 20px; font-weight:600;">Lingkup Layanan</h3>
                    <ul style="list-style:none; padding:0; margin:0; display:grid; gap:16px;">
                        <li style="display:flex; align-items:center; gap:12px; font-size:1rem; border-bottom:1px solid var(--as-border); padding-bottom:12px;"><span style="color:var(--as-accent)">▪</span> Arsitektur Bangunan Tinggal & Komersial</li>
                        <li style="display:flex; align-items:center; gap:12px; font-size:1rem; border-bottom:1px solid var(--as-border); padding-bottom:12px;"><span style="color:var(--as-accent)">▪</span> Desain Interior Eksklusif & Kustom</li>
                        <li style="display:flex; align-items:center; gap:12px; font-size:1rem; border-bottom:1px solid var(--as-border); padding-bottom:12px;"><span style="color:var(--as-accent)">▪</span> Perencanaan Lanskap & Hardscape</li>
                        <li style="display:flex; align-items:center; gap:12px; font-size:1rem;"><span style="color:var(--as-accent)">▪</span> Manajemen Konstruksi & Kurasi Material</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section id="faq" class="as-section">
        <div class="as-container" style="max-width:900px;">
            <div class="as-section-header">
                <h2>Consultation FAQ</h2>
                <span>02 — Pertanyaan Umum</span>
            </div>
            <div class="as-faq-list">
                @foreach($faq as $item)
                <div class="as-faq-item">
                    <h4>{{ $item['q'] }}</h4>
                    <p>{{ $item['a'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section style="background:var(--as-ink); color:#fff; padding:120px 0; text-align:center;">
        <div class="as-container" style="max-width:750px;">
            <span style="color:var(--as-accent); font-size:.75rem; font-weight:700; letter-spacing:.25em; text-transform:uppercase; font-family:'Cinzel',serif;">Private Commission</span>
            <h2 class="cinzel" style="font-size:clamp(2.2rem, 4vw, 3.8rem); margin:20px 0 25px; font-weight:600;">Mulai percakapan tentang ruang masa depan Anda.</h2>
            <p style="color:#A3A3A3; font-size:1.1rem; line-height:1.75; margin-bottom:35px;">Kami menerima jumlah komisi proyek terbatas setiap tahunnya untuk memastikan kualitas tertinggi pada setiap detail arsitektur.</p>
            <a href="{{ $whatsappUrl }}" class="as-btn as-btn-primary" style="padding:18px 36px;">Jadwalkan Konsultasi Pribadi →</a>
        </div>
    </section>

    <footer class="as-footer">
        <div class="as-container">
            <div class="as-footer-grid">
                <div>
                    <h4>Aurelia Studio</h4>
                    <p style="margin-top:15px; line-height:1.7;">Praktik arsitektur dan interior minimalis eksekutif yang berbasis di Jakarta dan Bali, melayani proyek hunian privat serta komersial berskala monumental.</p>
                </div>
                <div>
                    <h4>Navigation</h4>
                    <a href="#proyek">Selected Works</a>
                    <a href="#filosofi">Philosophy</a>
                    <a href="#faq">Consultation FAQ</a>
                    <a href="{{ $whatsappUrl }}">Private Session</a>
                </div>
                <div>
                    <h4>Cross Links</h4>
                    <a href="{{ $categoryUrl }}">Company Profile Categories</a>
                    <a href="{{ $galleryUrl }}">All Design Concepts</a>
                    <a href="{{ $mainUrl }}">Website Services</a>
                </div>
            </div>
            <div class="as-footer-bottom">
                <span>© {{ date('Y') }} Aurelia Studio. All rights reserved.</span>
                <span>Executive Minimal Concept • Juki SEOFAST Showcase</span>
            </div>
        </div>
    </footer>
</main>
<script>
document.querySelectorAll('.as-project, .as-faq-item').forEach((el) => {
    el.style.opacity = '0'; el.style.transform = 'translateY(15px)';
    const reveal = () => { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; el.style.transition = 'opacity .45s ease, transform .45s ease'; };
    if (!('IntersectionObserver' in window)) reveal();
    else new IntersectionObserver((entries, observer) => { if (entries[0].isIntersecting) { reveal(); observer.disconnect(); } }, { threshold: .1 }).observe(el);
});
</script>
@endsection
