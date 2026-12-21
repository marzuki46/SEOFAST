<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SLUG = 'jasa/website/contoh-desain/company-profile/industrial-authority';

    public function up(): void
    {
        $now = now();
        DB::table('pages')->updateOrInsert(
            ['slug' => self::SLUG],
            [
                'title' => 'Design 02 Industrial Authority — Website Company Profile',
                'template' => 'juki-industrial-authority-design',
                'meta_title' => 'Industrial Authority — Contoh Website Company Profile Industri | Juki',
                'meta_description' => 'Industrial Authority adalah konsep website company profile untuk manufaktur, industri, vendor B2B, dan kontraktor dengan struktur teknis serta CTA quotation.',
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
