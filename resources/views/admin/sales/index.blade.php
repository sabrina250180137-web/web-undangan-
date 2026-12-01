@extends('layouts.app')

@section('title', 'Laporan Penjualan — Admin')
@section('page_title', 'Laporan Penjualan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Laporan Hasil Penjualan</h2>
            <p class="text-xs text-[#5A6963] mt-1">Ringkasan transaksi pembelian kuota dan paket undangan.</p>
        </div>
        <a href="{{ route('admin.sales.create') }}" class="px-5 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold text-center">
            + Catat Penjualan
        </a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-5 shadow-sm">
            <span class="text-xs text-[#5A6963]">Total Pendapatan</span>
            <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-5 shadow-sm">
            <span class="text-xs text-[#5A6963]">Transaksi Lunas</span>
            <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">{{ number_format($totalTransactions) }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-5 shadow-sm">
            <span class="text-xs text-[#5A6963]">Produk Terjual</span>
            <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">{{ number_format($totalProducts) }}</div>
        </div>
        <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-5 shadow-sm">
            <span class="text-xs text-[#5A6963]">Rata-rata Transaksi</span>
            <div class="font-serif-display text-2xl font-bold text-[#1A3C34] mt-1">Rp {{ number_format($averageTransaction, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <form action="{{ route('admin.sales.index') }}" method="GET" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-[11px] font-semibold text-[#5A6963] mb-1">Mulai</label>
                <input type="date" name="start_date" value="{{ $startDate }}" required class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#5A6963] mb-1">Akhir</label>
                <input type="date" name="end_date" value="{{ $endDate }}" required class="px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Tampilkan</button>
            <a href="{{ route('admin.sales.index') }}" class="px-4 py-2 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[780px] text-xs">
                <thead>
                    <tr class="bg-[#FAF7F2] uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">Invoice</th>
                        <th class="py-3 px-3">Customer</th>
                        <th class="py-3 px-3">Produk</th>
                        <th class="py-3 px-3">Qty</th>
                        <th class="py-3 px-3">Total</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($sales as $sale)
                        <tr>
                            <td class="py-2.5 px-3 font-semibold">{{ $sale->invoice_number }}</td>
                            <td class="py-2.5 px-3">{{ $sale->customer_name }} <span class="block text-[#5A6963]">{{ $sale->customer_email }}</span></td>
                            <td class="py-2.5 px-3">{{ $sale->product_name }}</td>
                            <td class="py-2.5 px-3">{{ $sale->quantity }}</td>
                            <td class="py-2.5 px-3 font-semibold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                            <td class="py-2.5 px-3">
                                <span class="px-2 py-0.5 rounded-full font-semibold {{ $sale->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($sale->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                    {{ ucfirst($sale->status) }}
                                </span>
                            </td>
                            <td class="py-2.5 px-3">
                                <form action="{{ route('admin.sales.destroy', $sale->id) }}" method="POST"
                                      class="js-confirm-delete inline" data-confirm="Hapus transaksi {{ $sale->invoice_number }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-[#5A6963]">Belum ada data penjualan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $sales->links() }}</div>
    </div>
</div>
@endsection
