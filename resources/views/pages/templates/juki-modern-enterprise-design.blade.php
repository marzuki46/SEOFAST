@extends('layouts.frontend')
@php
    $assets = asset('assets/website-designs/enterprise');
    $website = url('/jasa/website');
    $gallery = $website.'/contoh-desain';
    $category = $gallery.'/company-profile';
    $canonical = $category.'/modern-enterprise';
    $title = 'Desain Website Company Profile Modern Enterprise | Juki';
    $description = 'Contoh desain website company profile Modern Enterprise untuk holding, manufaktur, dan sistem multi-unit. Fungsional, handal, dan SEO-friendly.';
    $phone = preg_replace('/\D/', '', App\Models\SystemSetting::get('contact_inquiry_whatsapp', '6282213028718'));
    $wa = 'https://wa.me/'.$phone.'?text='.rawurlencode('Halo Juki, saya ingin membahas pembuatan website perusahaan dengan desain Modern Enterprise.');
    $links = ['solusi'=>'Solusi','unit'=>'Unit Bisnis','produk'=>'Produk & Sistem','alur'=>'Alur Kerja','faq'=>'FAQ'];
    $crumbs = ['Jasa Website'=>$website,'Galeri Desain'=>$gallery,'Company Profile'=>$category,'Modern Enterprise'=>$canonical];
    $items = [];
    foreach ($crumbs as $label => $href) {
        $items[] = ['@type'=>'ListItem','position'=>count($items)+1,'name'=>$label,'item'=>$href];
    }
    $faqs = [
        'Untuk jenis perusahaan seperti apa desain Modern Enterprise ini ditujukan?'=>'Desain ini dirancang khusus untuk holding company, perusahaan manufaktur dengan banyak cabang, grup ritel, dan korporasi teknologi yang membutuhkan sistem informasi terpusat namun fleksibel.',
        'Apakah website ini dapat diintegrasikan dengan ERP atau sistem lama korporasi?'=>'Ya. Website dapat dihubungkan ke sistem ERP, database internal, atau layanan pihak ketiga melalui REST API yang aman dan terdokumentasi dengan baik.',
        'Bagaimana pengelolaan akses bagi banyak unit bisnis?'=>'Sistem mendukung manajemen peran bertingkat (RBAC), memungkinkan administrator korporat mengatur hak akses khusus untuk tiap pengelola unit bisnis.',
        'Berapa lama waktu yang dibutuhkan untuk pengembangan awal?'=>'Waktu pengerjaan bervariasi antara 4 hingga 8 minggu, tergantung pada kompleksitas integrasi sistem, jumlah modul, dan kebutuhan migrasi data.',
        'Bagaimana alur pemesanan melalui Juki?'=>'Formulir di bawah terhubung langsung ke WhatsApp Juki untuk mendiskusikan kebutuhan arsitektur, fitur yang diperlukan, dan estimasi waktu pengerjaan.',
    ];
    $faqList = [];
    foreach ($faqs as $q => $a) {
        $faqList[] = ['@type'=>'Question','name'=>$q,'acceptedAnswer'=>['@type'=>'Answer','text'=>$a]];
    }
    $graph = [
        ['@type'=>'WebPage','@id'=>$canonical.'#page','url'=>$canonical,'name'=>$title,'description'=>$description,'inLanguage'=>'id-ID','breadcrumb'=>['@id'=>$canonical.'#breadcrumb'],'about'=>['@id'=>$canonical.'#service']],
        ['@type'=>'BreadcrumbList','@id'=>$canonical.'#breadcrumb','itemListElement'=>$items],
        ['@type'=>'Service','@id'=>$canonical.'#service','name'=>'Jasa pembuatan website perusahaan','url'=>$website,'provider'=>['@id'=>url('/'),'name'=>'Juki'],'description'=>'Desain dan pengembangan website korporat berkapasitas tinggi untuk holding dan manufaktur.'],
        ['@type'=>'FAQPage','@id'=>$canonical.'#faq','mainEntity'=>$faqList],
    ];
    $metrics = [
        ['99.98%', 'SLA Uptime', 'Keandalan tinggi tanpa jeda layanan'],
        ['15+', 'Entitas Terintegrasi', 'Sinkronisasi data lintas anak usaha'],
        ['<120ms', 'Latensi API', 'Respon sistem cepat dan real-time'],
        ['ISO 27001', 'Ready Standards', 'Keamanan data dan audit compliance']
    ];
    $solutions = [
        ['Skala Multi-Unit', 'Setiap anak perusahaan dapat mengelola katalog dan operasional masing-masing di bawah satu domain utama.', 'M8 9l3 3-3 3'],
        ['Keamanan Berlapis', 'Enkripsi end-to-end, manajemen akses berbasis peran (RBAC), serta pencatatan audit aktivitas sistem.', 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],
        ['Integrasi API', 'Menghubungkan sistem ERP lama, sistem pembayaran, dan perangkat IoT di pabrik tanpa gangguan.', 'M18 10h-1.26A8 8 0 1 0 9 20h9a1 1 0 0 0 1-1v-8a1 1 0 0 0-1-1z'],
        ['Performa Tinggi', 'Pemuatan halaman kilat dengan caching terdistribusi untuk melayani puluhan ribu pengguna bersamaan.', 'M13 2L3 14h9l-1 8 10-12h-9l1-8z']
    ];
    $units = [
        ['cloud','Infrastruktur & Cloud','Pusat data korporat dengan konektivitas berlapis','Mengelola beban kerja ribuan transaksi harian dari berbagai anak usaha dengan ketersediaan tinggi dan pemantauan otomatis 24 jam.'],
        ['logistics','Logistik & Manufaktur','Fasilitas penyimpanan berteknologi tinggi dengan kendali suhu','Menghubungkan rantai pasok dari pabrik hingga pusat distribusi, melacak inventaris real-time, dan mengoptimalkan jadwal pengiriman antarwilayah.'],
        ['team','Layanan Terpadu Korporat','Tim engineering berkolaborasi mendiskusikan sistem','Menyediakan satu titik koordinat bagi seluruh pemangku kepentingan untuk mengakses laporan konsolidasi, izin operasional, dan kepatuhan regulasi.'],
    ];
    $products = [
        ['portal', 'Enterprise Portal', 'Gerbang tunggal bagi karyawan, mitra, dan pelanggan untuk mengakses seluruh layanan digital grup perusahaan dengan autentikasi tunggal (SSO).', ['Single Sign-On (SSO)', 'Manajemen Akses Peran', 'Dashboard Kustom']],
        ['erp', 'Resource Planning', 'Konsolidasi laporan keuangan, inventaris, dan sumber daya manusia secara otomatis untuk mempercepat pengambilan keputusan direksi.', ['Konsolidasi Keuangan', 'Manajemen Inventaris', 'Analisis Real-time']],
        ['security', 'Security & Audit', 'Pemantauan keamanan real-time, pencatatan log aktivitas sistem secara menyeluruh, dan kepatuhan terhadap standar ISO serta regulasi lokal.', ['Audit Trail Lengkap', 'Enskripsi Data', 'Kepatuhan ISO 27001']]
    ];
    $steps = [
        ['Audit Arsitektur','Menganalisis sistem yang sedang berjalan, hambatan performa, dan celah integrasi antarunit.'],
        ['Perancangan Solusi','Menyusun spesifikasi teknis, struktur database terpusat, dan standar keamanan yang dibutuhkan.'],
        ['Integrasi & Pengujian','Membangun modul, menghubungkan API, serta menguji ketahanan sistem terhadap beban tinggi.'],
        ['Peluncuran & Pemeliharaan','Implementasi bertahap, pelatihan tim internal, serta pemantauan kinerja dan pemeliharaan rutin.']
    ];
