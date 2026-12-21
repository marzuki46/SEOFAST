<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SLUG = 'jasa/website/contoh-desain/company-profile/b2b-capability';

    public function up(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->update([
            'title' => 'Aurelia Studio — Executive Minimal Architecture & Interior',
            'template' => 'juki-aurelia-studio-design',
            'meta_title' => 'Aurelia Studio — Executive Minimal Architecture & Interior Design | Juki',
            'meta_description' => 'Aurelia Studio architecture and interior portfolio showcasing monumental minimalist design, spatial philosophy, selected projects, and private consultation.',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->update([
            'title' => 'Saka Timber Trade Portal — B2B Furniture Exporter',
            'template' => 'juki-saka-timber-design',
            'meta_title' => 'Saka Timber Trade Portal — B2B Wholesale Furniture Sourcing | Juki',
            'meta_description' => 'B2B Trade Portal for Saka Timber, Indonesian sustainable teak and mahogany furniture exporter. Live spec sheet, container load calculator, MOQ rules, and instant RFQ.',
            'updated_at' => now(),
        ]);
    }
};
