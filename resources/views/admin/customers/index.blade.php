@extends('layouts.app')

@section('title', 'Kelola Customer - Admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Kelola Data Customer</h3>
        <button type="button" class="btn btn-dark fw-semibold" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-plus-lg me-1"
                viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                    d="M8 2a.5.5 0 0 1 .5.5v5h5a.5.5 0 0 1 0 1h-5v5a.5.5 0 0 1-1 0v-5h-5a.5.5 0 0 1 0-1h5v-5A.5.5 0 0 1 8 2" />
            </svg>
            Tambah Customer
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4 py-3">Nama</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Tanggal Bergabung</th>
                        <th class="pe-4 py-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="fw-bold">{{ $customer->name }}</div>
                            </td>
                            <td class="py-3 text-muted">{{ $customer->email }}</td>
                            <td class="py-3 text-muted">{{ $customer->created_at->format('d M Y H:i') }}</td>
                            <td class="pe-4 py-3 text-end">
                                <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold me-1"
                                    data-bs-toggle="modal" data-bs-target="#editModal{{ $customer->id }}">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger fw-semibold"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal{{ $customer->id }}">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                Belum ada data customer yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addCustomerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Tambah Customer Baru</h5>
                    <button type="button" class="btn-close" data-bs-close="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.customers.store') }}" method="POST">
                    @csrf
                    <div class="modal-body py-4">
                        <div class="mb-3">
                            <label for="add_name" class="form-label text-muted">Nama Lengkap</label>
                            <input type="text" class="form-control form-control-lg" id="add_name" name="name"
                                required placeholder="Masukkan nama">
                        </div>
                        <div class="mb-3">
                            <label for="add_email" class="form-label text-muted">Alamat Email</label>
                            <input type="email" class="form-control form-control-lg" id="add_email" name="email"
                                required placeholder="Masukkan email">
                        </div>
                        <div class="mb-0">
                            <label for="add_password" class="form-label text-muted">Password</label>
                            <input type="password" class="form-control form-control-lg" id="add_password" name="password"
                                required placeholder="Masukkan password">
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

    @foreach ($customers as $customer)
        <div class="modal fade" id="editModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Ubah Data Customer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-body py-4">
                            <div class="mb-3">
                                <label for="edit_name{{ $customer->id }}" class="form-label text-muted">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-lg"
                                    id="edit_name{{ $customer->id }}" name="name" value="{{ $customer->name }}"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_email{{ $customer->id }}" class="form-label text-muted">Alamat
                                    Email</label>
                                <input type="email" class="form-control form-control-lg"
                                    id="edit_email{{ $customer->id }}" name="email" value="{{ $customer->email }}"
                                    required>
                            </div>
                            <div class="mb-0">
                                <label for="edit_password{{ $customer->id }}" class="form-label text-muted">Password Baru
                                    (Opsional)</label>
                                <input type="password" class="form-control form-control-lg"
                                    id="edit_password{{ $customer->id }}" name="password"
                                    placeholder="Kosongkan jika tidak diubah">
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

        <div class="modal fade" id="deleteModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-sm">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Hapus Customer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body py-3">
                        <p class="text-muted mb-0">Apakah Anda yakin ingin menghapus data customer
                            <strong>{{ $customer->name }}</strong>?</p>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-secondary fw-semibold btn-sm"
                            data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST"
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
