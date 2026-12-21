<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const SLUG = 'jasa/website/contoh-desain/company-profile/b2b-capability';

    public function up(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->update([
            'title' => 'Ruang Kayu Export — Contoh Website Exporter Furniture',
            'template' => 'juki-furniture-exporter-design',
            'meta_title' => 'Contoh Website Exporter Furniture Indonesia dengan Katalog & MOQ | Juki',
            'meta_description' => 'Contoh desain website exporter furniture Indonesia dengan katalog produk, material, MOQ, lead time produksi, private label, dan permintaan quotation.',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('pages')->where('slug', self::SLUG)->update([
            'title' => 'Design 03 B2B Capability — Website Company Profile',
            'template' => 'juki-b2b-capability-design',
            'meta_title' => 'B2B Capability — Contoh Desain Website Vendor B2B | Juki',
            'meta_description' => 'B2B Capability adalah konsep website untuk menampilkan produk, jasa engineering, custom order, katalog solusi, dan dukungan purna jual secara jelas.',
            'updated_at' => now(),
        ]);
    }
};
