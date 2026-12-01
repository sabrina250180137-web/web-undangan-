@extends('layouts.app')

@section('title', 'Galeri Foto — ' . $invitation->title)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="bg-[#1A3C34] text-[#FAF7F2] rounded-2xl p-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="font-serif-display text-2xl font-bold">Galeri Foto ({{ $galleries->count() }}/10)</h1>
            <p class="text-xs text-[#FAF7F2]/80 mt-1">Maksimal 10 foto per undangan (JPG/PNG/WEBP, maks 2MB per foto).</p>
        </div>
        <a href="{{ route('customer.invitations.edit', $invitation->id) }}" class="px-4 py-2 rounded-xl bg-white/15 text-xs font-semibold text-[#FAF7F2]">← Kembali ke Edit</a>
    </div>

    <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-6 shadow-sm">
        <form action="{{ route('customer.invitations.gallery.store', $invitation->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-semibold mb-1">Pilih Foto (Bisa lebih dari satu)</label>
                <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple required class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Caption (Opsional)</label>
                <input type="text" name="caption" placeholder="Momen bahagia kami" class="w-full px-3 py-2 rounded-xl border border-[#E6DEC8] bg-[#FAF7F2] text-sm">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1A3C34] hover:bg-[#122B25] text-[#FAF7F2] text-xs font-semibold">Upload Foto</button>
        </form>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
        @forelse($galleries as $gallery)
            <div class="bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl overflow-hidden shadow-sm">
                <img src="{{ \App\Support\WeddingHelper::mediaUrl($gallery->image_path, 'images/gallery-1.svg') }}" loading="lazy" alt="Galeri" class="w-full h-44 object-cover">
                <div class="p-3 flex items-center justify-between gap-2">
                    <span class="text-xs text-[#5A6963] truncate">{{ $gallery->caption ?: 'Momen' }}</span>
                    <form action="{{ route('customer.invitations.gallery.destroy', [$invitation->id, $gallery->id]) }}" method="POST"
                          class="js-confirm-delete" data-confirm="Yakin ingin menghapus foto ini?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-red-50 text-red-700 text-[11px] font-semibold">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-[#FFFDF9] border border-[#E6DEC8] rounded-2xl p-8 text-center text-sm text-[#5A6963]">Belum ada foto di galeri.</div>
        @endforelse
    </div>
</div>
@endsection
