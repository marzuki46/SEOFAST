<?php

namespace Database\Migrations;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const TEMPLATE = 'juki-modern-enterprise-design';

    public function up(): void
    {
        DB::table('pages')->updateOrInsert(
            ['slug' => 'jasa/website/contoh-desain/company-profile/modern-enterprise'],
            [
                'title' => 'Desain Website Company Profile Modern Enterprise | Juki',
                'meta_description' => 'Contoh desain website company profile Modern Enterprise untuk holding, manufaktur, dan sistem multi-unit. Fungsional, handal, dan SEO-friendly.',
                'template' => self::TEMPLATE,
                'is_published' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', 'jasa/website/contoh-desain/company-profile/modern-enterprise')->delete();
    }
};
