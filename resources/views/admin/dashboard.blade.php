@extends('layouts.app')

@section('title', 'Dashboard Admin - VidApp Mediatama')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4 bg-dark text-white p-4 mb-4">
                <h4 class="fw-bold mb-1">Selamat Datang, {{ auth()->user()->name }}!</h4>
                <p class="text-white-50 mb-0">Melalui panel ini, Anda dapat mengelola customer, video, serta memberikan izin
                    akses menonton dengan batas waktu.</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 me-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                            class="bi bi-people-fill" viewBox="0 0 16 16">
                            <path
                                d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 12.5c0-.132.09-.256.224-.376A7.8 7.8 0 0 1 1 13c0 1 1 1 1 1h4.216zM5 12.5a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0M1 5.5a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5m0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5" />
                        </svg>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Customer</h6>
                        <h3 class="fw-bold mb-0">{{ \App\Models\User::where('role', 'customer')->count() }}</h3>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-3 px-4 rounded-bottom-4">
                    <a href="{{ route('admin.customers.index') }}"
                        class="text-decoration-none text-primary fw-semibold small">Kelola Customer &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 me-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                            class="bi bi-play-btn-fill" viewBox="0 0 16 16">
                            <path
                                d="M0 12V4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2m6.79-6.907A.5.5 0 0 0 6 5.5v5a.5.5 0 0 0 .79.407l3.5-2.5a.5.5 0 0 0 0-.814z" />
                        </svg>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Total Video</h6>
                        <h3 class="fw-bold mb-0">{{ \App\Models\Video::count() }}</h3>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-3 px-4 rounded-bottom-4">
                    <a href="{{ route('videos.index') }}" class="text-decoration-none text-success fw-semibold small">Kelola
                        Video &rarr;</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 me-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                            class="bi bi-clock-history" viewBox="0 0 16 16">
                            <path
                                d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022zm2.004.45a7 7 0 0 0-.985-.299l.219-.976c.383.086.76.2 1.126.342zm1.37.71a7 7 0 0 0-.439-.27l.493-.87a8 8 0 0 1 .979.654l-.615.789a7 7 0 0 0-.418-.302zm1.834 1.79a7 7 0 0 0-.653-.796l.724-.69c.27.285.52.59.747.91l-.818.576zm.744 2.118a7 7 0 0 0-.23-.434l.871-.492c.117.207.224.421.32.641zM16 8c0 .38-.027.757-.08 1.132l-.988-.139A7 7 0 1 0 8 15v1a8 8 0 1 1 8-8m-4.545 4.545-.707-.707a7 7 0 0 0 1.258-1.258l.707.707a8 8 0 0 1-1.258 1.258M1.019 7.515A7 7 0 0 0 1 8h1a6 6 0 1 1 6 6v1a7 7 0 0 0-1.019-.015l-.452-.986c.383-.086.76-.2 1.126-.342zm-.45 2.004c.086-.383.2-.76.342-1.126l-.976-.219c-.163.366-.277.743-.342 1.126zm-.71 1.37c.2-.366.418-.732.654-.979l-.789-.615c-.27.285-.52.59-.747.91zm-.79 1.834c.285-.27.59-.52.91-.747l-.576-.818a8 8 0 0 0-.796.653zm-2.118-.744c.207-.117.421-.224.641-.32l.492.871c-.23.09-.434.201-.641.32zm-.64-2.118a8 8 0 0 1-.022-.589h1a7 7 0 0 0 .015 1.019z" />
                            <path
                                d="M8.5 4.466V1.75a1.75 1.75 0 1 0-3.5 0v2.716A5 5 0 1 0 8.5 4.466M5.5 1.75a.75.75 0 1 1 1.5 0V4h-1.5zM8 12a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                        </svg>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1">Permintaan Pending</h6>
                        <h3 class="fw-bold mb-0">{{ \App\Models\VideoRequest::where('status', 'pending')->count() }}</h3>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-3 px-4 rounded-bottom-4">
                    <a href="{{ route('admin.requests.index') }}"
                        class="text-decoration-none text-warning fw-semibold small">Proses Izin Akses &rarr;</a>
                </div>
            </div>
        </div>
    </div>
@endsection
