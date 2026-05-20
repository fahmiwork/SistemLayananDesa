@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4 rounded-3 d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>
                <strong>Sukses!</strong> {{ session('success') }}
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mb-4 text-start">
        <div class="col-12">
            <h3 class="fw-bold text-dark mb-1">
                <i class="bi bi-folder-check text-primary me-2"></i>Master Form File Persyaratan
            </h3>
            <p class="text-muted mb-0">Kelola komponen berkas persyaratan tunggal sebelum diikatkan ke dalam pilihan jenis master layanan utama.</p>
        </div>
    </div>

    <div class="row g-4 text-start">
        
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0 rounded-3 bg-white sticky-lg-top" style="top: 1.5rem; z-index: 4;">
                <div class="card-header bg-dark text-white fw-bold py-3 border-0 rounded-top-3" style="background-color: #0f172a !important;">
                    <i class="bi bi-plus-circle-fill text-warning me-2"></i>Tambah Form File Baru
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.requirements.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark text-opacity-75 fs-7 mb-2">Nama Persyaratan File</label>
                            <input type="text" name="name" class="form-control border-2 py-2 rounded-3" placeholder="Contoh: KTP, KK, Ijazah Terakhir" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark text-opacity-75 fs-7 mb-1">Ekstensi yang Diizinkan</label>
                            <input type="text" name="allowed_extensions" class="form-control border-2 py-2 font-monospace rounded-3" value="pdf,jpg,jpeg,png" required>
                            <small class="text-muted fs-7.5 d-block mt-1">
                                <i class="bi bi-info-circle me-1"></i>Gunakan huruf kecil, pisahkan dengan koma.
                            </small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark text-opacity-75 fs-7 mb-2">Ukuran Maksimal (KB)</label>
                            <div class="input-group">
                                <input type="number" name="max_size_kb" class="form-control border-2 py-2 rounded-start-3" value="2048" required>
                                <span class="input-group-text bg-light border-2 border-start-0 fw-bold font-monospace text-secondary rounded-end-3">KB</span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-bold py-2.5 rounded-3 d-flex align-items-center justify-content-center gap-2 shadow-sm">
                            <i class="bi bi-save-fill"></i> Simpan Form Syarat
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 rounded-3 bg-white overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom border-light">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-list-stars text-primary"></i> Master List Form File Berkas
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-dark">
                                <tr>
                                    <th class="ps-4 py-3 text-uppercase fs-7.5 fw-bold text-secondary" style="width: 80px;">ID</th>
                                    <th class="py-3 text-uppercase fs-7.5 fw-bold text-secondary">Nama Syarat File</th>
                                    <th class="py-3 text-uppercase fs-7.5 fw-bold text-secondary">Ekstensi</th>
                                    <th class="py-3 text-uppercase fs-7.5 fw-bold text-secondary">Max Size</th>
                                    <th class="text-center pe-4 py-3 text-uppercase fs-7.5 fw-bold text-secondary" style="width: 140px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requirements as $req)
                                <tr>
                                    <td class="ps-4 font-monospace fw-bold text-secondary">#{{ $req->id }}</td>
                                    <td>
                                        <span class="fw-bold text-dark fs-6 d-block text-capitalize">{{ $req->name }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 font-monospace px-2.5 py-1.5 fs-7 rounded">
                                            {{ strtoupper($req->allowed_extensions) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1 fs-7 rounded fw-semibold">
                                            <i class="bi bi-hdd-fill me-1"></i>{{ number_format($req->max_size_kb / 1024, 1) }} MB
                                        </span>
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-inline-flex align-items-center gap-1.5 p-1 bg-light rounded-2 border border-secondary border-opacity-10">
                                            
                                            <button type="button" class="btn btn-sm btn-white text-warning border-0 rounded-2 px-2.5 py-1.5 shadow-xs hover-bg-warning-subtle" data-bs-toggle="modal" data-bs-target="#editModal-{{ $req->id }}" title="Edit">
                                                <i class="bi bi-pencil-fill"></i>
                                            </button>

                                            <form action="{{ route('admin.requirements.destroy', $req->id) }}" method="POST" class="d-inline m-0 p-0" onsubmit="return confirm('Hapus form file ini? Layanan yang terikat dengan berkas ini akan ikut terpengaruh.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-white text-danger border-0 rounded-2 px-2.5 py-1.5 shadow-xs hover-bg-danger-subtle" title="Hapus">
                                                    <i class="bi bi-trash-fill"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="editModal-{{ $req->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered text-start">
                                        <div class="modal-content border-0 shadow-lg rounded-3">
                                            <div class="modal-header bg-dark text-white py-3 border-0" style="background-color: #0f172a !important;">
                                                <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
                                                    <i class="bi bi-pencil-square text-warning"></i> Edit Form File Persyaratan
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('admin.requirements.update', $req->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body p-4">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold text-dark text-opacity-75 fs-7 mb-2">Nama Persyaratan File</label>
                                                        <input type="text" name="name" class="form-control border-2 py-2 rounded-3" value="{{ $req->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold text-dark text-opacity-75 fs-7 mb-2">Ekstensi yang Diizinkan</label>
                                                        <input type="text" name="allowed_extensions" class="form-control border-2 py-2 font-monospace rounded-3" value="{{ $req->allowed_extensions }}" required>
                                                    </div>
                                                    <div class="mb-2">
                                                        <label class="form-label fw-semibold text-dark text-opacity-75 fs-7 mb-2">Ukuran Maksimal (KB)</label>
                                                        <div class="input-group">
                                                            <input type="number" name="max_size_kb" class="form-control border-2 py-2 rounded-start-3" value="{{ $req->max_size_kb }}" required>
                                                            <span class="input-group-text bg-light border-2 border-start-0 fw-bold font-monospace text-secondary rounded-end-3">KB</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light border-0 py-3">
                                                    <button type="button" class="btn btn-secondary px-3 py-2 fw-bold rounded-3" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary px-3 py-2 fw-bold rounded-3 shadow-sm">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted bg-light">
                                        <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary text-opacity-50"></i>
                                        <span class="fw-semibold">Belum ada komponen form file berkas terdaftar.</span>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection