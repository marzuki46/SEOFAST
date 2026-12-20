<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SLUG = 'jasa/website/contoh-desain';

    public function up(): void
    {
        $now = now();

        DB::table('pages')->updateOrInsert(
            ['slug' => self::SLUG],
            [
                'title' => 'Contoh Desain Website Profesional untuk Berbagai Bisnis',
                'template' => 'juki-website-showcase',
                'meta_title' => 'Contoh Desain Website Profesional untuk 15 Bidang Bisnis | Juki',
                'meta_description' => 'Lihat 150 inspirasi desain website profesional untuk company profile, toko online, landing page, hotel, klinik, UMKM, properti, dan berbagai bidang bisnis.',
                'is_homepage' => false,
                'is_published' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->delete();
    }
};
