<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Catalog;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminCatalogController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );
    }

    private function uniqueSlug(
        string $title,
        ?int $ignoreId = null
    ): string {
        $base = Str::slug($title) ?: 'katalog';

        $slug = $base;
        $n = 1;

        while (
            Catalog::withTrashed()
                ->where('slug', $slug)
                ->when(
                    $ignoreId,
                    fn ($q) => $q->where('id', '!=', $ignoreId)
                )
                ->exists()
        ) {
            $slug = $base . '-' . $n++;
        }

        return $slug;
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $search = trim((string) $request->query('search', ''));

        $catalogs = Catalog::with('template')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($s) use ($search) {
                    $s->where('title', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.catalogs.index', compact(
            'catalogs',
            'search'
        ));
    }

    public function create()
    {
        $this->checkAdmin();

        $templates = Template::orderBy('name')->get();

        return view('admin.catalogs.form', [
            'catalog' => new Catalog(),
            'templates' => $templates,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'template_id' => 'nullable|exists:templates,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'demo_url' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('catalogs', 'public');
        }

        $catalog = Catalog::create($data);

        $this->log(
            'Tambah katalog',
            "Admin menambahkan katalog {$catalog->title}"
        );

        return redirect()
            ->route('admin.catalogs.index')
            ->with('success', 'Katalog berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $this->checkAdmin();

        return view('admin.catalogs.form', [
            'catalog' => Catalog::findOrFail($id),
            'templates' => Template::orderBy('name')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $this->checkAdmin();

        $catalog = Catalog::findOrFail($id);

        $data = $request->validate([
            'template_id' => 'nullable|exists:templates,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'demo_url' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        $data['slug'] = $this->uniqueSlug(
            $data['title'],
            $catalog->id
        );

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($catalog->image) {
                Storage::disk('public')->delete($catalog->image);
            }

            $data['image'] = $request->file('image')
                ->store('catalogs', 'public');
        }

        $catalog->update($data);

        $this->log(
            'Ubah katalog',
            "Admin memperbarui katalog {$catalog->title}"
        );

        return redirect()
            ->route('admin.catalogs.index')
            ->with('success', 'Katalog berhasil diperbarui.');
    }

    public function toggle(int $id)
    {
        $this->checkAdmin();

        $catalog = Catalog::findOrFail($id);

        $catalog->update([
            'is_active' => !$catalog->is_active
        ]);

        $this->log(
            'Ubah status katalog',
            "Status katalog {$catalog->title} diubah"
        );

        return back()->with(
            'success',
            'Status katalog diperbarui.'
        );
    }

    public function destroy(int $id)
    {
        $this->checkAdmin();

        $catalog = Catalog::findOrFail($id);

        $catalog->delete();

        $this->log(
            'Hapus katalog',
            "Katalog {$catalog->title} dipindahkan ke data terhapus"
        );

        return back()->with(
            'success',
            'Katalog berhasil dihapus.'
        );
    }

    private function log(
        string $activity,
        string $description
    ): void {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity' => $activity,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => substr(
                (string) request()->userAgent(),
                0,
                1000
            ),
        ]);
    }
}
