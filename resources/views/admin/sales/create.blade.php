@extends('layouts.app')

@section('title', 'Tambah Penjualan — Admin')
@section('page_title', 'Catat Transaksi Penjualan')

@section('content')
<div class="max-w-2xl mx-auto bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
    <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Catat Penjualan Baru</h2>

    @if($errors->any())
        <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.sales.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold mb-1">Pilih Customer (Opsional)</label>
            <select name="user_id" id="saleCustomerSelect" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                <option value="">-- Pilih Customer --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" data-name="{{ $customer->name }}" data-email="{{ $customer->email }}">
                        {{ $customer->name }} ({{ $customer->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Nama Customer *</label>
                <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Email Customer</label>
                <input type="email" name="customer_email" value="{{ old('customer_email') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold mb-1">Nama Produk / Paket *</label>
            <input type="text" name="product_name" value="{{ old('product_name') }}" required placeholder="Paket Kuota 1 Undangan" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold mb-1">Jumlah *</label>
                <input type="number" name="quantity" min="1" value="{{ old('quantity', 1) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Harga Satuan (Rp) *</label>
                <input type="number" name="unit_price" min="1" value="{{ old('unit_price') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Status *</label>
                <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
                    <option value="paid">Sudah Dibayar</option>
                    <option value="pending">Menunggu Pembayaran</option>
                    <option value="cancelled">Dibatalkan</option>
                </select>
            </div>
        </div>

        <div class="flex justify-between pt-2">
            <a href="{{ route('admin.sales.index') }}" class="px-4 py-2.5 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Kembali</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Simpan Penjualan</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.getElementById('saleCustomerSelect')?.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (this.value) {
            document.querySelector('[name="customer_name"]').value = opt.dataset.name || '';
            document.querySelector('[name="customer_email"]').value = opt.dataset.email || '';
        }
    });
</script>
@endpush
@endsection
