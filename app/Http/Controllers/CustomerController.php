<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationGallery;
use App\Models\InvitationStory;
use App\Models\InvitationWallet;
use App\Models\QuotaHistory;
use App\Models\Rsvp;
use App\Models\Template;
use App\Models\User;
use App\Models\Wish;
use App\Support\RecapExporter;
use App\Support\WeddingHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use ZipArchive;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $invitations = Invitation::with(['template', 'guests', 'rsvps', 'wishes'])
            ->where('user_id', $user->id)
            ->latest('id')
            ->get();

        $totalInvitations = $invitations->count();
        $publishedInvitations = $invitations->filter(fn ($inv) => !$inv->isExpired() && $inv->status === 'published')->count();
        $expiredInvitations = $invitations->filter(fn ($inv) => $inv->isExpired())->count();
        $expiringSoonInvitations = $invitations->filter(fn ($inv) => $inv->isExpiringSoon(14));

        // Aggregate RSVP statistics across customer invitations
        $totalGuests = 0;
        $rsvpHadir = 0;
        $rsvpTidakHadir = 0;
        $rsvpRagu = 0;
        $belumRsvp = 0;

        foreach ($invitations as $inv) {
            $totalGuests += $inv->guests->count();
            $latestByGuest = $inv->rsvps->whereNotNull('guest_id')->sortByDesc('id')->groupBy('guest_id');
            foreach ($inv->guests as $g) {
                $r = $latestByGuest->get($g->id)?->first();
                if (!$r) {
                    $belumRsvp++;
                } elseif (in_array($r->attendance, ['attending', 'hadir'], true)) {
                    $rsvpHadir++;
                } elseif (in_array($r->attendance, ['not_attending', 'tidak_hadir'], true)) {
                    $rsvpTidakHadir++;
                } else {
                    $rsvpRagu++;
                }
            }
            foreach ($inv->rsvps->whereNull('guest_id') as $pubRsvp) {
                if (in_array($pubRsvp->attendance, ['attending', 'hadir'], true)) {
                    $rsvpHadir++;
                } elseif (in_array($pubRsvp->attendance, ['not_attending', 'tidak_hadir'], true)) {
                    $rsvpTidakHadir++;
                } else {
                    $rsvpRagu++;
                }
            }
        }

        $recentInvitations = $invitations->take(5);
        $totalTemplates = Template::active()->count();
        $adminWhatsapp = WeddingHelper::adminWhatsappNumber();

        return view('customer.dashboard', compact(
            'user',
            'invitations',
            'totalInvitations',
            'publishedInvitations',
            'expiredInvitations',
            'expiringSoonInvitations',
            'totalGuests',
            'rsvpHadir',
            'rsvpTidakHadir',
            'rsvpRagu',
            'belumRsvp',
            'recentInvitations',
            'totalTemplates',
            'adminWhatsapp'
        ));
    }

    public function myInvitations()
    {
        $user = Auth::user();
        $invitations = Invitation::with('template')
            ->where('user_id', $user->id)
            ->latest('id')
            ->paginate(9);

        $totalInvitations = Invitation::where('user_id', $user->id)->count();
        $adminWhatsapp = WeddingHelper::adminWhatsappNumber();

        return view('customer.undangan-saya', compact('user', 'invitations', 'totalInvitations', 'adminWhatsapp'));
    }

    public function templates()
    {
        // BR-08: Hanya template berstatus aktif yang dapat dipilih customer
        $templates = Template::active()->ordered()->get();
        $user = Auth::user();
        $adminWhatsapp = WeddingHelper::adminWhatsappNumber();

        return view('customer.templates', compact('templates', 'user', 'adminWhatsapp'));
    }

    public function previewTemplate($id)
    {
        $template = Template::active()->findOrFail($id);

        return view('customer.preview-template', compact('template'));
    }

    public function createInvitation($templateId)
    {
        $user = Auth::user();
        if (($user->quota ?? 0) <= 0) {
            return redirect()
                ->route('customer.invitations.index')
                ->with('quota_empty', 'Saldo kuota undangan Anda 0. Silakan hubungi Admin melalui WhatsApp untuk pengisian kuota.');
        }

        $template = Template::active()->findOrFail($templateId);

        return view('customer.invitation-create', compact('template'));
    }

    public function storeInvitation(Request $request, $templateId)
    {
        $user = Auth::user();
        if (($user->quota ?? 0) <= 0) {
            return redirect()
                ->route('customer.invitations.index')
                ->with('quota_empty', 'Saldo kuota undangan Anda habis. Silakan request kuota via WhatsApp.');
        }

        $selectedTemplate = Template::active()->findOrFail($templateId);

        $validated = $request->validate([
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
            'groom_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bride_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'galleries' => 'nullable|array|max:10',
            'galleries.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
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
                        $fail('Format link YouTube tidak valid. Gunakan link youtube.com atau youtu.be.');
                    }
                },
            ],
            'stories' => 'nullable|array',
            'stories.*.title' => 'nullable|string|max:255',
            'stories.*.period' => 'nullable|string|max:120',
            'stories.*.description' => 'nullable|string|max:2000',
            'wallets' => 'nullable|array',
            'wallets.*.bank_name' => 'nullable|string|max:100',
            'wallets.*.account_number' => 'nullable|string|max:80',
            'wallets.*.account_name' => 'nullable|string|max:150',
        ], [
            'thumbnail.required' => 'Foto thumbnail sampul wajib diunggah.',
            'galleries.max' => 'Foto galeri maksimal 10 foto per undangan.',
        ]);

        $invitation = DB::transaction(function () use ($request, $validated, $selectedTemplate, $user) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            if ($lockedUser->quota <= 0) {
                abort(403, 'Kuota pembuatan undangan tidak mencukupi.');
            }

            $baseSlug = Str::slug($validated['title']) ?: 'undangan';
            $slug = $baseSlug . '-' . Str::lower(Str::random(6));
            while (Invitation::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . Str::lower(Str::random(6));
            }

            $thumbnailPath = $request->file('thumbnail')->store('invitations/thumbnails', 'public');
            $groomPhoto = $request->hasFile('groom_photo') ? $request->file('groom_photo')->store('invitations/photos', 'public') : null;
            $bridePhoto = $request->hasFile('bride_photo') ? $request->file('bride_photo')->store('invitations/photos', 'public') : null;

            $now = now();
            $inv = Invitation::create([
                'user_id' => $lockedUser->id,
                'template_id' => $selectedTemplate->id,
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
                'groom_photo' => $groomPhoto,
                'bride_photo' => $bridePhoto,
                'akad_datetime' => $validated['akad_datetime'],
                'akad_address' => $validated['akad_address'],
                'akad_maps_url' => $validated['akad_maps_url'],
                'reception_datetime' => $validated['reception_datetime'],
                'reception_address' => $validated['reception_address'],
                'reception_maps_url' => $validated['reception_maps_url'],
                'youtube_music_url' => $validated['youtube_music_url'] ?? null,
                'created_by' => 'customer',
                'published_at' => $now,
                'expires_at' => $now->copy()->addMonths(4),
                'status' => 'published',
            ]);

            if ($request->hasFile('galleries')) {
                foreach (array_slice($request->file('galleries'), 0, 10) as $idx => $file) {
                    InvitationGallery::create([
                        'invitation_id' => $inv->id,
                        'image_path' => $file->store('invitations/galleries', 'public'),
                        'sort_order' => $idx + 1,
                        'is_active' => true,
                    ]);
                }
            }

            foreach ($validated['stories'] ?? [] as $idx => $story) {
                if (!empty(trim((string) ($story['title'] ?? '')))) {
                    InvitationStory::create([
                        'invitation_id' => $inv->id,
                        'title' => $story['title'],
                        'period' => $story['period'] ?? null,
                        'description' => $story['description'] ?? null,
                        'sort_order' => $idx + 1,
                    ]);
                }
            }

            foreach ($validated['wallets'] ?? [] as $idx => $wallet) {
                if (!empty(trim((string) ($wallet['bank_name'] ?? ''))) && !empty(trim((string) ($wallet['account_number'] ?? '')))) {
                    InvitationWallet::create([
                        'invitation_id' => $inv->id,
                        'bank_name' => $wallet['bank_name'],
                        'account_number' => $wallet['account_number'],
                        'account_name' => $wallet['account_name'] ?? $validated['groom_full_name'],
                        'is_active' => true,
                        'sort_order' => $idx + 1,
                    ]);
                }
            }

            $before = (int) $lockedUser->quota;
            $after = max(0, $before - 1);
            $lockedUser->update(['quota' => $after]);

            QuotaHistory::create([
                'user_id' => $lockedUser->id,
                'amount' => -1,
                'type' => 'usage',
                'quota_before' => $before,
                'quota_after' => $after,
                'description' => "Pembuatan undangan: {$inv->title}",
            ]);

            WeddingHelper::logActivity('Buat undangan', "Customer {$lockedUser->name} membuat undangan {$inv->title} ({$inv->slug})", $lockedUser->id);

            return $inv;
        });

        return redirect()
            ->route('customer.invitations.detail', $invitation->id)
            ->with('success', 'Undangan berhasil dibuat dengan masa tayang 4 bulan!');
    }

    public function detailMyInvitation($id)
    {
        $invitation = Invitation::where('user_id', Auth::id())
            ->with(['template', 'galleries', 'stories', 'wallets', 'guests', 'rsvps', 'wishes'])
            ->findOrFail($id);

        return view('customer.invitation-detail', compact('invitation'));
    }

    public function editMyInvitation($id)
    {
        $invitation = Invitation::where('user_id', Auth::id())
            ->with(['template', 'galleries', 'stories', 'wallets'])
            ->findOrFail($id);

        $templates = Template::active()->ordered()->get();

        return view('customer.invitation-edit', compact('invitation', 'templates'));
    }

    public function updateMyInvitation(Request $request, $id)
    {
        $invitation = Invitation::where('user_id', Auth::id())
            ->with(['galleries'])
            ->findOrFail($id);

        $validated = $request->validate([
            'template_id' => [
                'required',
                Rule::exists('templates', 'id')->where(fn ($q) => $q->where('is_active', true)),
            ],
            'title' => 'required|string|max:255',
            'groom_full_name' => 'required|string|max:255',
            'groom_nickname' => 'required|string|max:120',
            'groom_father_name' => 'required|string|max:255',
            'groom_mother_name' => 'required|string|max:255',
            'bride_full_name' => 'required|string|max:255',
            'bride_nickname' => 'required|string|max:120',
            'bride_father_name' => 'required|string|max:255',
            'bride_mother_name' => 'required|string|max:255',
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
                        $fail('Format link YouTube tidak valid. Gunakan link youtube.com atau youtu.be.');
                    }
                },
            ],
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'groom_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'bride_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'galleries' => 'nullable|array|max:10',
            'galleries.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'stories' => 'nullable|array',
            'stories.*.title' => 'nullable|string|max:255',
            'stories.*.period' => 'nullable|string|max:120',
            'stories.*.description' => 'nullable|string|max:2000',
            'wallets' => 'nullable|array',
            'wallets.*.bank_name' => 'nullable|string|max:100',
            'wallets.*.account_number' => 'nullable|string|max:80',
            'wallets.*.account_name' => 'nullable|string|max:150',
        ]);

        // BR-06: Foto galeri maksimal 10 file per undangan
        $existingGalleryCount = $invitation->galleries()->count();
        $newFilesCount = $request->hasFile('galleries') ? count($request->file('galleries')) : 0;
        if (($existingGalleryCount + $newFilesCount) > 10) {
            return back()
                ->withInput()
                ->withErrors(['galleries' => "Total foto galeri melebihi batas maksimal 10 foto (saat ini {$existingGalleryCount} foto). Hapus beberapa foto terlebih dahulu."]);
        }

        // BR-05: Slug bersifat permanen dan TIDAK pernah di-update!
        $data = [
            'template_id' => $validated['template_id'],
            'title' => $validated['title'],
            'groom_full_name' => $validated['groom_full_name'],
            'groom_nickname' => $validated['groom_nickname'],
            'groom_father_name' => $validated['groom_father_name'],
            'groom_mother_name' => $validated['groom_mother_name'],
            'bride_full_name' => $validated['bride_full_name'],
            'bride_nickname' => $validated['bride_nickname'],
            'bride_father_name' => $validated['bride_father_name'],
            'bride_mother_name' => $validated['bride_mother_name'],
            'akad_datetime' => $validated['akad_datetime'],
            'akad_address' => $validated['akad_address'],
            'akad_maps_url' => $validated['akad_maps_url'],
            'reception_datetime' => $validated['reception_datetime'],
            'reception_address' => $validated['reception_address'],
            'reception_maps_url' => $validated['reception_maps_url'],
            'youtube_music_url' => $validated['youtube_music_url'] ?? null,
        ];

        if ($request->hasFile('thumbnail')) {
            if ($invitation->thumbnail_path) {
                Storage::disk('public')->delete($invitation->thumbnail_path);
            }
            $data['thumbnail_path'] = $request->file('thumbnail')->store('invitations/thumbnails', 'public');
        }

        if ($request->hasFile('groom_photo')) {
            if ($invitation->groom_photo) {
                Storage::disk('public')->delete($invitation->groom_photo);
            }
            $data['groom_photo'] = $request->file('groom_photo')->store('invitations/photos', 'public');
        }

        if ($request->hasFile('bride_photo')) {
            if ($invitation->bride_photo) {
                Storage::disk('public')->delete($invitation->bride_photo);
            }
            $data['bride_photo'] = $request->file('bride_photo')->store('invitations/photos', 'public');
        }

        DB::transaction(function () use ($invitation, $data, $request, $validated) {
            $invitation->update($data);

            if ($request->hasFile('galleries')) {
                $maxOrder = (int) $invitation->galleries()->max('sort_order');
                foreach ($request->file('galleries') as $file) {
                    $maxOrder++;
                    InvitationGallery::create([
                        'invitation_id' => $invitation->id,
                        'image_path' => $file->store('invitations/galleries', 'public'),
                        'sort_order' => $maxOrder,
                        'is_active' => true,
                    ]);
                }
            }

            if ($request->has('stories')) {
                $invitation->stories()->delete();
                foreach ($validated['stories'] ?? [] as $idx => $story) {
                    if (!empty(trim((string) ($story['title'] ?? '')))) {
                        InvitationStory::create([
                            'invitation_id' => $invitation->id,
                            'title' => $story['title'],
                            'period' => $story['period'] ?? null,
                            'description' => $story['description'] ?? null,
                            'sort_order' => $idx + 1,
                        ]);
                    }
                }
            }

            if ($request->has('wallets')) {
                $invitation->wallets()->delete();
                foreach ($validated['wallets'] ?? [] as $idx => $wallet) {
                    if (!empty(trim((string) ($wallet['bank_name'] ?? ''))) && !empty(trim((string) ($wallet['account_number'] ?? '')))) {
                        InvitationWallet::create([
                            'invitation_id' => $invitation->id,
                            'bank_name' => $wallet['bank_name'],
                            'account_number' => $wallet['account_number'],
                            'account_name' => $wallet['account_name'] ?? $invitation->groom_full_name,
                            'is_active' => true,
                            'sort_order' => $idx + 1,
                        ]);
                    }
                }
            }
        });

        WeddingHelper::logActivity('Update undangan', "Customer memperbarui undangan {$invitation->title}");

        return redirect()
            ->route('customer.invitations.detail', $invitation->id)
            ->with('success', 'Perubahan undangan berhasil disimpan!');
    }

    // ==========================================
    // GALERI FOTO
    // ==========================================
    public function gallery($id)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $galleries = $invitation->galleries()->orderBy('sort_order')->get();

        return view('customer.gallery', compact('invitation', 'galleries'));
    }

    public function storeGallery(Request $request, $id)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $request->validate([
            'images' => 'required|array|min:1|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        $current = $invitation->galleries()->count();
        $adding = count($request->file('images'));
        if (($current + $adding) > 10) {
            return back()->with('error', "Gagal unggah! Total foto galeri maksimal 10 foto (saat ini {$current} foto).");
        }

        $order = (int) $invitation->galleries()->max('sort_order');
        foreach ($request->file('images') as $file) {
            $order++;
            InvitationGallery::create([
                'invitation_id' => $invitation->id,
                'image_path' => $file->store('invitations/galleries', 'public'),
                'caption' => $request->input('caption'),
                'sort_order' => $order,
                'is_active' => true,
            ]);
        }

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function deleteGallery($id, $galleryId)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $gallery = InvitationGallery::where('invitation_id', $invitation->id)->findOrFail($galleryId);
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }
        $gallery->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    // ==========================================
    // MANAJEMEN TAMU + IMPORT EXCEL/CSV
    // ==========================================
    public function guests(Request $request, $id)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $search = trim((string) $request->query('search', ''));
        $rsvpFilter = (string) $request->query('rsvp', '');
        $sentFilter = (string) $request->query('sent', '');

        $guests = Guest::where('invitation_id', $invitation->id)
            ->with(['rsvps' => fn ($q) => $q->latest('id')])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($s) use ($search) {
                    $s->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%")
                      ->orWhere('group_name', 'like', "%{$search}%");
                });
            })
            ->when($sentFilter === 'sent', fn ($q) => $q->where('is_invited', true))
            ->when($sentFilter === 'unsent', fn ($q) => $q->where('is_invited', false))
            ->when($rsvpFilter === 'done', fn ($q) => $q->whereHas('rsvps'))
            ->when($rsvpFilter === 'pending', fn ($q) => $q->whereDoesntHave('rsvps'))
            ->latest('id')
            ->get();

        return view('customer.guests', compact('invitation', 'guests', 'search', 'rsvpFilter', 'sentFilter'));
    }

    public function storeGuest(Request $request, $id)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:255',
            'category' => 'nullable|string|max:80',
            'group_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        Guest::create([
            'invitation_id' => $invitation->id,
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'category' => $validated['category'] ?? null,
            'group_name' => $validated['group_name'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'invitation_code' => Str::slug(Str::limit($validated['name'], 20, '')) . '-' . Str::lower(Str::random(5)),
            'is_invited' => false,
        ]);

        return back()->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function updateGuest(Request $request, $id, $guestId)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $guest = Guest::where('invitation_id', $invitation->id)->findOrFail($guestId);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:25',
            'email' => 'nullable|email|max:255',
            'category' => 'nullable|string|max:80',
            'group_name' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $guest->update($validated);

        return back()->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function deleteGuest($id, $guestId)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $guest = Guest::where('invitation_id', $invitation->id)->findOrFail($guestId);
        $guest->delete();

        return back()->with('success', 'Tamu berhasil dihapus.');
    }

    public function toggleGuestSent($id, $guestId)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $guest = Guest::where('invitation_id', $invitation->id)->findOrFail($guestId);
        $guest->update([
            'is_invited' => !$guest->is_invited,
            'invited_at' => !$guest->is_invited ? now() : null,
        ]);

        return back()->with('success', 'Status pengiriman undangan tamu diperbarui.');
    }

    public function importGuests(Request $request, $id)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx|max:2048',
        ], [
            'file.mimes' => 'Format file harus .csv atau .xlsx.',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $rows = [];

        if ($ext === 'xlsx') {
            $rows = $this->parseXlsxRows($file->getRealPath());
        } else {
            if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
                while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                    if (count($data) === 1 && str_contains((string) $data[0], ';')) {
                        $data = str_getcsv((string) $data[0], ';');
                    }
                    $rows[] = $data;
                }
                fclose($handle);
            }
        }

        $imported = 0;
        foreach ($rows as $index => $cols) {
            $name = trim((string) ($cols[0] ?? ''));
            if ($name === '') {
                continue;
            }
            if ($index === 0 && in_array(strtolower($name), ['nama', 'name', 'nama tamu'], true)) {
                continue;
            }

            Guest::create([
                'invitation_id' => $invitation->id,
                'name' => $name,
                'phone' => trim((string) ($cols[1] ?? '')) ?: null,
                'category' => trim((string) ($cols[2] ?? '')) ?: null,
                'group_name' => trim((string) ($cols[3] ?? '')) ?: null,
                'invitation_code' => Str::slug(Str::limit($name, 20, '')) . '-' . Str::lower(Str::random(5)),
                'is_invited' => false,
            ]);
            $imported++;
        }

        return back()->with('success', "Berhasil mengimpor {$imported} data tamu.");
    }

    private function parseXlsxRows(string $path): array
    {
        $rows = [];
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            return $rows;
        }

        $sharedStrings = [];
        $sharedXml = $zip->getFromName('xl/sharedStrings.xml');
        if ($sharedXml) {
            $sx = @simplexml_load_string($sharedXml);
            if ($sx) {
                foreach ($sx->si as $si) {
                    $sharedStrings[] = (string) ($si->t ?? '');
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXml) {
            $xml = @simplexml_load_string($sheetXml);
            if ($xml && isset($xml->sheetData->row)) {
                foreach ($xml->sheetData->row as $row) {
                    $cols = [];
                    foreach ($row->c as $cell) {
                        $type = (string) ($cell['t'] ?? '');
                        if ($type === 's') {
                            $idx = (int) $cell->v;
                            $cols[] = $sharedStrings[$idx] ?? '';
                        } elseif ($type === 'inlineStr') {
                            $cols[] = (string) ($cell->is->t ?? '');
                        } else {
                            $cols[] = (string) ($cell->v ?? '');
                        }
                    }
                    $rows[] = $cols;
                }
            }
        }

        $zip->close();
        return $rows;
    }

    // ==========================================
    // RSVP, MODERASI UCAPAN & EKSPOR REKAP
    // ==========================================
    public function rsvps($id)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $recap = RecapExporter::buildRecapData($invitation);
        $rsvps = Rsvp::where('invitation_id', $invitation->id)->with('guest')->latest('id')->get();
        $wishes = Wish::where('invitation_id', $invitation->id)->with('guest')->latest('id')->get();

        return view('customer.rsvps', [
            'invitation' => $invitation,
            'rsvps' => $rsvps,
            'wishes' => $wishes,
            'summary' => $recap['summary'],
        ]);
    }

    public function toggleWishVisibility($id, $wishId)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $wish = Wish::where('invitation_id', $invitation->id)->findOrFail($wishId);
        $wish->update(['is_visible' => !$wish->is_visible]);

        return back()->with('success', 'Visibilitas ucapan berhasil diperbarui.');
    }

    public function deleteWish($id, $wishId)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $wish = Wish::where('invitation_id', $invitation->id)->findOrFail($wishId);
        $wish->delete();

        return back()->with('success', 'Ucapan berhasil dihapus.');
    }

    public function exportXlsx($id)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        return RecapExporter::downloadXlsx($invitation);
    }

    public function exportPdf($id)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        return RecapExporter::downloadPdf($invitation);
    }

    public function share($id)
    {
        $invitation = Invitation::where('user_id', Auth::id())->findOrFail($id);
        $link = route('invitations.show', $invitation->slug);

        return view('customer.share', compact('invitation', 'link'));
    }

    // ==========================================
    // PENGATURAN AKUN (FR-AUTH-03 & FR-AUTH-04)
    // ==========================================
    public function profile()
    {
        $user = Auth::user();
        return view('customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20', Rule::unique('users', 'phone')->ignore($user->id)],
            'current_password' => 'nullable|required_with:password|string',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'phone.required' => 'Nomor WhatsApp tidak boleh kosong.',
            'phone.unique' => 'Nomor WhatsApp sudah digunakan akun lain.',
            'current_password.required_with' => 'Password lama wajib diisi untuk mengganti password.',
        ]);

        if (!empty($validated['password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama tidak sesuai.'])->withInput();
            }
            $user->password = Hash::make($validated['password']);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->save();

        WeddingHelper::logActivity('Update profil', "User {$user->name} memperbarui profil akun", $user->id);

        return back()->with('success', 'Pengaturan akun berhasil diperbarui!');
    }
}
