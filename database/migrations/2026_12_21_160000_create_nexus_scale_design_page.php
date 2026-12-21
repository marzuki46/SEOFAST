<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SLUG = 'jasa/website/contoh-desain/company-profile/b2b-capability';

    public function up(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->update([
            'title' => 'NexusScale AI — Modern Cloud B2B SaaS Platform',
            'template' => 'juki-nexus-scale-design',
            'meta_title' => 'NexusScale AI — Modern SaaS & Cloud B2B Platform | Juki',
            'meta_description' => 'NexusScale AI modern SaaS platform featuring glowing glassmorphism bento grid, real-time metrics, automated infrastructure scaling, and interactive demo.',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->update([
            'title' => 'Aurelia Studio — Executive Minimal Architecture & Interior',
            'template' => 'juki-aurelia-studio-design',
            'meta_title' => 'Aurelia Studio — Executive Minimal Architecture & Interior Design | Juki',
            'meta_description' => 'Aurelia Studio architecture and interior portfolio showcasing monumental minimalist design, spatial philosophy, selected projects, and private consultation.',
            'updated_at' => now(),
        ]);
    }
};
