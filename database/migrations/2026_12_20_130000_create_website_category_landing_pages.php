<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const BASE = 'jasa/website/contoh-desain/';

    public function up(): void
    {
        $pages = [
            ['company-profile', 'Jasa Pembuatan Website Company Profile Profesional', 'Jasa Website Company Profile Profesional di Solo | Juki', 'Bangun website company profile yang kredibel untuk perusahaan, vendor B2B, manufaktur, dan jasa profesional.'],
            ['landing-page', 'Jasa Pembuatan Landing Page yang Fokus Konversi', 'Jasa Pembuatan Landing Page Profesional di Solo | Juki', 'Landing page profesional untuk iklan, launching produk, lead generation, dan campaign WhatsApp.'],
            ['toko-online', 'Jasa Pembuatan Website Toko Online dan E-commerce', 'Jasa Pembuatan Website Toko Online & E-commerce | Juki', 'Buat website toko online dengan katalog produk, pencarian, keranjang, checkout, pembayaran, dan struktur SEO.'],
            ['umkm-kuliner', 'Jasa Website untuk UMKM, Restoran, Cafe, dan Kuliner', 'Jasa Website UMKM & Kuliner Profesional | Juki', 'Website UMKM dan bisnis kuliner yang hangat, cepat, mobile-friendly, dan terarah ke menu, lokasi, reservasi, atau order.'],
            ['portfolio-kreatif', 'Jasa Website Portfolio untuk Kreator dan Creative Agency', 'Jasa Website Portfolio Kreatif & Agency | Juki', 'Website portfolio untuk fotografer, desainer, videografer, arsitek, freelancer, dan agency dengan case study dan CTA proyek.'],
            ['hotel-travel', 'Jasa Website Hotel, Villa, Resort, dan Travel', 'Jasa Pembuatan Website Hotel, Villa & Travel | Juki', 'Website hotel, villa, resort, dan travel yang menonjolkan pengalaman, kamar, fasilitas, destinasi, itinerary, dan jalur pemesanan.'],
            ['properti-kontraktor', 'Jasa Website Properti, Kontraktor, dan Arsitek', 'Jasa Website Properti, Kontraktor & Arsitek | Juki', 'Website properti, kontraktor, interior, dan arsitek dengan katalog proyek, spesifikasi, galeri, lokasi, serta CTA inquiry.'],
            ['klinik-kesehatan', 'Jasa Website Klinik, Dokter, dan Layanan Kesehatan', 'Jasa Website Klinik, Dokter & Rumah Sakit | Juki', 'Website klinik dan layanan kesehatan yang informatif, tenang, mobile-friendly, dan membantu pasien menemukan layanan serta jadwal.'],
            ['sekolah-pendidikan', 'Jasa Website Sekolah, Kampus, dan Lembaga Pendidikan', 'Jasa Website Sekolah, Kampus & Pendidikan | Juki', 'Website sekolah dan lembaga pendidikan untuk informasi program, penerimaan siswa, berita, fasilitas, prestasi, dan komunikasi.'],
            ['desa-organisasi', 'Jasa Website Desa, Organisasi, Yayasan, dan Komunitas', 'Jasa Website Desa, Organisasi & Yayasan | Juki', 'Website desa dan organisasi yang rapi untuk profil wilayah, layanan publik, berita, potensi, agenda, transparansi, dan komunikasi.'],
            ['otomotif-rental', 'Jasa Website Otomotif, Bengkel, Dealer, dan Rental', 'Jasa Website Bengkel, Otomotif & Rental Mobil | Juki', 'Website bengkel, dealer, rental mobil, dan detailing untuk katalog armada, layanan, harga awal, lokasi, booking, dan konsultasi.'],
            ['wedding-event', 'Jasa Website Wedding Organizer, Undangan, dan Event', 'Jasa Website Wedding Organizer & Event | Juki', 'Website wedding organizer, undangan digital, event organizer, seminar, dan konser dengan visual elegan, agenda, RSVP, tiket, dan CTA.'],
            ['media-berita', 'Jasa Website Media Online, Berita, dan Publikasi', 'Jasa Website Media Online & Portal Berita | Juki', 'Website media online dan publikasi dengan struktur kategori, artikel, author, berita terkini, newsletter, dan pengalaman baca nyaman.'],
            ['profesional-konsultan', 'Jasa Website Konsultan dan Jasa Profesional', 'Jasa Website Konsultan, Hukum, Pajak & Profesional | Juki', 'Website untuk konsultan, firma hukum, notaris, akuntan, coach, dan jasa profesional dengan positioning kuat dan CTA konsultasi.'],
            ['logistik-distributor', 'Jasa Website Logistik, Ekspedisi, dan Distributor', 'Jasa Website Logistik, Ekspedisi & Distributor | Juki', 'Website logistik, ekspedisi, supplier, dan distributor untuk menjelaskan rute, layanan, armada, cakupan wilayah, katalog, dan inquiry B2B.'],
        ];

        $now = now();
        foreach ($pages as [$slug, $title, $metaTitle, $metaDescription]) {
            DB::table('pages')->updateOrInsert(
                ['slug' => self::BASE.$slug],
                [
                    'title' => $title,
                    'template' => 'juki-website-category',
                    'meta_title' => $metaTitle,
                    'meta_description' => $metaDescription,
                    'is_homepage' => false,
                    'is_published' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', 'like', self::BASE.'%')->delete();
    }
};
