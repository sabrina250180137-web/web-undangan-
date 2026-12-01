<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminTemplateController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403);
    }

    private function makeUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $number = 1;

        while (
            Template::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $number;
            $number++;
        }

        return $slug;
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $search = trim($request->search ?? '');
        $status = $request->status;

        $templates = Template::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->withCount('invitations')
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalTemplates = Template::count();
        $activeTemplates = Template::where('is_active', true)->count();
        $inactiveTemplates = Template::where('is_active', false)->count();

        return view('admin.templates.index', compact(
            'templates',
            'totalTemplates',
            'activeTemplates',
            'inactiveTemplates',
            'search',
            'status'
        ));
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'demo_url' => 'nullable|url|max:255',
            'primary_color' => 'required|string|max:30',
            'secondary_color' => 'required|string|max:30',
            'heading_font' => 'required|string|max:100',
            'body_font' => 'required|string|max:100',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $validated['slug'] = $this->makeUniqueSlug($validated['name']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('templates', 'public');
        }

        Template::create($validated);

        return redirect()
            ->route('admin.templates.index')
            ->with('success', 'Template berhasil ditambahkan.');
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
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'demo_url' => 'nullable|url|max:255',
            'primary_color' => 'required|string|max:30',
            'secondary_color' => 'required|string|max:30',
            'heading_font' => 'required|string|max:100',
            'body_font' => 'required|string|max:100',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $validated['slug'] = $this->makeUniqueSlug(
            $validated['name'],
            $template->id
        );

        if ($request->hasFile('thumbnail')) {
            if ($template->thumbnail) {
                Storage::disk('public')->delete($template->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('templates', 'public');
        }

        $template->update($validated);

        return redirect()
            ->route('admin.templates.index')
            ->with('success', 'Template berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $this->checkAdmin();

        $template = Template::findOrFail($id);

        $template->update([
            'is_active' => !$template->is_active,
        ]);

        return back()->with(
            'success',
            'Status template berhasil diperbarui.'
        );
    }

    public function destroy($id)
    {
        $this->checkAdmin();

        $template = Template::findOrFail($id);

        if ($template->invitations()->exists()) {
            return back()->with(
                'error',
                'Template tidak dapat dihapus karena masih digunakan oleh undangan customer.'
            );
        }

        if ($template->catalogs()->exists()) {
            return back()->with(
                'error',
                'Template tidak dapat dihapus karena masih terhubung dengan katalog.'
            );
        }

        if ($template->thumbnail) {
            Storage::disk('public')->delete($template->thumbnail);
        }

        $template->delete();

        return redirect()
            ->route('admin.templates.index')
            ->with('success', 'Template berhasil dihapus.');
    }
}
