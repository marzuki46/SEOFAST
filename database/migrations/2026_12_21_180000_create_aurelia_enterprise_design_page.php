<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SLUG = 'jasa/website/contoh-desain/company-profile/b2b-capability';

    public function up(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->update([
            'title' => 'Aurelia Studio — Editorial Luxury Architecture & Interior',
            'template' => 'juki-aurelia-enterprise-design',
            'meta_title' => 'Aurelia Studio — Enterprise Architecture & Interior B2B Practice | Juki',
            'meta_description' => 'Aurelia Studio B2B enterprise architecture and interior practice. Comprehensive capabilities, detailed case studies, 5-stage workflow, and project inquiry.',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->update([
            'title' => 'Aurelia Studio — Editorial Luxury Architecture & Interior',
            'template' => 'juki-aurelia-editorial-design',
            'meta_title' => 'Aurelia Studio — Editorial Luxury Architecture & Interior | Juki',
            'meta_description' => 'Aurelia Studio editorial architecture practice. Monumental minimalist design, warm ivory palette, Cormorant Garamond typography, and selected portfolio works.',
            'updated_at' => now(),
        ]);
    }
};
