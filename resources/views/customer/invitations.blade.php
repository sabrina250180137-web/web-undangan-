@extends('layouts.app')

@section('title', 'Undangan Saya')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Undangan Saya</h3>
            <p class="text-muted">
                Kelola semua undangan pernikahan Anda.
            </p>
        </div>

        <a href="{{ route('customer.templates') }}"
           class="btn btn-primary">
            + Buat Undangan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($invitations->count() > 0)

        <div class="row g-4">

            @foreach($invitations as $invitation)

                <div class="col-md-6 col-lg-4">

                    <div class="card border-0 shadow-sm h-100">

                        @if($invitation->thumbnail_path)
                            <img
                                src="{{ asset('storage/' . $invitation->thumbnail_path) }}"
                                class="card-img-top"
                                style="height:210px; object-fit:cover;"
                                alt="Thumbnail Undangan">
                        @elseif($invitation->template && $invitation->template->thumbnail)
                            <img
                                src="{{ asset('storage/' . $invitation->template->thumbnail) }}"
                                class="card-img-top"
                                style="height:210px; object-fit:cover;"
                                alt="Template Undangan">
                        @else
                            <div class="bg-light d-flex justify-content-center align-items-center"
                                 style="height:210px;">
                                <span class="text-muted">Wedding Invitation</span>
                            </div>
                        @endif

                        <div class="card-body">

                            <h5 class="fw-bold">
                                {{ $invitation->title }}
                            </h5>

                            <p class="text-muted mb-2">
                                {{ $invitation->bride_name }}
                                &
                                {{ $invitation->groom_name }}
                            </p>

                            <p class="small text-muted">
                                Template:
                                {{ $invitation->template->name ?? '-' }}
                            </p>

                            @if($invitation->status == 'published')
                                <span class="badge bg-success">
                                    Published
                                </span>
                            @elseif($invitation->status == 'expired')
                                <span class="badge bg-danger">
                                    Expired
                                </span>
                            @else
                                <span class="badge bg-warning text-dark">
                                    Draft
                                </span>
                            @endif

                            <hr>

                            <div class="d-flex flex-wrap gap-2">

                                <a href="{{ route('customer.invitations.detail', $invitation->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Detail
                                </a>

                                <a href="{{ route('customer.invitations.edit', $invitation->id) }}"
                                   class="btn btn-sm btn-outline-warning">
                                    Edit
                                </a>

                                <form action="{{ route('customer.invitations.destroy', $invitation->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus undangan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                            @if($invitation->status == 'published')
                                <a href="{{ route('invitations.show', $invitation->slug) }}"
                                   target="_blank"
                                   class="btn btn-primary btn-sm w-100 mt-3">
                                    Lihat Undangan
                                </a>
                            @endif

                        </div>

                    </div>

                </div>

            @endforeach

        </div>

        <div class="mt-4">
            {{ $invitations->links() }}
        </div>

    @else

        <div class="card border-0 shadow-sm p-5 text-center">

            <h4>Belum Ada Undangan</h4>

            <p class="text-muted">
                Anda belum memiliki undangan pernikahan.
            </p>

            <div>
                <a href="{{ route('customer.templates') }}"
                   class="btn btn-primary">
                    Pilih Template
                </a>
            </div>

        </div>

    @endif

</div>

@endsection
