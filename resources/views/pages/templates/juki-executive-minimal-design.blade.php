@extends('layouts.frontend')
@php
    $assets = asset('assets/website-designs/executive');
    $website = url('/jasa/website');
    $gallery = $website.'/contoh-desain';
    $category = $gallery.'/company-profile';
    $canonical = $category.'/executive-minimal';
    $title = 'Desain Website Company Profile Konsultan | Executive Minimal';
    $description = 'Contoh desain website company profile konsultan, holding, dan corporate advisory bergaya Executive Minimal. Profesional, elegan, responsif, dan SEO friendly.';
    $phone = preg_replace('/\D/', '', App\Models\SystemSetting::get('contact_inquiry_whatsapp', '6282213028718'));
    $wa = 'https://wa.me/'.$phone.'?text='.rawurlencode('Halo Juki, saya ingin membahas pembuatan website perusahaan dengan desain Executive Minimal.');
    $links = ['firma'=>'Tentang Kami','mandat'=>'Layanan','mitra'=>'Para Mitra','pendekatan'=>'Pendekatan'];
    $crumbs = ['Jasa Website'=>$website,'Galeri Desain'=>$gallery,'Company Profile'=>$category,'Executive Minimal'=>$canonical];
    $items = [];
    foreach ($crumbs as $label => $href) {
        $items[] = ['@type'=>'ListItem','position'=>count($items)+1,'name'=>$label,'item'=>$href];
    }
    $graph = [
        ['@type'=>'WebPage','@id'=>$canonical.'#page','url'=>$canonical,'name'=>$title,'description'=>$description,'inLanguage'=>'id-ID','breadcrumb'=>['@id'=>$canonical.'#breadcrumb'],'about'=>['@id'=>$canonical.'#service']],
        ['@type'=>'BreadcrumbList','@id'=>$canonical.'#breadcrumb','itemListElement'=>$items],
        ['@type'=>'Service','@id'=>$canonical.'#service','name'=>'Jasa pembuatan website perusahaan','url'=>$website,'provider'=>['@id'=>url('/'),'name'=>'Juki'],'description'=>'Desain dan kustomisasi website company profile untuk firma konsultan dan holding.'],
    ];
    $services = [
        ['portfolio','Strategi Portofolio','Laporan keuangan dengan grafik pergerakan pasar','Saat beberapa unit usaha membutuhkan modal bersamaan, kami membandingkan arus kas dan risiko setiap pilihan. Pemegang saham mendapat dasar untuk menyusun prioritas investasi.'],
        ['holding','Tata Kelola Holding','Direksi berdiskusi di ruang rapat berdinding kaca','Persetujuan berlapis bisa menunda keputusan anak usaha. Kami memetakan batas kewenangan agar direksi tahu kapan perlu melibatkan pemegang saham.'],
        ['transition','Suksesi Kepemimpinan','Tiga orang menelaah dokumen bersama','Ketika pendiri hendak mengurangi perannya, kami menyusun tahapan serah terima. Keluarga dapat menilai kesiapan penerus lewat tanggung jawab yang disepakati.'],
    ];
    $partners = [
        ['capital','Adrian Wibowo','Mitra','Strategi Portofolio','Adrian mendampingi pemilik dalam memilih unit usaha yang perlu dikembangkan. Ia mengkaji kebutuhan kas dan peran tiap unit dalam grup.'],
        ['governance','Laras Adinata','Mitra Pengelola','Tata Kelola Holding','Laras memandu percakapan antara keluarga pemilik dan direksi. Ia membantu kedua pihak menyepakati keputusan yang tetap di tangan pemilik.'],
        ['succession','Daniel Hartono','Mitra','Suksesi Kepemimpinan','Daniel membantu pendiri dan penerus menentukan waktu peralihan serta membahas peran pendiri setelah serah terima.'],
    ];
    $steps = ['Understand'=>'Mendengar pandangan pemilik dan pihak yang menjalankan usaha.', 'Analyse'=>'Menelaah data dan menguji asumsi di balik setiap pilihan.', 'Advise'=>'Menyampaikan rekomendasi beserta risiko dan konsekuensinya.', 'Accompany'=>'Mendampingi pelaksanaan dan meninjau keputusan bersama direksi.'];
    $faq = [
        'Untuk perusahaan seperti apa layanan konsultasi ini ditujukan?'=>'Pendampingan ini ditujukan untuk bisnis keluarga dan holding yang sedang menata hubungan antarunit usaha, mengalokasikan modal, atau menyiapkan penerus.',
        'Apa manfaat tata kelola bagi bisnis keluarga dan holding?'=>'Aturan tertulis membedakan peran anggota keluarga sebagai pemilik, komisaris, atau pengelola. Misalnya, direksi dapat mengetahui batas pinjaman yang perlu persetujuan pemegang saham.',
        'Bagaimana proses perencanaan suksesi kepemimpinan?'=>'Pemilik memetakan tanggung jawab pemimpin saat ini, menetapkan kriteria penerus, lalu mengalihkan mandat secara bertahap. Evaluasi berkala membantu menentukan waktu serah terima.',
        'Bagaimana mekanisme konsultasi awal?'=>'Pertemuan awal biasanya membahas keputusan yang perlu diambil, pihak yang terlibat, dan tenggatnya. Pada halaman demo ini, formulir hanya untuk konsultasi pembuatan website dengan Juki.',
        'Bagaimana kebutuhan kerahasiaan informasi dibahas?'=>'Sebelum dokumen dibagikan, kedua pihak menyepakati siapa yang boleh mengakses data, tujuan penggunaan, masa penyimpanan, dan kebutuhan perjanjian kerahasiaan. Jangan kirim dokumen internal melalui demo ini.',
    ];
@endphp
@section('title', $title)
@section('meta_description', $description)
@section('canonical_url', $canonical)
@section('og_image', $assets.'/advisory-preview.jpg')
@section('schema_markup')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&amp;display=swap">
    <link rel="stylesheet" href="{{ $assets }}/executive.css?v=advisory2">
    <script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@graph'=>$graph], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) !!}</script>
@endsection
@section('content')
<div id="executive" lang="id">
    <nav class="em-nav" aria-label="Adinata Partners">
        <div class="em-wrap em-row">
            <a class="em-brand" href="#executive">Adinata <span>Partners</span></a>
            <button type="button" hidden aria-controls="em-links" aria-expanded="false">Menu</button>
            <div id="em-links" class="em-row">
                @foreach($links as $id=>$label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach
            </div>
            <a class="em-button" href="#kontak">Hubungi Kami</a>
        </div>
    </nav>
    <header class="em-wrap em-hero">
        <div>
            <small lang="en">Independent Business Advisory — Jakarta</small>
            <h1>Bisnis keluarga, <em>lintas generasi.</em></h1>
            <p>Kami mendampingi pemilik bisnis keluarga dan holding dalam merancang strategi pertumbuhan, memperkuat tata kelola perusahaan, serta mempersiapkan kesinambungan kepemimpinan lintas generasi.</p>
            <div class="em-row em-actions"><a class="em-button" href="#kontak">Diskusikan Kebutuhan Anda</a><a class="em-text" href="#firma">Kenali Firma Kami ↓</a></div>
        </div>
        <figure>
            <img src="{{ $assets }}/boardroom.webp" srcset="{{ $assets }}/boardroom-sm.webp 640w, {{ $assets }}/boardroom.webp 1280w" sizes="(max-width:899px) 90vw, (max-width:1511px) 41vw, 612px" width="1280" height="1440" fetchpriority="high" loading="eager" alt="Ruang rapat dengan meja kayu dan jendela besar menghadap kota">
        </figure>
    </header>
    <section class="em-wrap em-space em-grid" id="firma">
        <div><small>Tentang kami</small><h2>Perspektif jangka panjang untuk keputusan hari ini.</h2></div>
        <div><p>Sebagai penasihat independen, Adinata Partners membantu pemilik usaha, pemegang saham, dan direksi menimbang keputusan strategis dari sudut pandang keluarga dan perusahaan.</p>
            <ul lang="en"><li>Independent Perspective</li><li>Long-term Thinking</li><li>Confidential Partnership</li></ul>
        </div>
    </section>
    <section class="em-space em-white" id="mandat">
        <div class="em-wrap"><small>Layanan</small><h2>Mendampingi keputusan yang menentukan masa depan perusahaan.</h2>
            @foreach($services as [$photo,$service,$alt,$text])
                <article class="em-service"><span>0{{ $loop->iteration }}</span><h3>{{ $service }}</h3><p>{{ $text }}</p>
                    <figure><img src="{{ $assets }}/{{ $photo }}.webp" srcset="{{ $assets }}/{{ $photo }}-sm.webp 420w, {{ $assets }}/{{ $photo }}.webp 840w" sizes="(max-width:659px) 90vw, 25vw" width="840" height="560" loading="lazy" alt="{{ $alt }}"></figure>
                </article>
            @endforeach
        </div>
    </section>
    <section class="em-wrap em-space" id="mitra">
        <small>Para mitra</small><h2>Pengalaman dan perspektif yang saling melengkapi.</h2>
        <div class="em-team">
            @foreach($partners as [$photo,$name,$role,$specialty,$bio])
                <article>
                    <figure><img src="{{ $assets }}/{{ $photo }}.webp" srcset="{{ $assets }}/{{ $photo }}-sm.webp 360w, {{ $assets }}/{{ $photo }}.webp 720w" sizes="(max-width:759px) 90vw, (max-width:1511px) 28vw, 430px" width="720" height="900" loading="lazy" alt="Potret ilustratif {{ $name }}, {{ $role }} Adinata Partners"></figure>
                    <h3>{{ $name }}</h3><span>{{ $role }} · {{ $specialty }}</span>
                    <details open><summary>Profil mitra</summary><p>{{ $bio }}</p></details>
                </article>
            @endforeach
        </div>
    </section>
    <section class="em-wrap em-space" id="pendekatan">
        <small>Pendekatan</small><h2>Dari persoalan kompleks menuju keputusan yang lebih terarah.</h2>
        <ol>@foreach($steps as $step=>$text)
            <li><h3 lang="en">0{{ $loop->iteration }} — {{ $step }}</h3><p>{{ $text }}</p></li>
        @endforeach</ol>
    </section>
    <section class="em-navy em-space em-statement"><h2>Keputusan bisnis hari ini membentuk perusahaan untuk <em>generasi berikutnya.</em></h2></section>
    <section id="faq" class="em-wrap em-space em-grid">
        <div><small>Tanya jawab</small><h2>Pertanyaan yang sering diajukan.</h2></div>
        <div>@foreach($faq as $question=>$answer)
            <details><summary>{{ $question }}</summary><p>{{ $answer }}</p></details>
        @endforeach</div>
    </section>
    <section id="kontak" class="em-white em-space">
        <div class="em-wrap em-grid">
            <div><small>Konsultasi website · Juki</small><h2>Mari membicarakan masa depan perusahaan Anda.</h2>
                <p id="em-note">Ini contoh desain. Formulir membuka draf WhatsApp ke Juki untuk membahas jasa pembuatan website, bukan konsultasi bisnis Adinata Partners. Semua kolom wajib diisi.</p>
            </div>
            <form hidden aria-describedby="em-note" data-wa="{{ $wa }}">
                <label>Nama<input name="Nama" autocomplete="name" pattern=".*\S.*" required maxlength="80"></label>
                <label>Nama perusahaan<input name="Perusahaan" autocomplete="organization" pattern=".*\S.*" required maxlength="120"></label>
                <label>Email bisnis<input name="Email" type="email" autocomplete="email" required maxlength="140"></label>
                <label>Kebutuhan konsultasi<select name="Kebutuhan" required><option value="">Pilih kebutuhan</option><option>Website baru</option><option>Desain ulang website</option><option>Kustomisasi fitur</option></select></label>
                <label>Pesan<textarea name="Pesan" rows="4" maxlength="750" required></textarea></label>
                <button class="em-button">Tinjau di WhatsApp Juki ↗</button>
            </form>
            <a class="em-text" id="em-direct" href="{{ $wa }}">Hubungi Juki lewat WhatsApp ↗</a>
        </div>
    </section>
    <footer class="em-navy"><div class="em-wrap">
        <div class="em-row"><a class="em-brand" href="#executive">Adinata <span>Partners</span></a>
            <nav aria-label="Menu bawah" class="em-row">@foreach($links as $id=>$label)<a href="#{{ $id }}">{{ $label }}</a>@endforeach<a href="#faq">FAQ</a><a href="#kontak">Kontak</a></nav>
        </div>
        <p>Adinata Partners dan para mitranya adalah ilustrasi fiktif. Foto digunakan sebagai ilustrasi.</p>
        <div class="em-row"><span>© {{ date('Y') }} Juki</span><a href="{{ $category }}">Galeri Company Profile</a><a href="{{ $website }}">Jasa pembuatan website Juki ↗</a></div>
    </div></footer>
    <section class="em-wrap em-space em-showcase">
        <nav aria-label="Jejak navigasi" class="em-row">@foreach($crumbs as $label=>$href)
            @if($loop->last)<span aria-current="page">{{ $label }}</span>@else<a href="{{ $href }}">{{ $label }}</a> / @endif
        @endforeach</nav>
        <div class="em-grid"><h2>Contoh Desain Website Company Profile Executive Minimal</h2>
            <div><p>Executive Minimal adalah contoh desain website company profile konsultan yang dibuat oleh Juki. Tipografi serif, foto berukuran besar, dan ruang putih memberi calon klien waktu untuk menilai keahlian firma dan mengenali mitra yang akan mendampingi mereka.</p>
                <p>Untuk firma corporate advisory, profil mitra bisa ditautkan ke publikasi dan studi kasus. Untuk holding, Juki dapat menambahkan peta anak usaha, laporan tahunan, serta pengelolaan konten dua bahasa. Bandingkan dengan <a href="{{ $category }}/corporate-editorial">Corporate Editorial</a> bila proyek lebih penting untuk ditonjolkan.</p>
                <p>Juki menyesuaikan <a href="{{ $website }}">jasa pembuatan website perusahaan</a> dengan identitas, materi, dan alur kontak Anda. <a href="{{ url('/contact') }}">Konsultasikan kebutuhan website</a> untuk menentukan struktur halaman dan fitur yang diperlukan.</p>
            </div>
        </div>
    </section>
</div>
@endsection
@section('scripts')
<script>
(() => {
    const root = document.getElementById('executive');
    const nav = root.querySelector('.em-nav');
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
    message.addEventListener('input', () => message.setCustomValidity(message.value.trim() ? '' : 'Tuliskan kebutuhan website Anda.'));
    form.addEventListener('submit', event => {
        event.preventDefault();
        const draft = Array.from(new FormData(form), ([label, value]) => `${label}: ${value.trim()}`);
        window.open(form.dataset.wa + encodeURIComponent('\n' + draft.join('\n')), '_blank', 'noopener,noreferrer');
    });
    form.hidden = false;
    root.querySelector('#em-direct').hidden = true;

    if ('IntersectionObserver' in window && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const reveal = new IntersectionObserver(entries => {
            for (const entry of entries) if (entry.isIntersecting) {
                entry.target.classList.add('em-in');
                reveal.unobserve(entry.target);
            }
        });
        root.querySelectorAll('section, ol').forEach(el => reveal.observe(el));
    }
})();
</script>
@endsection
