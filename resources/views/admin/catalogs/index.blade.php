@extends('layouts.app')

@section('title', 'Manajemen Katalog — Admin')
@section('page_title', 'Manajemen Katalog Publik')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Katalog Undangan Publik</h2>
            <p class="text-xs text-[#5A6963] mt-1">Kelola item katalog yang tampil di halaman beranda publik.</p>
        </div>
        <a href="{{ route('admin.catalogs.create') }}" class="px-5 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition text-center">
            + Tambah Katalog
        </a>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul atau slug katalog..."
                   class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Cari</button>
            <a href="{{ route('admin.catalogs.index') }}" class="px-4 py-2 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[750px] text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] text-xs uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">Katalog</th>
                        <th class="py-3 px-3">Template Terhubung</th>
                        <th class="py-3 px-3">Urutan</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($catalogs as $catalog)
                        <tr>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-[#182621]">{{ $catalog->title }}</div>
                                <div class="text-xs text-[#5A6963]"><code>{{ $catalog->slug }}</code></div>
                            </td>
                            <td class="py-3 px-3 text-xs">{{ $catalog->template?->name ?? 'Tidak terhubung' }}</td>
                            <td class="py-3 px-3 text-xs">{{ $catalog->sort_order }}</td>
                            <td class="py-3 px-3">
                                <form method="POST" action="{{ route('admin.catalogs.toggle', $catalog->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $catalog->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-700' }}">
                                        {{ $catalog->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap gap-1.5">
                                    <a href="{{ route('admin.catalogs.edit', $catalog->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Edit</a>
                                    <form method="POST" action="{{ route('admin.catalogs.destroy', $catalog->id) }}"
                                          class="js-confirm-delete inline" data-confirm="Yakin ingin menghapus katalog {{ $catalog->title }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-8 text-center text-sm text-[#5A6963]">Belum ada item katalog.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $catalogs->links() }}</div>
    </div>
</div>
@endsection
