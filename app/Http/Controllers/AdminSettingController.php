<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Support\WeddingHelper;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Anda tidak memiliki akses ke halaman admin.'
        );
    }

    public function index()
    {
        $this->checkAdmin();

        $defaults = [
            'website_name' => 'OurWedding',
            'website_description' => 'Platform undangan digital untuk hari spesial Anda.',
            'contact_email' => 'admin@ourwedding.id',
            'contact_whatsapp' => '081234567890',
            'contact_address' => '',
            'footer_text' => 'OurWedding Nusantara — Undangan Pernikahan Digital',
        ];

        $settings = $defaults;
        $savedSettings = SystemSetting::whereIn('key', array_keys($defaults))->get();
        foreach ($savedSettings as $setting) {
            $settings[$setting->key] = $setting->value;
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'website_name' => 'required|string|max:100',
            'website_description' => 'nullable|string|max:1000',
            'contact_email' => 'nullable|email|max:255',
            'contact_whatsapp' => 'required|string|max:25',
            'contact_address' => 'nullable|string|max:500',
            'footer_text' => 'nullable|string|max:255',
        ]);

        $descriptions = [
            'website_name' => 'Nama website',
            'website_description' => 'Deskripsi website',
            'contact_email' => 'Email kontak website',
            'contact_whatsapp' => 'Nomor WhatsApp admin tunggal',
            'contact_address' => 'Alamat website',
            'footer_text' => 'Teks footer website',
        ];

        foreach ($validated as $key => $value) {
            SystemSetting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $value,
                    'type' => 'text',
                    'group' => str_starts_with($key, 'contact_') ? 'contact' : 'general',
                    'description' => $descriptions[$key],
                ]
            );
        }

        WeddingHelper::logActivity('Update pengaturan sistem', "Admin memperbarui pengaturan sistem (WA Admin: {$validated['contact_whatsapp']})");

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan sistem berhasil disimpan dan langsung aktif di seluruh tombol WhatsApp!');
    }
}
