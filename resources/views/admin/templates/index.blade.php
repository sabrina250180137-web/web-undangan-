@extends('layouts.app')

@section('title', 'Manajemen Template — Admin')
@section('page_title', 'Manajemen Template')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-serif-display text-2xl font-bold text-[#1A3C34]">Daftar Template Undangan</h2>
            <p class="text-xs text-[#5A6963] mt-1">Kelola template adat Nusantara (Minang, Jawa, Palembang), link demo, serta kustomisasi warna &amp; font.</p>
        </div>
        <a href="{{ route('admin.templates.create') }}" class="px-5 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold transition text-center">
            + Tambah Template
        </a>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm space-y-4">
        <form action="{{ route('admin.templates.index') }}" method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau slug template..."
                   class="flex-1 min-w-[200px] px-3.5 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-xs">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Cari</button>
            <a href="{{ route('admin.templates.index') }}" class="px-4 py-2 rounded-xl border border-[#E6DEC8] text-xs font-semibold text-[#5A6963]">Reset</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[820px] text-sm">
                <thead>
                    <tr class="bg-[#FAF7F2] text-xs uppercase text-[#5A6963] border-b border-[#E6DEC8]">
                        <th class="py-3 px-3">No</th>
                        <th class="py-3 px-3">Thumbnail</th>
                        <th class="py-3 px-3">Template</th>
                        <th class="py-3 px-3">Warna &amp; Font</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E6DEC8]">
                    @forelse($templates as $template)
                        @php
                            $thumbUrl = \App\Support\WeddingHelper::mediaUrl($template->thumbnail, 'images/default-cover.svg');
                            $demoUrl = $template->demo_url ?: route('templates.demo', $template->slug);
                        @endphp
                        <tr>
                            <td class="py-3 px-3 text-xs text-[#5A6963]">{{ $templates->firstItem() + $loop->index }}</td>
                            <td class="py-3 px-3">
                                <img src="{{ $thumbUrl }}" alt="{{ $template->name }}" class="w-20 h-14 object-cover rounded-lg border border-[#E6DEC8]">
                            </td>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-[#182621]">{{ $template->name }}</div>
                                <div class="text-xs text-[#5A6963]"><code>{{ $template->slug }}</code> · Urutan #{{ $template->sort_order }}</div>
                            </td>
                            <td class="py-3 px-3 text-xs">
                                <div class="flex items-center gap-1.5 mb-1">
                                    <span class="w-4 h-4 rounded-full border border-black/15 inline-block" style="background:{{ $template->primary_color }}"></span>
                                    <span class="w-4 h-4 rounded-full border border-black/15 inline-block" style="background:{{ $template->secondary_color }}"></span>
                                    <span class="text-[#5A6963]">{{ $template->heading_font }}</span>
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <form method="POST" action="{{ route('admin.templates.toggle', $template->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $template->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-700' }}">
                                        {{ $template->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex flex-wrap gap-1.5">
                                    <a href="{{ $demoUrl }}" target="_blank" class="px-2.5 py-1.5 rounded-lg border border-[#E6DEC8] text-xs font-semibold text-[#1A3C34]">Demo</a>
                                    <a href="{{ route('admin.templates.edit', $template->id) }}" class="px-2.5 py-1.5 rounded-lg bg-[#1A3C34] text-[#FAF7F2] text-xs font-semibold">Edit / Kustom</a>
                                    <form method="POST" action="{{ route('admin.templates.destroy', $template->id) }}"
                                          class="js-confirm-delete inline" data-confirm="Yakin ingin menghapus template {{ $template->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-sm text-[#5A6963]">Belum ada template.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $templates->links() }}</div>
    </div>
</div>
@endsection
