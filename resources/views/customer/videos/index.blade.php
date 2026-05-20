@extends('layouts.app')

@section('title', 'Katalog Video')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Katalog Video</h3>
    </div>

    <div class="row g-4">
        @forelse($videos as $video)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <div class="mb-2">
                            <span class="badge bg-secondary">{{ $video->category->name ?? 'Tanpa Kategori' }}</span>
                        </div>
                        <h5 class="card-title fw-bold">{{ $video->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($video->description, 100) }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-4 px-3">
                        @php
                            $activeRequest = $video
                                ->requests()
                                ->where('user_id', auth()->id())
                                ->latest()
                                ->first();
                        @endphp

                        @if ($activeRequest && $activeRequest->status === 'pending')
                            <button class="btn btn-warning w-100 fw-semibold" disabled>Menunggu Persetujuan</button>
                        @elseif($activeRequest && $activeRequest->status === 'approved' && now()->lessThan($activeRequest->expires_at))
                            <a href="{{ route('videos.show', $video->id) }}"
                                class="btn btn-success w-100 fw-semibold">Tonton Video</a>
                        @else
                            <form action="{{ route('video-requests.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="video_id" value="{{ $video->id }}">
                                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                                    {{ $activeRequest ? 'Request Ulang Akses' : 'Request Akses Menonton' }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <h5 class="text-muted">Belum ada video yang tersedia di katalog.</h5>
            </div>
        @endforelse
    </div>
@endsection
