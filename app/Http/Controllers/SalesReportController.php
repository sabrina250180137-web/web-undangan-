<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SalesReportController extends Controller
{
    private function checkAdmin()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Anda tidak memiliki akses ke halaman ini.'
        );
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $startDate = $request->input(
            'start_date',
            now()->startOfMonth()->format('Y-m-d')
        );

        $endDate = $request->input(
            'end_date',
            now()->format('Y-m-d')
        );

        $validated = validator([
            'start_date' => $startDate,
            'end_date' => $endDate,
        ], [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ])->validate();

        $start = Carbon::parse($validated['start_date'])->startOfDay();
        $end = Carbon::parse($validated['end_date'])->endOfDay();

        $paidSales = Sale::where('status', 'paid')
            ->whereBetween('paid_at', [$start, $end]);

        $totalRevenue = (clone $paidSales)->sum('total_amount');

        $totalTransactions = (clone $paidSales)->count();

        $totalProducts = (clone $paidSales)->sum('quantity');

        $averageTransaction = $totalTransactions > 0
            ? $totalRevenue / $totalTransactions
            : 0;

        $pendingTransactions = Sale::where('status', 'pending')
            ->count();

        $cancelledTransactions = Sale::where('status', 'cancelled')
            ->count();

        $sales = Sale::with('user')
            ->whereBetween('created_at', [$start, $end])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $dailySales = Sale::select(
                DB::raw('DATE(paid_at) as sale_date'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$start, $end])
            ->groupBy(DB::raw('DATE(paid_at)'))
            ->orderBy('sale_date')
            ->get();

        $chartLabels = $dailySales->map(function ($item) {
            return Carbon::parse($item->sale_date)->format('d M');
        });

        $chartValues = $dailySales->pluck('revenue');

        return view('admin.sales.index', compact(
            'startDate',
            'endDate',
            'totalRevenue',
            'totalTransactions',
            'totalProducts',
            'averageTransaction',
            'pendingTransactions',
            'cancelledTransactions',
            'sales',
            'chartLabels',
            'chartValues'
        ));
    }

    public function create()
    {
        $this->checkAdmin();

        $customers = User::where('role', 'customer')
            ->orderBy('name')
            ->get();

        return view('admin.sales.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1|max:10000',
            'unit_price' => 'required|integer|min:1',
            'status' => 'required|in:paid,pending,cancelled',
            'paid_at' => 'nullable|date',
            'notes' => 'nullable|string|max:2000',
        ]);

        if (
            $validated['status'] === 'paid' &&
            empty($validated['paid_at'])
        ) {
            $validated['paid_at'] = now();
        }

        if ($validated['status'] !== 'paid') {
            $validated['paid_at'] = null;
        }

        $validated['admin_id'] = auth()->id();
        $validated['invoice_number'] = 'OW-' .
            now()->format('YmdHis') . '-' .
            strtoupper(Str::random(5));

        $validated['total_amount'] =
            $validated['quantity'] * $validated['unit_price'];

        Sale::create($validated);

        return redirect()
            ->route('admin.sales.index')
            ->with('success', 'Data penjualan berhasil disimpan!');
    }

    public function destroy($id)
    {
        $this->checkAdmin();

        $sale = Sale::findOrFail($id);

        $sale->delete();

        return redirect()
            ->route('admin.sales.index')
            ->with('success', 'Data penjualan berhasil dihapus!');
    }
}
