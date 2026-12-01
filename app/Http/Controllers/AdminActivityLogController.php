<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class AdminActivityLogController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );

        $search = trim((string) $request->query('search', ''));
        $userId = $request->query('user_id', '');
        $activityType = trim((string) $request->query('activity', ''));
        $startDate = (string) $request->query('start_date', '');
        $endDate = (string) $request->query('end_date', '');

        $activities = ActivityLog::with('user')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($s) use ($search) {
                    $s->where('activity', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($userId !== '', fn ($q) => $q->where('user_id', $userId))
            ->when($activityType !== '', fn ($q) => $q->where('activity', $activityType))
            ->when($startDate !== '', fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate !== '', fn ($q) => $q->whereDate('created_at', '<=', $endDate))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name']);
        $activityTypes = ActivityLog::select('activity')->distinct()->orderBy('activity')->pluck('activity');

        return view('admin.activities.index', compact(
            'activities',
            'users',
            'activityTypes',
            'search',
            'userId',
            'activityType',
            'startDate',
            'endDate'
        ));
    }
}
