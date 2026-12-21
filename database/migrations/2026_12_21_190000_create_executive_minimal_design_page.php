<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SLUG = 'jasa/website/contoh-desain/company-profile/executive-minimal';
    private const TEMPLATE = 'juki-executive-minimal-design';

    public function up(): void
    {
        DB::table('pages')->insert([
            'slug' => self::SLUG,
            'template' => self::TEMPLATE,
            'title' => 'Direction 04 — Executive Minimal',
            'meta_title' => 'Executive Minimal — Contoh Website Konsultan & Holding',
            'meta_description' => 'Contoh website konsultan dan holding dengan profil mitra eksekutif, layanan tata kelola, strategi portofolio, dan suksesi perusahaan keluarga.',
            'is_homepage' => false,
            'is_published' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->where('template', self::TEMPLATE)->delete();
    }
};
