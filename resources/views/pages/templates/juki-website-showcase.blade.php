@extends('layouts.frontend')

@php
    use App\Models\SystemSetting;

    $siteName = SystemSetting::get('site_name', config('app.name', 'Juki'));
    $waNumber = SystemSetting::get('contact_inquiry_whatsapp', '6282213028718');
    $mainUrl = url('/jasa/website');
    $galleryUrl = url('/jasa/website/contoh-desain');
    $categoryUrl = fn (string $slug) => $galleryUrl.'/'.$slug;
    $categories = [
        [
            'slug' => 'company-profile', 'title' => 'Company Profile & Corporate',
            'keyword' => 'website company profile', 'accent' => '#ce9a45',
            'description' => 'Struktur website untuk perusahaan, vendor B2B, manufaktur, dan jasa profesional yang perlu terlihat kredibel sebelum calon klien menghubungi.',
            'designs' => ['Corporate Editorial', 'Industrial Authority', 'B2B Capability', 'Executive Minimal', 'Modern Enterprise', 'Trust Architecture', 'Service Matrix', 'Tender Ready', 'Local Corporate', 'Dark Boardroom'],
        ],
        [
            'slug' => 'landing-page', 'title' => 'Landing Page & Campaign',
            'keyword' => 'contoh landing page', 'accent' => '#f97316',
            'description' => 'Desain dengan satu tujuan konversi untuk iklan, launching produk, lead generation, event, dan kampanye WhatsApp.',
            'designs' => ['Conversion Focus', 'Product Launch', 'Lead Magnet', 'Premium Offer', 'Problem Solution', 'Webinar Funnel', 'Property Ads', 'Event Registration', 'WhatsApp First', 'High Contrast CTA'],
        ],
        [
            'slug' => 'toko-online', 'title' => 'Toko Online & E-commerce',
            'keyword' => 'website ecommerce', 'accent' => '#0f766e',
            'description' => 'Konsep toko online yang menonjolkan katalog, pencarian produk, promo, kepercayaan, dan alur checkout yang jelas.',
            'designs' => ['Commerce Grid', 'Boutique Store', 'Catalog First', 'Marketplace Plus', 'Product Story', 'Flash Sale', 'Wholesale B2B', 'Lifestyle Shop', 'Minimal Checkout', 'Premium Catalog'],
        ],
        [
            'slug' => 'umkm-kuliner', 'title' => 'UMKM, Kuliner & F&B',
            'keyword' => 'website UMKM', 'accent' => '#b45309',
            'description' => 'Desain hangat dan mudah dipindai untuk restoran, cafe, katering, bakery, warung modern, dan produk makanan lokal.',
            'designs' => ['Cafe Menu', 'Local Kitchen', 'Bakery Story', 'Dark Dining', 'Fresh Market', 'Food Delivery', 'Coffee Roastery', 'Catering Lead', 'Product Shelf', 'Heritage Culinary'],
        ],
        [
            'slug' => 'portfolio-kreatif', 'title' => 'Portfolio & Creative Agency',
            'keyword' => 'contoh website portfolio', 'accent' => '#7c3aed',
            'description' => 'Tata visual untuk fotografer, desainer, videografer, agency, arsitek, dan freelancer yang menjual kualitas melalui karya.',
            'designs' => ['Art Direction', 'Case Study Grid', 'Editorial Portfolio', 'Bold Studio', 'Monochrome Works', 'Motion Story', 'Grid Gallery', 'Personal Brand', 'Creative Lab', 'Luxury Portfolio'],
        ],
        [
            'slug' => 'hotel-travel', 'title' => 'Hotel, Villa & Travel',
            'keyword' => 'website hotel', 'accent' => '#0369a1',
            'description' => 'Desain hospitality yang menjual suasana, kamar, lokasi, fasilitas, itinerary, dan pemesanan tanpa membuat pengunjung tersesat.',
            'designs' => ['Boutique Hotel', 'Villa Escape', 'Resort Journal', 'Travel Agency', 'Umrah Travel', 'Adventure Trip', 'City Hotel', 'Booking First', 'Destination Guide', 'Eco Stay'],
        ],
        [
            'slug' => 'properti-kontraktor', 'title' => 'Properti, Kontraktor & Arsitek',
            'keyword' => 'website properti', 'accent' => '#475569',
            'description' => 'Desain untuk developer properti, kontraktor, interior, dan arsitek dengan fokus pada proyek, spesifikasi, lokasi, serta inquiry.',
            'designs' => ['Property Listing', 'Architect Studio', 'Construction Proof', 'Interior Gallery', 'Real Estate Luxury', 'Developer Launch', 'Project Timeline', 'Material Detail', 'Contractor Local', 'Smart Residence'],
        ],
        [
            'slug' => 'klinik-kesehatan', 'title' => 'Klinik, Kesehatan & Rumah Sakit',
            'keyword' => 'website rumah sakit', 'accent' => '#0891b2',
            'description' => 'Struktur yang tenang dan informatif untuk klinik, dokter, laboratorium, rumah sakit, dan layanan kesehatan.',
            'designs' => ['Clinic Care', 'Doctor Profile', 'Hospital Trust', 'Dental Practice', 'Beauty Clinic', 'Laboratory', 'Mental Wellness', 'Appointment First', 'Health Education', 'Family Care'],
        ],
        [
            'slug' => 'sekolah-pendidikan', 'title' => 'Sekolah, Kampus & Pendidikan',
            'keyword' => 'desain website sekolah', 'accent' => '#2563eb',
            'description' => 'Desain informatif untuk sekolah, pesantren, kursus, kampus, dan lembaga pendidikan yang perlu membangun kepercayaan orang tua serta calon siswa.',
            'designs' => ['Modern School', 'Islamic Academy', 'Campus Portal', 'Course Landing', 'Parent Information', 'Student Life', 'Admission First', 'Vibrant Kids', 'Vocational Lab', 'Academic Minimal'],
        ],
        [
            'slug' => 'desa-organisasi', 'title' => 'Desa, Organisasi & Komunitas',
            'keyword' => 'website desa', 'accent' => '#15803d',
            'description' => 'Portal publik yang rapi untuk desa, organisasi, yayasan, komunitas, dan lembaga yang perlu menyampaikan informasi secara terbuka.',
            'designs' => ['Village Portal', 'Tourism Village', 'Community Hub', 'Foundation Trust', 'Public Information', 'Nonprofit Story', 'Local Directory', 'Cooperative Service', 'Green Village', 'Organization Profile'],
        ],
        [
            'slug' => 'otomotif-rental', 'title' => 'Otomotif, Bengkel & Rental',
            'keyword' => 'website rental mobil', 'accent' => '#dc2626',
            'description' => 'Desain untuk bengkel, dealer, rental mobil, detailing, dan bisnis otomotif yang membutuhkan katalog layanan serta reservasi cepat.',
            'designs' => ['Auto Service', 'Rental Fleet', 'Car Dealer', 'Motor Workshop', 'Detailing Studio', 'Classic Garage', 'Commercial Fleet', 'Booking Rental', 'Performance Garage', 'Local Auto Care'],
        ],
        [
            'slug' => 'wedding-event', 'title' => 'Wedding, Undangan & Event',
            'keyword' => 'website undangan digital', 'accent' => '#db2777',
            'description' => 'Desain elegan untuk wedding organizer, undangan digital, event organizer, seminar, konser, dan acara komunitas.',
            'designs' => ['Wedding Journal', 'Modern Invitation', 'Floral Ceremony', 'Luxury Event', 'Conference Hub', 'Concert Ticket', 'Organizer Portfolio', 'Elegant RSVP', 'Cultural Wedding', 'Minimal Celebration'],
        ],
        [
            'slug' => 'media-berita', 'title' => 'Media, Berita & Publikasi',
            'keyword' => 'website berita', 'accent' => '#1d4ed8',
            'description' => 'Desain editorial untuk media online, portal berita, majalah digital, dan publikasi niche dengan hierarki konten yang mudah dipindai.',
            'designs' => ['Newsroom', 'Magazine Grid', 'Local News', 'Business Daily', 'Tech Journal', 'Culture Media', 'Investigative Desk', 'Video News', 'Newsletter Hub', 'Niche Publication'],
        ],
        [
            'slug' => 'profesional-konsultan', 'title' => 'Konsultan & Jasa Profesional',
            'keyword' => 'website konsultan', 'accent' => '#4338ca',
            'description' => 'Desain untuk konsultan pajak, hukum, notaris, akuntansi, HR, coach, dan profesional yang menjual keahlian serta kepercayaan.',
            'designs' => ['Consulting Authority', 'Law Firm Trust', 'Tax Advisor', 'Notary Office', 'HR Partner', 'Executive Coach', 'Accounting Firm', 'Legal Minimal', 'Advisory Journal', 'Professional Local'],
        ],
        [
            'slug' => 'logistik-distributor', 'title' => 'Logistik, Ekspedisi & Distributor',
            'keyword' => 'website ekspedisi', 'accent' => '#ea580c',
            'description' => 'Desain operasional untuk ekspedisi, distributor, supplier, pergudangan, dan bisnis logistik yang perlu menjelaskan cakupan layanan.',
            'designs' => ['Logistics Network', 'Courier Tracking', 'Warehouse Flow', 'Distributor Catalog', 'Supply Chain', 'Fleet Operations', 'B2B Supplier', 'Cold Chain', 'Regional Delivery', 'Industrial Logistics'],
        ],
    ];