@endphp
@section('title', $title)
@section('meta_description', $description)
@section('canonical_url', $canonical)
@section('og_image', $assets.'/enterprise-preview.jpg')
@section('schema_markup')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap">
    <link rel="stylesheet" href="{{ $assets }}/enterprise.css?v=ent3">
    <script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@graph'=>$graph], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
@section('content')
<div id="enterprise" lang="id">
    <!-- Top Preview Bar -->
    <div class="me-preview-bar">
        <div class="me-wrap me-row">
            <a href="{{ $category }}" class="me-back-link">← Kembali ke Galeri Desain Company Profile</a>
            <div class="me-preview-info">
                <span class="me-badge-live">Mode Preview</span>
                <span>Nexus Enterprise · Direction 05</span>
            </div>
            <a href="#kontak" class="me-preview-cta">Pesan Desain Ini</a>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="me-nav" aria-label="Navigasi Korporat">
        <div class="me-wrap me-row">
            <a class="me-brand" href="#enterprise">Nexus <span>Enterprise</span></a>
            <button type="button" hidden aria-controls="me-links" aria-expanded="false" aria-label="Buka Menu">Menu</button>
            <div id="me-links" class="me-row">
                @foreach($links as $id=>$label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach
            </div>
            <a class="me-button" href="#kontak">Jadwalkan Demo</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="me-wrap me-hero">
        <div>
            <div class="me-hero-badge" lang="en">INDUSTRIAL GRADE DIGITAL INFRASTRUCTURE</div>
            <h1>Sistem terpadu untuk skala korporasi.</h1>
            <p>Mendukung operasional banyak unit bisnis dengan arsitektur tangguh, kendali terpusat, dan keandalan tingkat tinggi untuk menghadapi kompleksitas pasar modern.</p>
            <div class="me-row me-actions">
                <a class="me-button me-btn-primary" href="#kontak">Diskusikan Kebutuhan Korporat</a>
                <a class="me-text" href="#solusi">Pelajari Arsitektur ↓</a>
            </div>
        </div>
        <figure class="me-hero-figure">
            <div class="me-ambient-glow" aria-hidden="true"></div>
            <img src="{{ $assets }}/core.webp" srcset="{{ $assets }}/core-sm.webp 640w, {{ $assets }}/core.webp 1280w" sizes="(max-width:899px) 90vw, (max-width:1511px) 41vw, 612px" width="1280" height="1440" fetchpriority="high" loading="eager" alt="Ruang server enterprise dengan rak perangkat keras dan lampu indikator aktif">
        </figure>
    </header>

    <!-- Metrics & Trust Bar -->
    <div class="me-metrics-wrap">
        <div class="me-wrap">
            <div class="me-metrics-grid">
                @foreach($metrics as [$val, $lbl, $sub])
                    <div class="me-metric-card">
                        <strong>{{ $val }}</strong>
                        <span>{{ $lbl }}</span>
                        <p>{{ $sub }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Solusi Korporat (Grid 2x2) -->
    <section class="me-wrap me-space" id="solusi">
        <div class="me-section-header">
            <small>Solusi korporat</small>
            <h2>Kapasitas tanpa kompromi untuk operasional lintas unit.</h2>
            <p>Nexus Enterprise dirancang untuk mengatasi tantangan fragmentasi data antarperusahaan dalam satu grup dengan visibilitas operasional yang aman dan terpusat.</p>
        </div>
        <div class="me-solutions-grid">
            @foreach($solutions as [$title_s, $desc_s, $svg_path])
                <article class="me-solution-card">
                    <div class="me-solution-icon" aria-hidden="true">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $svg_path }}"></path></svg>
                    </div>
                    <h3>{{ $title_s }}</h3>
                    <p>{{ $desc_s }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Unit Bisnis (01-03) Editorial Layout -->
    <section class="me-space me-light" id="unit">
        <div class="me-wrap">
            <div class="me-section-header">
                <small>Unit bisnis</small>
                <h2>Sinkronisasi penuh dari hulu hingga hilir.</h2>
                <p>Bagaimana modul kami menghubungkan berbagai lini bisnis dalam satu ekosistem yang terkoordinasi.</p>
            </div>
            <div class="me-units-editorial">
                @foreach($units as [$photo, $name, $alt, $text])
                    <article class="me-editorial-card @if($loop->iteration % 2 == 0) me-reverse @endif">
                        <figure>
                            <img src="{{ $assets }}/{{ $photo }}.webp" srcset="{{ $assets }}/{{ $photo }}-sm.webp 420w, {{ $assets }}/{{ $photo }}.webp 840w" sizes="(max-width:759px) 90vw, 45vw" width="840" height="560" loading="lazy" decoding="async" alt="{{ $alt }}">
                        </figure>
                        <div class="me-editorial-content">
                            <span>0{{ $loop->iteration }}</span>
                            <h3>{{ $name }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Produk & Sistem (Interactive Bento Tab) -->
    <section class="me-wrap me-space" id="produk">
        <div class="me-section-header">
            <small>Produk & sistem</small>
            <h2>Modul siap pakai yang dapat disesuaikan.</h2>
            <p>Arsitektur modular yang memungkinkan korporasi memilih dan mengaktifkan fitur sesuai tahap transformasi digital.</p>
        </div>
        <div class="me-tabs-container" x-data="{ activeTab: 0 }">
            <div class="me-tab-triggers" role="tablist">
                @foreach($products as $idx => [$id_tab, $name_tab, $desc_tab, $features_tab])
                    <button type="button" role="tab" :aria-selected="activeTab === {{ $idx }}" :class="{ 'active': activeTab === {{ $idx }} }" @click="activeTab = {{ $idx }}">
                        <span>0{{ $idx + 1 }}</span> {{ $name_tab }}
                    </button>
                @endforeach
            </div>
            <div class="me-tab-content-wrap">
                @foreach($products as $idx => [$id_tab, $name_tab, $desc_tab, $features_tab])
                    <div class="me-tab-panel" role="tabpanel" x-show="activeTab === {{ $idx }}" style="{{ $idx > 0 ? 'display:none;' : '' }}">
                        <div class="me-tab-text">
                            <h3>{{ $name_tab }}</h3>
                            <p>{{ $desc_tab }}</p>
                            <ul class="me-tab-features">
                                @foreach($features_tab as $ft)
                                    <li>✓ {{ $ft }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="me-tab-mockup">
                            <div class="me-mockup-header">
                                <span class="dot red"></span><span class="dot yellow"></span><span class="dot green"></span>
                                <small>nexus-enterprise-{{ $id_tab }}.system</small>
                            </div>
                            <div class="me-mockup-body">
                                <div class="me-mockup-row"><span>Status Cluster</span><strong style="color:#10B981">● Operational (100%)</strong></div>
                                <div class="me-mockup-row"><span>Active Protocol</span><strong>TLS 1.3 / OAuth2</strong></div>
                                <div class="me-mockup-row"><span>Throughput</span><strong>24.8k req/sec</strong></div>
                                <div class="me-mockup-row"><span>Sync Latency</span><strong>14ms (Region ID-JKT)</strong></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Alur Kerja (01-04) Process Flow -->
    <section class="me-wrap me-space" id="alur">
        <div class="me-section-header">
            <small>Alur kerja</small>
            <h2>Empat langkah menuju transformasi digital korporat.</h2>
            <p>Metodologi teruji untuk memastikan migrasi sistem berjalan mulus tanpa mengganggu operasional harian.</p>
        </div>
        <ol class="me-steps">
            @foreach($steps as [$step_title, $step_desc])
                <li>
                    <span>0{{ $loop->iteration }}</span>
                    <h3>{{ $step_title }}</h3>
                    <p>{{ $step_desc }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <!-- Statement Banner -->
    <section class="me-dark me-space me-statement">
        <div class="me-wrap">
            <h2>Infrastruktur digital yang kuat adalah fondasi bagi pertumbuhan <em>jangka panjang.</em></h2>
        </div>
    </section>

    <!-- Frequently Asked Questions -->
    <section id="faq" class="me-wrap me-space me-grid">
        <div><small>Tanya jawab</small><h2>Pertanyaan seputar sistem enterprise.</h2><p>Jawaban lengkap mengenai arsitektur, integrasi, dan proses pemesanan melalui Juki.</p></div>
        <div>
            @foreach($faqs as $question=>$answer)
                <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
            @endforeach
        </div>
    </section>

    <!-- Contact & Consultation Form -->
    <section id="kontak" class="me-light me-space">
        <div class="me-wrap me-grid">
            <div>
                <small>Konsultasi website · Juki</small>
                <h2>Mari merancang sistem untuk korporasi Anda.</h2>
                <p id="me-note">Ini adalah contoh desain. Formulir membuka draf WhatsApp ke Juki untuk membahas jasa pembuatan website dan sistem korporat. Seluruh kolom wajib diisi.</p>
                <div class="me-form-badge">
                    <span>⚡ Respon Cepat</span>
                    <p>Tim Juki akan meninjau spesifikasi dan menghubungi Anda dalam 1 jam kerja.</p>
                </div>
            </div>
            <form hidden aria-describedby="me-note" data-wa="{{ $wa }}">
                <label>Nama<input name="Nama" autocomplete="name" pattern=".*\S.*" required maxlength="80"></label>
                <label>Nama perusahaan<input name="Perusahaan" autocomplete="organization" pattern=".*\S.*" required maxlength="120"></label>
                <label>Email bisnis<input name="Email" type="email" autocomplete="email" required maxlength="140"></label>
                <label>Kebutuhan sistem<select name="Kebutuhan" required><option value="">Pilih kebutuhan</option><option>Website holding baru</option><option>Sistem portal multi-unit</option><option>Integrasi ERP & API</option><option>Modernisasi web korporat</option></select></label>
                <label>Pesan<textarea name="Pesan" rows="4" maxlength="750" required></textarea></label>
                <button class="me-button me-btn-primary">Kirim ke WhatsApp Juki ↗</button>
            </form>
            <a class="me-text" id="me-direct" href="{{ $wa }}">Hubungi Juki lewat WhatsApp ↗</a>
        </div>
    </section>

    <!-- Pre-Footer Strong CTA Section -->
    <section class="me-prefooter-cta">
        <div class="me-wrap">
            <div class="me-cta-box">
                <div class="me-ambient-glow" aria-hidden="true"></div>
                <small>Transformasi Digital</small>
                <h2>Infrastruktur Digital yang Tepat Dimulai dari Perencanaan yang Matang.</h2>
                <p>Konsultasikan kebutuhan website, sistem informasi, dan integrasi digital perusahaan Anda bersama tim Juki.</p>
                <div class="me-row me-actions" style="justify-content:center;margin-top:32px;">
                    <a href="#kontak" class="me-button me-btn-primary">Konsultasi Sekarang</a>
                    <a href="{{ $category }}" class="me-button me-btn-outline">Lihat Layanan Kami</a>
                </div>
            </div>
        </div>
    </section>

    <!-- SEO & Showcase Section -->
    <section class="me-wrap me-space me-showcase">
        <nav aria-label="Jejak navigasi" class="me-row">
            @foreach($crumbs as $label=>$href)
                @if($loop->last)<span aria-current="page">{{ $label }}</span>@else<a href="{{ $href }}">{{ $label }}</a> / @endif
            @endforeach
        </nav>
        <div class="me-grid">
            <h2>Contoh Desain Website Company Profile Modern Enterprise</h2>
            <div>
                <p>Modern Enterprise adalah contoh desain website company profile untuk holding, manufaktur, dan grup korporasi dengan banyak unit bisnis. Pendekatan visual ini mengutamakan kejelasan informasi, struktur modular, serta performa tinggi untuk audiens B2B dan investor.</p>
                <p>Untuk korporasi yang memerlukan pengelolaan multi-domain, sistem pelaporan terpusat, atau integrasi ERP, Juki menyediakan <a href="{{ $website }}">jasa pembuatan website perusahaan</a> yang disesuaikan dengan standar keamanan dan skalabilitas industri Anda.</p>
                <div class="me-compare-box">
                    <h3>Eksplorasi Varian Desain Lainnya</h3>
                    <p>Bandingkan dengan arah visual lain yang tersedia di galeri kami:</p>
                    <div class="me-compare-links">
                        <a href="{{ $category }}/executive-minimal">Executive Minimal → <em>Konsultan & Holding</em></a>
                        <a href="{{ $category }}/industrial-authority">Industrial Authority → <em>Manufaktur & Berat</em></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Nexus Enterprise -->
    <footer class="me-enterprise-footer" aria-label="Footer Nexus Enterprise">
        <div class="me-wrap">
            <div class="me-footer-grid">
                <div class="me-footer-col">
                    <a class="me-brand" href="#enterprise">Nexus <span>Enterprise</span></a>
                    <p>Infrastruktur digital berstandar industri untuk mendukung operasional multi-unit dan holding korporasi.</p>
                    <span class="me-footer-badge">Demo Template · Ilustrasi Fiktif</span>
                </div>
                <div class="me-footer-col">
                    <h4>Arsitektur & Solusi</h4>
                    <ul>
                        <li><a href="#solusi">Solusi Korporat</a></li>
                        <li><a href="#unit">Unit Bisnis</a></li>
                        <li><a href="#produk">Produk & Sistem</a></li>
                        <li><a href="#alur">Alur Kerja</a></li>
                    </ul>
                </div>
                <div class="me-footer-col">
                    <h4>Tata Kelola & Dokumen</h4>
                    <ul>
                        <li><a href="#faq">FAQ & Bantuan</a></li>
                        <li><a href="#faq">Keamanan & SLA</a></li>
                        <li><a href="#faq">Kepatuhan ISO 27001</a></li>
                        <li><a href="#faq">Status Sistem</a></li>
                    </ul>
                </div>
                <div class="me-footer-col">
                    <h4>Akses & Pemesanan</h4>
                    <p>Ingin sistem seperti ini untuk perusahaan Anda? Diskusikan dengan tim Juki.</p>
                    <a href="#kontak" class="me-button me-footer-btn">Jadwalkan Demo</a>
                    <a href="{{ $category }}" class="me-footer-link">← Galeri Company Profile</a>
                </div>
            </div>
            <div class="me-footer-bottom">
                <p>© {{ date('Y') }} Nexus Enterprise (Ilustrasi Fiktif). Dikembangkan sebagai contoh desain oleh <a href="{{ $website }}">Jasa Pembuatan Website Juki</a>.</p>
                <div class="me-footer-legal">
                    <a href="{{ $website }}">Sitemap</a>
                    <a href="{{ $website }}">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>
</div>
@endsection
@section('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
(() => {
    const root = document.getElementById('enterprise');
    const nav = root.querySelector('.me-nav');
    const menu = nav.querySelector('button');
    const expand = open => menu.setAttribute('aria-expanded', String(open));
    menu.addEventListener('click', () => expand(menu.getAttribute('aria-expanded') !== 'true'));
    nav.addEventListener('click', e => { if (e.target.closest('a')) expand(false); });
    nav.addEventListener('keydown', e => {
        if (e.key === 'Escape' && menu.getAttribute('aria-expanded') === 'true') {
            expand(false);
            menu.focus();
        }
    });
    nav.addEventListener('focusout', e => { if (e.relatedTarget && !nav.contains(e.relatedTarget)) expand(false); });
    menu.hidden = false;

    const form = root.querySelector('form');
    const message = form.querySelector('textarea');
    message.addEventListener('input', () => message.setCustomValidity(message.value.trim() ? '' : 'Tuliskan kebutuhan sistem Anda.'));
    form.addEventListener('submit', event => {
        event.preventDefault();
        const draft = Array.from(new FormData(form), ([label, value]) => `${label}: ${value.trim()}`);
        window.open(form.dataset.wa + encodeURIComponent('\n' + draft.join('\n')), '_blank', 'noopener,noreferrer');
    });
    form.hidden = false;
    root.querySelector('#me-direct')?.remove();

    if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const reveal = new IntersectionObserver(entries => {
            for (const entry of entries) if (entry.isIntersecting) {
                entry.target.classList.add('me-in');
                reveal.unobserve(entry.target);
            }
        });
        root.querySelectorAll('section, ol').forEach(el => reveal.observe(el));
    }
})();
</script>
@endsection
