<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invitation;
use App\Support\RecapExporter;
use App\Support\WeddingHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GuestPortalController extends Controller
{
    private function resolveInvitation(string $token): Invitation
    {
        return Invitation::where('guest_token', $token)
            ->where('guest_token_active', true)
            ->firstOrFail();
    }

    public function show(Request $request, string $token)
    {
        $invitation = $this->resolveInvitation($token);
        $search = trim((string) $request->query('search', ''));
        $sentFilter = (string) $request->query('sent', '');

        $guests = Guest::where('invitation_id', $invitation->id)
            ->with(['rsvps' => fn ($q) => $q->latest('id')])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($s) use ($search) {
                    $s->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($sentFilter === 'sent', fn ($q) => $q->where('is_invited', true))
            ->when($sentFilter === 'unsent', fn ($q) => $q->where('is_invited', false))
            ->latest('id')
            ->get();

        return view('public.guest-portal', compact('invitation', 'guests', 'token', 'search', 'sentFilter'));
    }

    public function storeGuest(Request $request, string $token)
    {
        $invitation = $this->resolveInvitation($token);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:25',
            'category' => 'nullable|string|max:80',
            'group_name' => 'nullable|string|max:100',
        ]);

        Guest::create([
            'invitation_id' => $invitation->id,
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'category' => $validated['category'] ?? null,
            'group_name' => $validated['group_name'] ?? null,
            'invitation_code' => Str::slug(Str::limit($validated['name'], 20, '')) . '-' . Str::lower(Str::random(5)),
            'is_invited' => false,
        ]);

        WeddingHelper::logActivity('Tambah tamu (Portal Token)', "Tamu {$validated['name']} ditambahkan pada undangan {$invitation->title}");

        return back()->with('success', 'Tamu berhasil ditambahkan.');
    }

    public function updateGuest(Request $request, string $token, int $guestId)
    {
        $invitation = $this->resolveInvitation($token);
        $guest = Guest::where('invitation_id', $invitation->id)->findOrFail($guestId);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:25',
            'category' => 'nullable|string|max:80',
            'group_name' => 'nullable|string|max:100',
        ]);

        $guest->update($validated);

        return back()->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroyGuest(string $token, int $guestId)
    {
        $invitation = $this->resolveInvitation($token);
        $guest = Guest::where('invitation_id', $invitation->id)->findOrFail($guestId);
        $guest->delete();

        return back()->with('success', 'Tamu berhasil dihapus.');
    }

    public function toggleSent(string $token, int $guestId)
    {
        $invitation = $this->resolveInvitation($token);
        $guest = Guest::where('invitation_id', $invitation->id)->findOrFail($guestId);
        $guest->update([
            'is_invited' => !$guest->is_invited,
            'invited_at' => !$guest->is_invited ? now() : null,
        ]);

        return back()->with('success', 'Status kirim tamu diperbarui.');
    }

    public function exportXlsx(string $token)
    {
        $invitation = $this->resolveInvitation($token);
        return RecapExporter::downloadXlsx($invitation);
    }

    public function exportPdf(string $token)
    {
        $invitation = $this->resolveInvitation($token);
        return RecapExporter::downloadPdf($invitation);
    }
}
