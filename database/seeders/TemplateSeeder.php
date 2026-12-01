<?php

namespace Database\Seeders;

use App\Models\Catalog;
use App\Models\SystemSetting;
use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'slug' => 'ranah-minang-royal',
                'name' => 'Ranah Minang Royal',
                'description' => 'Kemegahan adat Minangkabau dengan siluet atap Rumah Gadang Bagonjong, ukiran Pucuak Rabuang, serta paduan merah marun crimson, hitam pekat, dan emas songket.',
                'thumbnail' => 'images/minang-cover.svg',
                'demo_url' => '/demo/ranah-minang-royal',
                'primary_color' => '#7A1C1C',
                'secondary_color' => '#D4AF37',
                'heading_font' => 'Playfair Display',
                'body_font' => 'Plus Jakarta Sans',
                'custom_settings' => [
                    'theme' => 'minang',
                    'accent_color' => '#1C1917',
                    'bg_color' => '#FAF7F2',
                    'text_color' => '#182621',
                    'badge' => 'Adat Minangkabau',
                ],
                'is_active' => true,
                'sort_order' => 1,
                'catalog_title' => 'Undangan Adat Minang — Ranah Minang Royal',
                'catalog_desc' => 'Tema pernikahan adat Minang lengkap dengan ornamen Rumah Gadang Bagonjong, motif Itiak Pulang Patang, countdown, galeri, dompet digital, dan RSVP.',
            ],
            [
                'slug' => 'keraton-mataram-heritage',
                'name' => 'Keraton Mataram Heritage',
                'description' => 'Keanggunan klasik adat Jawa Keraton dengan ornamen Gunungan Wayang, pola Batik Kawung halus, dan nuansa cokelat sogan, hijau keraton, serta emas klasik.',
                'thumbnail' => 'images/jawa-cover.svg',
                'demo_url' => '/demo/keraton-mataram-heritage',
                'primary_color' => '#4A2E1B',
                'secondary_color' => '#C5A059',
                'heading_font' => 'Cormorant Garamond',
                'body_font' => 'Plus Jakarta Sans',
                'custom_settings' => [
                    'theme' => 'jawa',
                    'accent_color' => '#1A3C34',
                    'bg_color' => '#FAF5EB',
                    'text_color' => '#182621',
                    'badge' => 'Adat Jawa Keraton',
                ],
                'is_active' => true,
                'sort_order' => 2,
                'catalog_title' => 'Undangan Adat Jawa — Keraton Mataram Heritage',
                'catalog_desc' => 'Tema pernikahan adat Jawa bernuansa Keraton dengan siluet Gunungan Wayang, bingkai lengkung klasik, musik YouTube, peta acara, dan RSVP interaktif.',
            ],
            [
                'slug' => 'songket-sriwijaya',
                'name' => 'Songket Sriwijaya',
                'description' => 'Pesona mewah adat Palembang dengan siluet Rumah Limas, motif geometris Songket Lepus & Bunga Melati, serta paduan marun tenun, hijau zamrud, dan emas.',
                'thumbnail' => 'images/palembang-cover.svg',
                'demo_url' => '/demo/songket-sriwijaya',
                'primary_color' => '#5C162E',
                'secondary_color' => '#E0B453',
                'heading_font' => 'Playfair Display',
                'body_font' => 'Plus Jakarta Sans',
                'custom_settings' => [
                    'theme' => 'palembang',
                    'accent_color' => '#143D33',
                    'bg_color' => '#FDF8F0',
                    'text_color' => '#182621',
                    'badge' => 'Adat Palembang',
                ],
                'is_active' => true,
                'sort_order' => 3,
                'catalog_title' => 'Undangan Adat Palembang — Songket Sriwijaya',
                'catalog_desc' => 'Tema pernikahan adat Palembang elegan dengan ornamen Rumah Limas, motif Songket Sriwijaya, kartu berbingkai emas ganda, galeri foto, dan buku ucapan.',
            ],
        ];

        foreach ($templates as $item) {
            $template = Template::withTrashed()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'thumbnail' => $item['thumbnail'],
                    'demo_url' => $item['demo_url'],
                    'primary_color' => $item['primary_color'],
                    'secondary_color' => $item['secondary_color'],
                    'heading_font' => $item['heading_font'],
                    'body_font' => $item['body_font'],
                    'custom_settings' => $item['custom_settings'],
                    'is_active' => $item['is_active'],
                    'sort_order' => $item['sort_order'],
                    'deleted_at' => null,
                ]
            );

            Catalog::withTrashed()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'template_id' => $template->id,
                    'title' => $item['catalog_title'],
                    'description' => $item['catalog_desc'],
                    'image' => $item['thumbnail'],
                    'demo_url' => $item['demo_url'],
                    'is_active' => true,
                    'sort_order' => $item['sort_order'],
                    'deleted_at' => null,
                ]
            );
        }

        $defaultSettings = [
            'website_name' => ['OurWedding', 'text', 'general', 'Nama website'],
            'website_description' => ['Platform pembuatan undangan pernikahan digital adat Nusantara & modern berbasis template dan kuota.', 'text', 'general', 'Deskripsi website'],
            'contact_email' => ['admin@ourwedding.id', 'text', 'contact', 'Email kontak website'],
            'contact_whatsapp' => ['081234567890', 'text', 'contact', 'Nomor WhatsApp admin tunggal'],
            'contact_address' => ['Jl. Merdeka Nusantara No. 21, Jakarta', 'text', 'contact', 'Alamat website'],
            'footer_text' => ['OurWedding Nusantara — Merangkai Kisah Bahagia Anda', 'text', 'general', 'Teks footer website'],
        ];

        foreach ($defaultSettings as $key => [$value, $type, $group, $description]) {
            SystemSetting::firstOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'type' => $type,
                    'group' => $group,
                    'description' => $description,
                ]
            );
        }
    }
}