@endphp

@section('title', 'Contoh Desain Website Profesional untuk 15 Bidang Bisnis | Juki')
@section('meta_description', 'Lihat 150 inspirasi desain website profesional untuk company profile, toko online, landing page, hotel, klinik, UMKM, properti, dan berbagai bidang bisnis.')
@section('canonical_url', $galleryUrl)

@section('head_extra')
    @php
        $itemList = collect($categories)->values()->map(fn ($category, $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $category['title'],
            'url' => $categoryUrl($category['slug']),
        ])->all();
    @endphp
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Contoh Desain Website Profesional untuk 15 Bidang Bisnis',
        'description' => 'Koleksi konsep desain website Juki untuk berbagai bidang bisnis.',
        'url' => $galleryUrl,
        'isPartOf' => ['@type' => 'WebPage', 'url' => $mainUrl, 'name' => 'Jasa Pembuatan Website Profesional'],
        'mainEntity' => ['@type' => 'ItemList', 'numberOfItems' => count($categories), 'itemListElement' => $itemList],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection

@section('styles')
<style>
    .wd-showcase { --wd-ink:#15253f; --wd-gold:#ce9a45; --wd-cream:#fbf6eb; --wd-muted:#526174; background:#f8f7f3; color:var(--wd-ink); font-family:'Plus Jakarta Sans','Inter',ui-sans-serif,system-ui,sans-serif; }
    .wd-showcase h1,.wd-showcase h2,.wd-showcase h3 { font-family:'Outfit','Plus Jakarta Sans',sans-serif; }
    .wd-container { width:min(1180px,calc(100% - 32px)); margin-inline:auto; }
    .wd-hero { padding:82px 0 72px; color:#fff; background:linear-gradient(135deg,#101d32,#15253f 60%,#243b5a); }
    .wd-eyebrow { color:#e8c982; font-size:.75rem; font-weight:800; letter-spacing:.14em; text-transform:uppercase; }
    .wd-hero h1 { max-width:850px; margin:14px 0 18px; font-size:clamp(2.1rem,5vw,4.4rem); line-height:1.02; letter-spacing:-.055em; }
    .wd-hero p { max-width:720px; color:#dbe4ef; font-size:1.08rem; line-height:1.75; }
    .wd-actions { display:flex; flex-wrap:wrap; gap:12px; margin-top:28px; }
    .wd-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; min-height:48px; padding:0 19px; border-radius:10px; font-weight:800; text-decoration:none; }
    .wd-btn-primary { color:var(--wd-ink); background:var(--wd-gold); }
    .wd-btn-ghost { color:#fff; border:1px solid rgba(232,201,130,.5); }
    .wd-stats { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin-top:36px; }
    .wd-stat { padding:17px; border:1px solid rgba(232,201,130,.24); border-radius:14px; background:rgba(255,255,255,.06); }
    .wd-stat strong { display:block; color:#e8c982; font-family:'Outfit',sans-serif; font-size:1.25rem; }
    .wd-stat span { display:block; margin-top:4px; color:#cbd5e1; font-size:.78rem; }
    .wd-nav { position:sticky; top:0; z-index:10; padding:13px 0; border-bottom:1px solid #eadfca; background:rgba(251,246,235,.94); backdrop-filter:blur(12px); }
    .wd-nav-list { display:flex; gap:8px; overflow-x:auto; padding-bottom:2px; scrollbar-width:thin; }
    .wd-nav a { flex:0 0 auto; padding:9px 12px; border:1px solid #eadfca; border-radius:999px; color:var(--wd-ink); background:#fff; font-size:.78rem; font-weight:700; text-decoration:none; white-space:nowrap; }
    .wd-nav a:hover,.wd-nav a:focus-visible { border-color:var(--wd-gold); outline:2px solid rgba(206,154,69,.35); outline-offset:2px; }
    .wd-intro { padding:72px 0 30px; text-align:center; }
    .wd-intro h2 { margin:10px auto 14px; font-size:clamp(1.8rem,3vw,2.8rem); letter-spacing:-.04em; }
    .wd-intro p { max-width:700px; margin-inline:auto; color:var(--wd-muted); line-height:1.75; }
    .wd-category { padding:54px 0 72px; border-top:1px solid #eadfca; scroll-margin-top:70px; }
    .wd-category-head { display:flex; justify-content:space-between; align-items:end; gap:24px; }
    .wd-category h2 { margin:8px 0 10px; font-size:clamp(1.5rem,2.7vw,2.25rem); letter-spacing:-.035em; }
    .wd-category-copy { max-width:700px; color:var(--wd-muted); line-height:1.7; }
    .wd-category-actions { margin-top:18px; }
    .wd-category-link { display:inline-flex; gap:8px; align-items:center; color:var(--wd-ink); font-size:.84rem; font-weight:800; text-decoration:none; }
    .wd-category-link:hover { color:#9a6b16; text-decoration:underline; text-underline-offset:4px; }
    .wd-keyword { flex:0 0 auto; padding:8px 11px; border-radius:999px; color:var(--wd-ink); background:var(--wd-cream); font-size:.75rem; font-weight:800; }
    .wd-design-grid { display:grid; grid-template-columns:repeat(5,minmax(0,1fr)); gap:15px; margin-top:25px; }
    .wd-design { min-width:0; overflow:hidden; border:1px solid #e3e8ee; border-radius:16px; background:#fff; box-shadow:0 8px 22px rgba(21,37,63,.05); transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease; }
    .wd-design:hover { transform:translateY(-4px); border-color:var(--accent); box-shadow:0 16px 30px rgba(21,37,63,.11); }
    .wd-preview { aspect-ratio:1.18; padding:10px; background:linear-gradient(145deg,var(--accent),#15253f); }
    .wd-browser { height:100%; overflow:hidden; border-radius:8px; background:#f8fafc; box-shadow:0 5px 14px rgba(0,0,0,.2); }
    .wd-browser-bar { display:flex; gap:4px; padding:6px 7px; background:#eef2f7; }
    .wd-browser-bar i { width:5px; height:5px; border-radius:50%; background:#94a3b8; }
    .wd-preview-nav { height:9px; margin:8px; border-radius:4px; background:var(--accent); opacity:.8; }
    .wd-preview-body { display:grid; grid-template-columns:1.1fr .9fr; gap:7px; padding:7px; }
    .wd-preview-copy b { display:block; width:75%; height:9px; border-radius:3px; background:#15253f; }
    .wd-preview-copy span { display:block; width:92%; height:5px; margin-top:6px; border-radius:3px; background:#cbd5e1; }
    .wd-preview-copy em { display:block; width:45%; height:9px; margin-top:9px; border-radius:4px; background:var(--accent); }
    .wd-preview-art { min-height:58px; border-radius:7px; background:linear-gradient(135deg,var(--accent),#e8c982); opacity:.85; }
    .wd-preview-lines { display:grid; grid-column:span 2; gap:4px; margin-top:3px; }
    .wd-preview-lines i { display:block; height:5px; border-radius:3px; background:#dbe4ef; }
    .wd-design-body { padding:14px; }
    .wd-design-body small { color:var(--accent); font-size:.68rem; font-weight:800; letter-spacing:.08em; text-transform:uppercase; }
    .wd-design-body h3 { margin:5px 0 0; font-size:1rem; line-height:1.2; }
    .wd-design-body a { display:inline-flex; margin-top:11px; color:var(--wd-ink); font-size:.75rem; font-weight:800; text-decoration:none; }
    .wd-bottom { padding:72px 0; color:#fff; text-align:center; background:var(--wd-ink); }
    .wd-bottom h2 { margin:10px auto 14px; font-size:clamp(1.8rem,3vw,2.7rem); }
    .wd-bottom p { max-width:650px; margin:0 auto; color:#cbd5e1; line-height:1.7; }
    @media (max-width:1000px) { .wd-design-grid { grid-template-columns:repeat(3,minmax(0,1fr)); } }
    @media (max-width:640px) { .wd-container { width:min(100% - 24px,1180px); } .wd-hero { padding:58px 0 52px; } .wd-stats { grid-template-columns:1fr; } .wd-category-head { display:block; } .wd-keyword { display:inline-flex; margin-top:14px; } .wd-design-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; } .wd-design-body { padding:11px; } .wd-design-body h3 { font-size:.88rem; } .wd-design-body a { font-size:.7rem; } }
    @media (prefers-reduced-motion:reduce) { .wd-design { transition:none; } }
</style>
@endsection

@section('content')
<main class="wd-showcase">
    <header class="wd-hero">
        <div class="wd-container">
            <span class="wd-eyebrow">Juki Web Design Library · Solo & Indonesia</span>
            <h1>Contoh desain website yang disusun untuk kebutuhan bisnis, bukan sekadar tampilan.</h1>
            <p>Jelajahi 15 kategori dan 150 konsep desain website untuk membantu Anda membayangkan struktur, gaya visual, dan alur konversi yang paling sesuai dengan bidang usaha.</p>
            <div class="wd-actions">
                <a class="wd-btn wd-btn-primary" href="{{ $mainUrl }}">Lihat jasa pembuatan website <span aria-hidden="true">→</span></a>
                <a class="wd-btn wd-btn-ghost" href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Tri Marzuki, saya ingin konsultasi desain website untuk bisnis saya.') }}">Konsultasi desain</a>
            </div>
            <div class="wd-stats" aria-label="Ringkasan koleksi desain">
                <div class="wd-stat"><strong>15</strong><span>Kategori bidang bisnis</span></div>
                <div class="wd-stat"><strong>150</strong><span>Konsep desain berbeda</span></div>
                <div class="wd-stat"><strong>SEO-ready</strong><span>Disusun untuk intent pencarian</span></div>
            </div>
        </div>
    </header>

    <nav class="wd-nav" aria-label="Kategori contoh desain website">
        <div class="wd-container wd-nav-list">
            @foreach($categories as $category)
                <a href="{{ $categoryUrl($category['slug']) }}">{{ $category['title'] }}</a>
            @endforeach
        </div>
    </nav>

    <section class="wd-intro">
        <div class="wd-container">
            <span class="wd-eyebrow" style="color:#9a6b16">Design direction</span>
            <h2>Temukan arah visual sebelum membangun website.</h2>
            <p>Setiap konsep di bawah ini dapat dikembangkan menjadi website responsive dengan struktur SEO, CTA WhatsApp, halaman layanan, dan fitur sesuai kebutuhan operasional bisnis.</p>
        </div>
    </section>

    @foreach($categories as $category)
        <section id="{{ $category['slug'] }}" class="wd-category">
            <div class="wd-container">
                <div class="wd-category-head">
                    <div>
                        <span class="wd-eyebrow" style="color:{{ $category['accent'] }}">Kategori {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2>{{ $category['title'] }}</h2>
                        <p class="wd-category-copy">{{ $category['description'] }}</p>
                    </div>
                    <span class="wd-keyword">{{ $category['keyword'] }}</span>
                </div>
                <div class="wd-category-actions">
                    <a class="wd-category-link" href="{{ $categoryUrl($category['slug']) }}">Lihat landing page {{ strtolower($category['title']) }} <span aria-hidden="true">→</span></a>
                </div>
                <div class="wd-design-grid">
                    @foreach($category['designs'] as $design)
                        <article class="wd-design" style="--accent:{{ $category['accent'] }}">
                            <div class="wd-preview" aria-hidden="true">
                                <div class="wd-browser">
                                    <div class="wd-browser-bar"><i></i><i></i><i></i></div>
                                    <div class="wd-preview-nav"></div>
                                    <div class="wd-preview-body">
                                        <div class="wd-preview-copy"><b></b><span></span><span></span><em></em></div>
                                        <div class="wd-preview-art"></div>
                                        <div class="wd-preview-lines"><i></i><i></i><i></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="wd-design-body">
                                <small>Desain {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</small>
                                <h3>{{ $design }}</h3>
                                <a href="{{ $mainUrl }}#service-options-title">Kembangkan konsep ini <span aria-hidden="true">→</span></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach

    <section class="wd-bottom">
        <div class="wd-container">
            <span class="wd-eyebrow">Mulai dari contoh, bangun untuk bisnis Anda</span>
            <h2>Sudah menemukan arah desain yang cocok?</h2>
            <p>Juki dapat menerjemahkan konsep visual ini menjadi website company profile, toko online, landing page, atau aplikasi web yang siap digunakan dan dikembangkan.</p>
            <div class="wd-actions" style="justify-content:center">
                <a class="wd-btn wd-btn-primary" href="{{ $mainUrl }}">Kembali ke jasa website</a>
                <a class="wd-btn wd-btn-ghost" href="https://wa.me/{{ $waNumber }}?text={{ urlencode('Halo Tri Marzuki, saya sudah melihat contoh desain website dan ingin konsultasi.') }}">Kirim kebutuhan via WhatsApp</a>
            </div>
        </div>
    </section>
</main>
@endsection
