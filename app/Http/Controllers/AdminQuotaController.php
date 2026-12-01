<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\QuotaHistory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminQuotaController extends Controller
{
    private function checkAdmin(): void
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $search = trim((string) $request->query('search', ''));

        $customers = User::where('role', 'customer')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($s) use ($search) {
                    $s->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->withCount('invitations')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $histories = QuotaHistory::with(['user', 'admin'])
            ->latest()
            ->paginate(12, ['*'], 'history_page');

        return view('admin.quotas.index', compact(
            'customers',
            'histories',
            'search'
        ));
    }

    public function update(Request $request, int $id)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'action' => 'required|in:add,subtract,set',
            'amount' => 'required|integer|min:0|max:100000',
            'description' => 'nullable|string|max:255',
        ]);

        $customer = User::where('role', 'customer')
            ->findOrFail($id);

        DB::transaction(function () use ($customer, $data) {

            $customer = User::whereKey($customer->id)
                ->lockForUpdate()
                ->firstOrFail();

            $before = (int) $customer->quota;

            $after = match ($data['action']) {
                'add' => $before + (int) $data['amount'],
                'subtract' => max(
                    0,
                    $before - (int) $data['amount']
                ),
                'set' => (int) $data['amount'],
            };

            $customer->update([
                'quota' => $after
            ]);

            QuotaHistory::create([
                'user_id' => $customer->id,
                'amount' => $after - $before,
                'type' => $data['action'] === 'add'
                    ? 'addition'
                    : ($data['action'] === 'subtract'
                        ? 'usage'
                        : 'adjustment'),
                'quota_before' => $before,
                'quota_after' => $after,
                'description' => $data['description']
                    ?: 'Perubahan kuota oleh admin',
                'admin_id' => auth()->id(),
            ]);

            ActivityLog::create([
                'user_id' => auth()->id(),
                'activity' => 'Kelola kuota',
                'description' => "Kuota {$customer->name}: {$before} menjadi {$after}",
                'ip_address' => request()->ip(),
                'user_agent' => substr(
                    (string) request()->userAgent(),
                    0,
                    1000
                ),
            ]);
        });

        return back()->with(
            'success',
            'Kuota customer berhasil diperbarui.'
        );
    }
}
