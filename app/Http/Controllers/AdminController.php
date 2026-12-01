<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Invitation;
use App\Models\Rsvp;
use App\Models\Sale;
use App\Models\Template;
use App\Models\User;
use App\Support\RecapExporter;
use App\Support\WeddingHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Anda tidak memiliki akses ke halaman admin.'
        );
    }

    public function dashboard()
    {
        $this->checkAdmin();

        $customerCount = User::where('role', 'customer')->count();
        $adminCount = User::where('role', 'admin')->count();
        $totalUsers = User::count();
        $recentUsers = User::where('role', 'customer')->latest('id')->take(6)->get();

        $invitationCount = Invitation::count();
        $draftCount = Invitation::where('status', 'draft')->count();
        $publishedCount = Invitation::where('status', 'published')
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->count();
        $expiredCount = Invitation::where(fn ($q) => $q->where('status', 'expired')->orWhere('expires_at', '<=', now()))->count();
        $recentInvitations = Invitation::with(['user', 'template'])->latest('id')->take(5)->get();

        $templateCount = Template::count();
        $transactionCount = Schema::hasTable('sales') ? Sale::count() : 0;
        $guestCount = Schema::hasTable('guests') ? \App\Models\Guest::count() : 0;

        $rsvpCount = Rsvp::count();
        $rsvpHadirCount = Rsvp::whereIn('attendance', ['attending', 'hadir'])->count();
        $rsvpTidakHadirCount = Rsvp::whereIn('attendance', ['not_attending', 'tidak_hadir'])->count();
        $rsvpPendingCount = Rsvp::whereIn('attendance', ['undecided', 'pending', 'ragu'])->count();

        $activityCount = ActivityLog::count();
        $recentActivities = ActivityLog::with('user')->latest('id')->take(6)->get();

        return view('admin.dashboard', compact(
            'customerCount',
            'adminCount',
            'totalUsers',
            'invitationCount',
            'templateCount',
            'transactionCount',
            'draftCount',
            'publishedCount',
            'expiredCount',
            'guestCount',
            'rsvpCount',
            'rsvpHadirCount',
            'rsvpTidakHadirCount',
            'rsvpPendingCount',
            'activityCount',
            'recentActivities',
            'recentUsers',
            'recentInvitations'
        ));
    }

    // =====================================
    // MANAJEMEN USER (FR-USR-01 & FR-USR-02)
    // =====================================
    public function customers(Request $request)
    {
        $this->checkAdmin();
        $search = trim((string) $request->input('search', ''));
        $role = (string) $request->input('role', '');

        $customers = User::withCount('invitations')
            ->when($role !== '' && in_array($role, ['customer', 'admin'], true), fn ($q) => $q->where('role', $role))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'search', 'role'));
    }

    public function createCustomer()
    {
        $this->checkAdmin();
        return view('admin.customers.create');
    }

    public function storeCustomer(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => 'required|string|min:8',
            'role' => 'required|in:customer,admin',
            'quota' => 'required|integer|min:0|max:10000',
            'is_active' => 'nullable|boolean',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'quota' => $validated['quota'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        WeddingHelper::logActivity('Tambah user', "Admin menambahkan user {$user->name} ({$user->email})");

        return redirect()->route('admin.customers.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function showCustomer($id)
    {
        $this->checkAdmin();
        $customer = User::with([
            'invitations' => fn ($q) => $q->with('template')->latest('id'),
            'quotaHistories' => fn ($q) => $q->with('admin')->latest('id'),
        ])->findOrFail($id);

        return view('admin.customers.show', compact('customer'));
    }

    public function editCustomer($id)
    {
        $this->checkAdmin();
        $customer = User::findOrFail($id);
        return view('admin.customers.edit', compact('customer'));
    }

    public function updateCustomer(Request $request, $id)
    {
        $this->checkAdmin();
        $customer = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($customer->id)],
            'phone' => ['nullable', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($customer->id)],
            'role' => ['required', Rule::in(['customer', 'admin'])],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $customer->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active'),
        ]);

        WeddingHelper::logActivity('Update user', "Admin memperbarui data user {$customer->name}");

        return redirect()->route('admin.customers.index')->with('success', 'Data user berhasil diperbarui!');
    }

    public function toggleCustomerActive($id)
    {
        $this->checkAdmin();
        $customer = User::findOrFail($id);
        if ($customer->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $customer->update(['is_active' => !$customer->is_active]);
        $statusLabel = $customer->is_active ? 'diaktifkan' : 'dinonaktifkan';

        WeddingHelper::logActivity('Ubah status user', "Akun {$customer->name} {$statusLabel}");

        return back()->with('success', "Akun {$customer->name} berhasil {$statusLabel}!");
    }

    public function resetCustomerPassword(Request $request, $id)
    {
        $this->checkAdmin();
        $customer = User::findOrFail($id);

        $validated = $request->validate([
            'new_password' => 'required|string|min:8',
        ]);

        $customer->update(['password' => Hash::make($validated['new_password'])]);
        WeddingHelper::logActivity('Reset password user', "Admin mereset password user {$customer->name}");

        return back()->with('success', "Password user {$customer->name} berhasil direset!");
    }

    public function deleteCustomer($id)
    {
        $this->checkAdmin();
        $customer = User::findOrFail($id);

        if ($customer->id === auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        if ($customer->invitations()->exists()) {
            return redirect()->route('admin.customers.index')
                ->with('error', 'User masih memiliki undangan. Hapus atau pindahkan undangannya terlebih dahulu.');
        }

        $name = $customer->name;
        $customer->delete();
        WeddingHelper::logActivity('Hapus user', "Admin menghapus user {$name}");

        return redirect()->route('admin.customers.index')->with('success', 'Akun user berhasil dihapus!');
    }

    // =====================================
    // SEMUA UNDANGAN + BUAT ATAS NAMA CUSTOMER
    // =====================================
    public function invitations(Request $request)
    {
        $this->checkAdmin();
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $invitations = Invitation::with(['user', 'template'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('groom_full_name', 'like', "%{$search}%")
                      ->orWhere('bride_full_name', 'like', "%{$search}%")
                      ->orWhere('slug', 'like', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['draft', 'published', 'expired'], true), fn ($q) => $q->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalInvitations = Invitation::count();
        $draftCount = Invitation::where('status', 'draft')->count();
        $publishedCount = Invitation::where('status', 'published')->count();
        $expiredCount = Invitation::where('status', 'expired')->count();

        return view('admin.invitations.index', compact(
            'invitations',
            'search',
            'status',
            'totalInvitations',
            'draftCount',
            'publishedCount',
            'expiredCount'
        ));
    }

    public function createInvitation()
    {
        $this->checkAdmin();
        $customers = User::where('role', 'customer')->orderBy('name')->get();
        $templates = Template::active()->ordered()->get();

        return view('admin.invitations.create', compact('customers', 'templates'));
    }

    public function storeInvitation(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'template_id' => 'required|exists:templates,id',
            'title' => 'required|string|max:255',
            'groom_full_name' => 'required|string|max:255',
            'groom_nickname' => 'required|string|max:120',
            'groom_father_name' => 'required|string|max:255',
            'groom_mother_name' => 'required|string|max:255',
            'bride_full_name' => 'required|string|max:255',
            'bride_nickname' => 'required|string|max:120',
            'bride_father_name' => 'required|string|max:255',
            'bride_mother_name' => 'required|string|max:255',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'akad_datetime' => 'required|date',
            'akad_address' => 'required|string|max:1000',
            'akad_maps_url' => 'required|url|max:2000',
            'reception_datetime' => 'required|date',
            'reception_address' => 'required|string|max:1000',
            'reception_maps_url' => 'required|url|max:2000',
            'youtube_music_url' => [
                'nullable',
                'url',
                'max:255',
                function ($attribute, $value, $fail) {
                    if (!WeddingHelper::isValidYoutubeUrl($value)) {
                        $fail('Format link YouTube tidak valid.');
                    }
                },
            ],
        ]);

        $baseSlug = Str::slug($validated['title']) ?: 'undangan';
        $slug = $baseSlug . '-' . Str::lower(Str::random(6));
        while (Invitation::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . Str::lower(Str::random(6));
        }

        $thumbnailPath = $request->file('thumbnail')->store('invitations/thumbnails', 'public');
        $now = now();

        $invitation = Invitation::create([
            'user_id' => $validated['user_id'],
            'template_id' => $validated['template_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'groom_full_name' => $validated['groom_full_name'],
            'groom_nickname' => $validated['groom_nickname'],
            'groom_father_name' => $validated['groom_father_name'],
            'groom_mother_name' => $validated['groom_mother_name'],
            'bride_full_name' => $validated['bride_full_name'],
            'bride_nickname' => $validated['bride_nickname'],
            'bride_father_name' => $validated['bride_father_name'],
            'bride_mother_name' => $validated['bride_mother_name'],
            'thumbnail_path' => $thumbnailPath,
            'akad_datetime' => $validated['akad_datetime'],
            'akad_address' => $validated['akad_address'],
            'akad_maps_url' => $validated['akad_maps_url'],
            'reception_datetime' => $validated['reception_datetime'],
            'reception_address' => $validated['reception_address'],
            'reception_maps_url' => $validated['reception_maps_url'],
            'youtube_music_url' => $validated['youtube_music_url'] ?? null,
            'guest_token' => Str::random(48),
            'guest_token_active' => true,
            'created_by' => 'admin',
            'published_at' => $now,
            'expires_at' => $now->copy()->addMonths(4),
            'status' => 'published',
        ]);

        WeddingHelper::logActivity('Buat undangan (Admin)', "Admin membuat undangan {$invitation->title} atas nama customer ID #{$validated['user_id']}");

        return redirect()
            ->route('admin.invitations.detail', $invitation->id)
            ->with('success', 'Undangan atas nama customer berhasil dibuat beserta link generate tamu!');
    }

    public function showInvitation($id)
    {
        $this->checkAdmin();
        $invitation = Invitation::with(['user', 'template', 'guests', 'rsvps', 'stories', 'galleries', 'wallets', 'wishes'])->findOrFail($id);

        return view('admin.invitations.show', compact('invitation'));
    }

    public function regenerateGuestToken($id)
    {
        $this->checkAdmin();
        $invitation = Invitation::findOrFail($id);
        $invitation->update([
            'guest_token' => Str::random(48),
            'guest_token_active' => true,
        ]);

        WeddingHelper::logActivity('Regenerasi token tamu', "Admin meregenerasi token portal tamu untuk undangan {$invitation->title}");

        return back()->with('success', 'Token link generate tamu berhasil diregenerasi.');
    }

    public function toggleGuestToken($id)
    {
        $this->checkAdmin();
        $invitation = Invitation::findOrFail($id);

        if (empty($invitation->guest_token)) {
            $invitation->guest_token = Str::random(48);
            $invitation->guest_token_active = true;
        } else {
            $invitation->guest_token_active = !$invitation->guest_token_active;
        }
        $invitation->save();

        $state = $invitation->guest_token_active ? 'diaktifkan' : 'dinonaktifkan';
        WeddingHelper::logActivity('Status token tamu', "Token portal tamu undangan {$invitation->title} {$state}");

        return back()->with('success', "Token link generate tamu berhasil {$state}.");
    }

    public function updateInvitationStatus(Request $request, $id)
    {
        $this->checkAdmin();
        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'published', 'expired'])],
        ]);

        $invitation = Invitation::findOrFail($id);
        $invitation->status = $validated['status'];
        if ($validated['status'] === 'published' && !$invitation->published_at) {
            $invitation->published_at = now();
        }
        $invitation->save();

        WeddingHelper::logActivity('Ubah status undangan', "Status undangan {$invitation->title} diubah menjadi {$validated['status']}");

        return back()->with('success', 'Status undangan berhasil diperbarui!');
    }

    public function renewInvitation(Request $request, $id)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'days' => ['nullable', 'integer', 'min:1', 'max:3650'],
        ]);

        $invitation = Invitation::findOrFail($id);
        $days = (int) ($validated['days'] ?? 120);

        $currentExpiry = $invitation->expires_at ? Carbon::parse($invitation->expires_at) : now();
        $baseDate = $currentExpiry->isFuture() ? $currentExpiry : now();

        $invitation->expires_at = $baseDate->copy()->addDays($days);
        $invitation->status = 'published';
        if (!$invitation->published_at) {
            $invitation->published_at = now();
        }
        $invitation->save();

        WeddingHelper::logActivity('Perpanjang masa tayang', "Admin memperpanjang masa tayang undangan {$invitation->title} sebanyak {$days} hari (tanpa mengurangi kuota)");

        return back()->with('success', "Masa tayang undangan berhasil diperpanjang {$days} hari (tanpa mengurangi kuota)!");
    }

    public function deleteInvitation($id)
    {
        $this->checkAdmin();
        $invitation = Invitation::findOrFail($id);
        $title = $invitation->title;
        $invitation->delete();

        WeddingHelper::logActivity('Hapus undangan', "Admin menghapus undangan {$title}");

        return redirect()->route('admin.invitations.index')->with('success', 'Undangan berhasil dihapus!');
    }

    public function exportInvitationXlsx($id)
    {
        $this->checkAdmin();
        $invitation = Invitation::findOrFail($id);
        return RecapExporter::downloadXlsx($invitation);
    }

    public function exportInvitationPdf($id)
    {
        $this->checkAdmin();
        $invitation = Invitation::findOrFail($id);
        return RecapExporter::downloadPdf($invitation);
    }
}
