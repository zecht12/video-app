@extends('layouts.app')

@section('title', 'Kelola Kategori - Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Kelola Data Kategori</h3>
        <button type="button" class="btn btn-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-plus-lg me-1"
                viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                    d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2" />
            </svg>
            Tambah Kategori
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4 py-3">Nama Kategori</th>
                        <th class="py-3">Jumlah Video</th>
                        <th class="pe-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-bold">{{ $category->name }}</div>
                            </td>
                            <td class="py-3 text-muted">
                                <span class="badge bg-secondary">{{ $category->videos()->count() }} Video</span>
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold me-1"
                                    data-bs-toggle="modal" data-bs-target="#editModal{{ $category->id }}">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger fw-semibold"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal{{ $category->id }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                Belum ada data kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Kategori Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="mb-0">
                            <label for="add_name" class="form-label text-muted">Nama Kategori</label>
                            <input type="text" class="form-control form-control-lg" id="add_name" name="name"
                                required placeholder="Contoh: Tutorial, Hiburan">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark fw-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($categories as $category)
        <div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Ubah Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body py-4">
                            <div class="mb-0">
                                <label for="edit_name{{ $category->id }}" class="form-label text-muted">Nama
                                    Kategori</label>
                                <input type="text" class="form-control form-control-lg" id="edit_name{{ $category->id }}"
                                    name="name" value="{{ $category->name }}" required>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-secondary fw-semibold"
                                data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-dark fw-semibold">Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="deleteModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Hapus Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <p class="text-muted mb-0">Yakin ingin menghapus kategori <strong>{{ $category->name }}</strong>?
                            Menghapus kategori akan menghapus semua video di dalamnya.</p>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary fw-semibold btn-sm"
                            data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST"
                            class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger fw-semibold btn-sm">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection
