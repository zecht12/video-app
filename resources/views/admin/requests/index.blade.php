@extends('layouts.app')

@section('title', 'Permintaan Akses - Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Kelola Permintaan Akses Video</h3>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4 py-3">Nama Customer</th>
                        <th class="py-3">Judul Video</th>
                        <th class="py-3">Waktu Request</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Berlaku Hingga</th>
                        <th class="pe-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-bold">{{ $request->user->name }}</div>
                                <small class="text-muted">{{ $request->user->email }}</small>
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold text-primary">{{ $request->video->title }}</span>
                            </td>
                            <td class="py-3 text-muted">{{ $request->created_at->format('d M Y H:i') }}</td>
                            <td class="py-3">
                                @if ($request->status === 'pending')
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu</span>
                                @elseif($request->status === 'approved')
                                    <span class="badge bg-success px-3 py-2 rounded-pill">Disetujui</span>
                                @else
                                    <span class="badge bg-danger px-3 py-2 rounded-pill">Ditolak</span>
                                @endif
                            </td>
                            <td class="py-3 text-muted">
                                @if ($request->expires_at)
                                    @if (now()->greaterThan($request->expires_at))
                                        <span class="text-danger fw-semibold">Kadaluarsa</span>
                                        <br>
                                        <small>({{ \Carbon\Carbon::parse($request->expires_at)->format('d M Y H:i') }})</small>
                                    @else
                                        <span class="text-success fw-semibold">Aktif</span>
                                        <br>
                                        <small>({{ \Carbon\Carbon::parse($request->expires_at)->format('d M Y H:i') }})</small>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td class="pe-4 py-3 text-end">
                                @if ($request->status === 'pending' || ($request->status === 'approved' && now()->greaterThan($request->expires_at)))
                                    <button type="button" class="btn btn-sm btn-success fw-semibold me-1"
                                        data-bs-toggle="modal" data-bs-target="#approveModal{{ $request->id }}">
                                        Setujui
                                    </button>

                                    @if ($request->status === 'pending')
                                        <form action="{{ route('admin.requests.reject', $request->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger fw-semibold">Tolak</button>
                                        </form>
                                    @endif
                                @else
                                    <span class="text-muted small">Tidak ada aksi</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Belum ada permintaan akses video.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($requests as $request)
        @if ($request->status === 'pending' || ($request->status === 'approved' && now()->greaterThan($request->expires_at)))
            <div class="modal fade" id="approveModal{{ $request->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content rounded-4 border-0 shadow">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold">Berikan Izin Akses</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.requests.approve', $request->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-body py-4">
                                <div class="alert alert-info mb-4 rounded-3 border-0">
                                    Memberikan akses kepada <strong>{{ $request->user->name }}</strong> untuk menonton
                                    video <strong>{{ $request->video->title }}</strong>.
                                </div>
                                <div class="mb-0">
                                    <label for="expires_at{{ $request->id }}"
                                        class="form-label text-muted fw-semibold">Batas Waktu Akses (Expired)</label>
                                    <input type="datetime-local" class="form-control form-control-lg"
                                        id="expires_at{{ $request->id }}" name="expires_at" required
                                        min="{{ now()->format('Y-m-d\TH:i') }}">
                                    <div class="form-text mt-2">Tentukan hingga kapan customer ini dapat memutar video.
                                        Waktu tidak boleh kurang dari waktu saat ini.</div>
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="button" class="btn btn-secondary fw-semibold"
                                    data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success fw-semibold">Setujui & Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection
