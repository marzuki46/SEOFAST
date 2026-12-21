<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pages')
            ->where('slug', 'jasa/website/contoh-desain/company-profile')
            ->update([
                'template' => 'juki-company-profile-category',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('pages')
            ->where('slug', 'jasa/website/contoh-desain/company-profile')
            ->update([
                'template' => 'juki-website-category',
                'updated_at' => now(),
            ]);
    }
};
