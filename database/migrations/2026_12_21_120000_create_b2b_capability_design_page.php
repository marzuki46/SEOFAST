<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SLUG = 'jasa/website/contoh-desain/company-profile/b2b-capability';

    public function up(): void
    {
        $now = now();
        DB::table('pages')->updateOrInsert(
            ['slug' => self::SLUG],
            [
                'title' => 'Design 03 B2B Capability — Website Company Profile',
                'template' => 'juki-b2b-capability-design',
                'meta_title' => 'B2B Capability — Contoh Desain Website Vendor B2B | Juki',
                'meta_description' => 'B2B Capability adalah konsep website untuk menampilkan produk, jasa engineering, custom order, katalog solusi, dan dukungan purna jual secara jelas.',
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
