@extends('layouts.app')

@section('content')
<div class="card shadow-sm max-w-lg mx-auto">
    <div class="card-header bg-warning text-dark fw-bold">
        <h5 class="mb-0">Edit Layanan: {{ $service->service_name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.services.update', $service->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Layanan</label>
                <input type="text" name="service_name" class="form-control" value="{{ $service->service_name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">No Surat Pengantar</label>
                <input type="text" name="no_surat" class="form-control" value="{{ $service->no_surat }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi Layanan</label>
                <textarea name="description" class="form-control" rows="3">{{ $service->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold d-block text-danger">Sesuaikan Pilihan Dokumen File Syarat:</label>
                <div class="row g-2 pt-2">
                    @forelse($requirements as $req)
                        <div class="col-md-6">
                            <div class="border p-2 rounded bg-white shadow-xs">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="requirements[]" value="{{ $req->id }}" id="req-{{ $req->id }}"
                                        {{ in_array($req->id, $selectedRequirements) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="req-{{ $req->id }}">
                                        <strong>{{ $req->name }}</strong> <br>
                                        <small class="text-muted">Ext: {{ $req->allowed_extensions }}</small>
                                    </label>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-warning">Belum ada opsi file persyaratan. Silakan buat di menu Master Form File terlebih dahulu.</div>
                    @endforelse
                </div>
            </div>

            <div class="d-flex justify-content-between border-top pt-3">
                <a href="{{ route('admin.services.index') }}" class="btn btn-light">Kembali</a>
                <button type="submit" class="btn btn-primary px-4">Perbarui Layanan</button>
            </div>
        </form>
    </div>
</div>
@endsection