<?php

namespace App\Http\Controllers;

use App\Models\Rsvp;
use App\Support\WeddingHelper;
use Illuminate\Http\Request;

class AdminRsvpController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Anda tidak memiliki akses ke halaman admin.'
        );
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $search = trim((string) $request->input('search', ''));
        $attendance = (string) $request->input('attendance', '');

        $query = Rsvp::with('invitation');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('guest_name', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%")
                  ->orWhereHas('invitation', fn ($inv) => $inv->where('title', 'like', "%{$search}%"));
            });
        }

        if (in_array($attendance, ['attending', 'not_attending', 'undecided'], true)) {
            $query->where('attendance', $attendance);
        }

        $rsvps = $query->latest('id')->paginate(10)->withQueryString();

        $totalRsvp = Rsvp::count();
        $hadirCount = Rsvp::whereIn('attendance', ['attending', 'hadir'])->count();
        $tidakHadirCount = Rsvp::whereIn('attendance', ['not_attending', 'tidak_hadir'])->count();
        $totalGuests = Rsvp::whereIn('attendance', ['attending', 'hadir'])->sum('guest_count');

        return view('admin.rsvps.index', compact(
            'rsvps',
            'search',
            'attendance',
            'totalRsvp',
            'hadirCount',
            'tidakHadirCount',
            'totalGuests'
        ));
    }

    public function show($id)
    {
        $this->checkAdmin();
        $rsvp = Rsvp::with('invitation')->findOrFail($id);
        return view('admin.rsvps.show', compact('rsvp'));
    }

    public function destroy($id)
    {
        $this->checkAdmin();
        $rsvp = Rsvp::findOrFail($id);
        $name = $rsvp->guest_name;
        $rsvp->delete();

        WeddingHelper::logActivity('Hapus RSVP', "Admin menghapus data RSVP dari {$name}");

        return redirect()->route('admin.rsvps.index')->with('success', 'Data RSVP berhasil dihapus!');
    }
}
