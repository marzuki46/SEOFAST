<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SLUG = 'jasa/website/contoh-desain/company-profile/corporate-editorial';

    public function up(): void
    {
        $now = now();
        DB::table('pages')->updateOrInsert(
            ['slug' => self::SLUG],
            [
                'title' => 'Design 01 Corporate Editorial — Website Company Profile',
                'template' => 'juki-corporate-editorial-design',
                'meta_title' => 'Corporate Editorial — Contoh Desain Website Company Profile | Juki',
                'meta_description' => 'Corporate Editorial adalah konsep desain website company profile dengan narasi editorial, studi kasus, kapabilitas, dan CTA inquiry untuk perusahaan B2B.',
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
