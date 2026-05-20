@extends('layouts.app')

@section('title', $video->title)

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">{{ $video->title }}</h3>
                    <div class="mb-3">
                        <span class="badge bg-secondary">{{ $video->category->name ?? 'Tanpa Kategori' }}</span>
                    </div>

                    @php
                        $hasAccess =
                            auth()->user()->role === 'admin' ||
                            ($userRequest &&
                                $userRequest->status === 'approved' &&
                                now()->lessThan($userRequest->expires_at));
                    @endphp

                    @if ($hasAccess)
                        <div class="ratio ratio-16x9 mb-4 bg-dark rounded-3 overflow-hidden">
                            <video controls class="w-100 h-100">
                                <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
                                Browser Anda tidak mendukung HTML5 video.
                            </video>
                        </div>

                        <div class="alert alert-info">
                            @if (auth()->user()->role === 'customer')
                                Akses menonton Anda berlaku hingga:
                                <strong>{{ \Carbon\Carbon::parse($userRequest->expires_at)->format('d M Y H:i') }}</strong>
                            @else
                                Anda menonton sebagai Admin.
                            @endif
                        </div>
                    @else
                        <div class="alert alert-danger text-center p-5 rounded-3 mb-4">
                            <h4 class="alert-heading fw-bold">Akses Ditolak / Kadaluarsa</h4>
                            <p>Anda tidak memiliki akses aktif untuk menonton video ini atau masa tayang telah berakhir.</p>
                            <hr>
                            <a href="{{ route('videos.index') }}" class="btn btn-danger fw-semibold">Kembali ke Katalog</a>
                        </div>
                    @endif

                    <h5 class="fw-bold mt-4">Deskripsi</h5>
                    <p class="text-muted" style="white-space: pre-line;">{{ $video->description ?: 'Tidak ada deskripsi.' }}
                    </p>
                </div>
            </div>

            <div class="mb-5">
                <a href="{{ route('videos.index') }}" class="btn btn-secondary fw-semibold">&larr; Kembali</a>
            </div>
        </div>
    </div>
@endsection
