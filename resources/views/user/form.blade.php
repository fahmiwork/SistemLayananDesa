@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="mb-3">
            <a href="{{ route('user.services') }}" class="text-decoration-none text-muted">← Kembali ke Daftar Layanan</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white p-3">
                <h5 class="mb-0 fw-bold">Formulir Upload Berkas</h5>
                <small class="text-white-50">Layanan: {{ $service->service_name }}</small>
            </div>
            <div class="card-body p-4">
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('user.submit', $service->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="alert alert-info py-2 fs-7 mb-4">
                        ℹ️ Pastikan dokumen yang Anda unggah berformat jelas (tidak blur) dan ukuran file tidak melebihi batas maksimal.
                    </div>

                    @foreach($service->requirements as $req)
                        <div class="mb-4 p-3 border rounded bg-white">
                            <label class="form-label fw-bold text-secondary mb-1">
                                {{ $req->name }} <span class="text-danger">*</span>
                            </label>
                            
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted fs-7">Format: <strong class="text-dark">{{ strtoupper($req->allowed_extensions) }}</strong></span>
                                <span class="text-muted fs-7">Maksimal Ukuran: <strong class="text-dark">{{ $req->max_size_kb / 1024 }} MB</strong></span>
                            </div>

                            <input type="file" 
                                   name="attachments[{{ $req->id }}]" 
                                   class="form-control @error('attachments.'.$req->id) is-invalid @enderror"
                                   accept=".{{ str_replace(',', ',.', $req->allowed_extensions) }}"
                                   required>
                            
                            @error('attachments.'.$req->id)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success btn-lg fw-bold py-2 shadow-sm">
                            Kirim Seluruh Berkas pendaftaran
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection