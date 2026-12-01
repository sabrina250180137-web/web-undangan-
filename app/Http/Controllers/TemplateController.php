<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Support\WeddingHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TemplateController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Anda tidak memiliki akses.'
        );
    }

    public function index(Request $request)
    {
        $this->checkAdmin();
        $search = trim((string) ($request->search ?? ''));

        $templates = Template::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.templates.index', compact('templates', 'search'));
    }

    public function create()
    {
        $this->checkAdmin();
        return view('admin.templates.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:templates,slug'],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'demo_url' => ['nullable', 'string', 'max:255'],
            'primary_color' => ['nullable', 'string', 'max:30'],
            'secondary_color' => ['nullable', 'string', 'max:30'],
            'heading_font' => ['nullable', 'string', 'max:100'],
            'body_font' => ['nullable', 'string', 'max:100'],
            'theme_key' => ['nullable', 'in:minang,jawa,palembang'],
            'accent_color' => ['nullable', 'string', 'max:30'],
            'bg_color' => ['nullable', 'string', 'max:30'],
            'text_color' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        $thumb = $request->hasFile('thumbnail') ? $request->file('thumbnail')->store('templates', 'public') : null;

        $template = Template::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'thumbnail' => $thumb,
            'demo_url' => $validated['demo_url'] ?: "/demo/{$slug}",
            'primary_color' => $validated['primary_color'] ?: '#1A3C34',
            'secondary_color' => $validated['secondary_color'] ?: '#C5A059',
            'heading_font' => $validated['heading_font'] ?: 'Playfair Display',
            'body_font' => $validated['body_font'] ?: 'Plus Jakarta Sans',
            'custom_settings' => [
                'theme' => $validated['theme_key'] ?? 'jawa',
                'accent_color' => $validated['accent_color'] ?: '#1A3C34',
                'bg_color' => $validated['bg_color'] ?: '#FAF7F2',
                'text_color' => $validated['text_color'] ?: '#182621',
            ],
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        WeddingHelper::logActivity('Tambah template', "Admin menambahkan template {$template->name}");

        return redirect()->route('admin.templates.index')->with('success', 'Template berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->checkAdmin();
        $template = Template::findOrFail($id);
        return view('admin.templates.edit', compact('template'));
    }

    public function update(Request $request, $id)
    {
        $this->checkAdmin();
        $template = Template::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('templates', 'slug')->ignore($template->id)],
            'description' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'demo_url' => ['nullable', 'string', 'max:255'],
            'primary_color' => ['nullable', 'string', 'max:30'],
            'secondary_color' => ['nullable', 'string', 'max:30'],
            'heading_font' => ['nullable', 'string', 'max:100'],
            'body_font' => ['nullable', 'string', 'max:100'],
            'theme_key' => ['nullable', 'in:minang,jawa,palembang'],
            'accent_color' => ['nullable', 'string', 'max:30'],
            'bg_color' => ['nullable', 'string', 'max:30'],
            'text_color' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $custom = is_array($template->custom_settings) ? $template->custom_settings : [];
        if (!empty($validated['theme_key'])) {
            $custom['theme'] = $validated['theme_key'];
        }
        if (!empty($validated['accent_color'])) {
            $custom['accent_color'] = $validated['accent_color'];
        }
        if (!empty($validated['bg_color'])) {
            $custom['bg_color'] = $validated['bg_color'];
        }
        if (!empty($validated['text_color'])) {
            $custom['text_color'] = $validated['text_color'];
        }

        $updateData = [
            'name' => $validated['name'],
            'slug' => !empty($validated['slug']) ? Str::slug($validated['slug']) : $template->slug,
            'description' => $validated['description'] ?? null,
            'demo_url' => $validated['demo_url'] ?? $template->demo_url,
            'primary_color' => $validated['primary_color'] ?: $template->primary_color,
            'secondary_color' => $validated['secondary_color'] ?: $template->secondary_color,
            'heading_font' => $validated['heading_font'] ?: $template->heading_font,
            'body_font' => $validated['body_font'] ?: $template->body_font,
            'custom_settings' => $custom,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ];

        if ($request->hasFile('thumbnail')) {
            if ($template->thumbnail && !str_starts_with($template->thumbnail, 'images/')) {
                Storage::disk('public')->delete($template->thumbnail);
            }
            $updateData['thumbnail'] = $request->file('thumbnail')->store('templates', 'public');
        }

        $template->update($updateData);
        WeddingHelper::logActivity('Update template', "Admin memperbarui template & kustomisasi warna/font {$template->name}");

        return redirect()->route('admin.templates.index')->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->checkAdmin();
        $template = Template::findOrFail($id);

        if ($template->catalogs()->exists()) {
            return redirect()->route('admin.templates.index')
                ->with('error', 'Template masih digunakan dalam katalog. Hapus keterkaitan katalog terlebih dahulu.');
        }

        if ($template->thumbnail && !str_starts_with($template->thumbnail, 'images/')) {
            Storage::disk('public')->delete($template->thumbnail);
        }

        $name = $template->name;
        $template->delete();
        WeddingHelper::logActivity('Hapus template', "Admin menghapus template {$name}");

        return redirect()->route('admin.templates.index')->with('success', 'Template berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        $this->checkAdmin();
        $template = Template::findOrFail($id);
        $template->is_active = !$template->is_active;
        $template->save();

        WeddingHelper::logActivity('Toggle template', "Status template {$template->name} diubah");

        return redirect()->route('admin.templates.index')->with('success', 'Status template berhasil diubah.');
    }
}
