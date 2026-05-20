@extends('layouts.app')

@section('title', 'Kelola Video - Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Kelola Data Video</h3>
        <button type="button" class="btn btn-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#addVideoModal">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor"
                class="bi bi-cloud-arrow-up-fill me-1" viewBox="0 0 16 16">
                <path
                    d="M8 2a5.53 5.53 0 0 0-3.594 1.342c-.766.66-1.321 1.52-1.464 2.383C1.266 6.095 0 7.555 0 9.318 0 11.366 1.708 13 3.781 13h8.906C14.502 13 16 11.57 16 9.773c0-1.636-1.242-2.969-2.834-3.194C12.923 3.999 10.69 2 8 2m2.354 5.146a.5.5 0 0 1-.708.708L8.5 6.707V10.5a.5.5 0 0 1-1 0V6.707L6.354 7.854a.5.5 0 1 1-.708-.708l2-2a.5.5 0 0 1 .708 0z" />
            </svg>
            Tambah Video
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4 py-3">Judul Video</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Deskripsi Singkat</th>
                        <th class="py-3">Waktu Upload</th>
                        <th class="pe-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videos as $video)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-bold">{{ $video->title }}</div>
                            </td>
                            <td class="py-3">
                                <span class="badge bg-secondary">{{ $video->category->name ?? 'Tanpa Kategori' }}</span>
                            </td>
                            <td class="py-3 text-muted"
                                style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                {{ $video->description ?: '-' }}
                            </td>
                            <td class="py-3 text-muted">{{ $video->created_at->format('d M Y H:i') }}</td>
                            <td class="pe-4 py-3 text-end">
                                <a href="{{ route('videos.show', $video->id) }}"
                                    class="btn btn-sm btn-outline-primary fw-semibold me-1" target="_blank">
                                    Cek
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold me-1"
                                    data-bs-toggle="modal" data-bs-target="#editModal{{ $video->id }}">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger fw-semibold"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal{{ $video->id }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Belum ada data video yang diunggah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addVideoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Unggah Video Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="add_title" class="form-label text-muted">Judul Video</label>
                                <input type="text" class="form-control form-control-lg" id="add_title" name="title"
                                    required placeholder="Masukkan judul video">
                            </div>
                            <div class="col-md-6">
                                <label for="add_category" class="form-label text-muted">Kategori</label>
                                <select class="form-select form-select-lg" id="add_category" name="category_id" required>
                                    <option value="" selected disabled>Pilih kategori...</option>
                                    @foreach (\App\Models\Category::all() as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="add_description" class="form-label text-muted">Deskripsi Video</label>
                                <textarea class="form-control form-control-lg" id="add_description" name="description" rows="3"
                                    placeholder="Tambahkan deskripsi singkat..."></textarea>
                            </div>
                            <div class="col-12">
                                <label for="add_file" class="form-label text-muted">File Video</label>
                                <input type="file" class="form-control form-control-lg" id="add_file" name="video_file"
                                    required accept="video/mp4,video/x-m4v,video/*">
                                <div class="form-text">Format yang didukung: MP4, MKV, AVI. Ukuran maksimal: 50MB.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark fw-semibold">Unggah Video</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($videos as $video)
        <div class="modal fade" id="editModal{{ $video->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Ubah Data Video</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.videos.update', $video->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body py-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="edit_title{{ $video->id }}" class="form-label text-muted">Judul
                                        Video</label>
                                    <input type="text" class="form-control form-control-lg"
                                        id="edit_title{{ $video->id }}" name="title" value="{{ $video->title }}"
                                        required>
                                </div>
                                <div class="col-md-6">
                                    <label for="edit_category{{ $video->id }}"
                                        class="form-label text-muted">Kategori</label>
                                    <select class="form-select form-select-lg" id="edit_category{{ $video->id }}"
                                        name="category_id" required>
                                        @foreach (\App\Models\Category::all() as $category)
                                            <option value="{{ $category->id }}"
                                                {{ $video->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="edit_description{{ $video->id }}"
                                        class="form-label text-muted">Deskripsi Video</label>
                                    <textarea class="form-control form-control-lg" id="edit_description{{ $video->id }}" name="description"
                                        rows="3">{{ $video->description }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label for="edit_file{{ $video->id }}" class="form-label text-muted">Ganti File
                                        Video (Opsional)</label>
                                    <input type="file" class="form-control form-control-lg"
                                        id="edit_file{{ $video->id }}" name="video_file"
                                        accept="video/mp4,video/x-m4v,video/*">
                                    <div class="form-text">Biarkan kosong jika tidak ingin mengubah file video saat ini.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-secondary fw-semibold"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-dark fw-semibold">Simpan Perubahan</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteModal{{ $video->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Hapus Video</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <p class="text-muted mb-0">Apakah Anda yakin ingin menghapus video
                            <strong>{{ $video->title }}</strong> secara permanen?</p>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary fw-semibold btn-sm"
                            data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('admin.videos.destroy', $video->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger fw-semibold btn-sm">Hapus Permanen</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection
