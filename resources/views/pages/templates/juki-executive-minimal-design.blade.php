@extends('layouts.frontend')
@php
    $assets = asset('assets/website-designs/executive');
    $category = url('/jasa/website/contoh-desain/company-profile');
    $canonical = $category.'/executive-minimal';
    $phone = preg_replace('/\D/', '', App\Models\SystemSetting::get('contact_inquiry_whatsapp', '6282213028718'));
    $contact = 'https://wa.me/'.$phone.'?text='.rawurlencode('Halo Juki, saya ingin membahas desain Executive Minimal untuk profil perusahaan saya.');
    $partners = [
        ['capital', 'Adrian Wibowo', 'Mitra, Strategi Portofolio', 'Adrian membantu pemegang saham memilih unit usaha yang layak menerima tambahan modal. Ia membandingkan kebutuhan kas, risiko, dan peran setiap unit dalam grup.'],
        ['governance', 'Laras Adinata', 'Mitra Pengelola', 'Laras memandu pertemuan antara keluarga pemilik dan direksi. Fokusnya adalah menetapkan keputusan yang tetap di tangan pemilik dan mandat yang dapat dijalankan direksi secara mandiri.'],
        ['succession', 'Daniel Hartono', 'Mitra, Suksesi', 'Daniel mendampingi pendiri saat menyerahkan tanggung jawab kepada penerus. Ia menyusun tahapan transisi, ukuran kesiapan, dan peran pendiri sesudah serah terima.'],
    ];
@endphp
@section('title', $page->meta_title)
@section('meta_description', $page->meta_description)
@section('canonical_url', $canonical)
@section('og_image', $assets.'/board.webp')
@section('schema_markup')
    <link rel="stylesheet" href="{{ $assets }}/executive.css">
    <script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'WebPage','name'=>$page->meta_title,'description'=>$page->meta_description,'url'=>$canonical,'isPartOf'=>['@type'=>'CollectionPage','name'=>'Contoh Website Company Profile','url'=>$category]], JSON_HEX_TAG) !!}</script>
@endsection
@section('content')
<div id="executive">
    <nav class="em-wrap em-row" aria-label="Adinata Partners">
        <a class="em-logo" href="#executive">Adinata<span>Partners</span></a>
        <div class="em-links"><a href="#mitra">Para mitra</a><a href="#mandat">Layanan</a><a href="#firma">Firma</a></div>
        <a class="em-link" href="#kontak">Hubungi kami ↗</a>
    </nav>
    <header class="em-intro">
        <small>Penasihat independen &nbsp; / &nbsp; Jakarta</small>
        <h1>Bisnis keluarga,<br><em>lintas generasi.</em></h1>
        <p>Kami mendampingi pemilik holding dalam mengelola modal, membagi wewenang, dan menyiapkan penerus.</p>
    </header>
    <section class="em-wrap em-team" id="mitra" aria-label="Profil para mitra">
        @foreach($partners as [$photo,$name,$role,$bio])
            <details>
                <summary>
                    <img src="{{ $assets }}/{{ $photo }}.webp" alt="" width="720" height="900" fetchpriority="{{ $loop->iteration === 2 ? 'high' : 'auto' }}">
                    <span class="em-name">{{ $name }}</span>{{ $role }}
                </summary>
                <p>{{ $bio }}</p>
            </details>
        @endforeach
    </section>
    <section class="em-wrap em-split" id="mandat">
        <div><small>Layanan</small><h2>Di meja pemilik.</h2></div>
        <div>
            @foreach(['Strategi portofolio'=>'Ke mana laba grup sebaiknya dialokasikan? Kami menyusun pilihan investasi beserta dampaknya terhadap kas dan kepemilikan keluarga.', 'Tata kelola holding'=>'Kapan anak usaha perlu meminta persetujuan induk? Kami memetakan batas kewenangan untuk utang, belanja modal, dan pengangkatan direksi.', 'Suksesi kepemimpinan'=>'Kapan penerus siap memimpin? Kami merancang masa transisi dengan mandat bertahap dan jadwal evaluasi bersama dewan komisaris.'] as $service=>$scope)
                <details><summary>{{ $service }}</summary><p>{{ $scope }}</p></details>
            @endforeach
        </div>
    </section>
    <section id="firma">
        <img src="{{ $assets }}/board.webp" width="1440" height="720" loading="lazy" alt="Diskusi di ruang rapat berdinding kaca">
        <div><small>Firma kami</small><h2>Satu mitra dari awal hingga keputusan.</h2>
            <p>Mitra yang mendengar persoalan Anda pada pertemuan pertama juga memimpin analisis dan memaparkan pilihan kepada dewan.</p>
        </div>
    </section>
    <section id="kontak" class="em-intro">
        <small>Executive Minimal · Demo</small>
        <h2>Ingin profil serupa untuk firma Anda?</h2>
        <a class="em-link" href="{{ $contact }}">Diskusikan desain di WhatsApp ↗</a>
    </section>
    <footer class="em-wrap em-row">
        <a class="em-logo" href="#executive">Adinata<span>Partners</span></a>
        <span>Firma dan profil fiktif. Foto sebagai ilustrasi.</span><a href="#executive">Kembali ke atas ↑</a>
    </footer>
    <aside class="em-wrap em-row"><a href="{{ $category }}">← Company Profile</a><a href="{{ url('/jasa/website/contoh-desain') }}">Galeri desain</a><a href="{{ url('/jasa/website') }}">Desain oleh Juki</a></aside>
</div>
@endsection
