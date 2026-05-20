@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h3 class="fw-bold text-dark mb-1">Pusat Layanan Pendaftaran</h3>
                <p class="text-muted mb-0">Silakan pilih layanan di bawah ini sesuai dengan kebutuhan pendaftaran Anda.</p>
            </div>
            <div class="d-none d-sm-block">
                <span class="badge bg-light text-primary border border-primary px-3 py-2 rounded-pill fw-semibold">
                    ✨ {{ count($services) }} Layanan Aktif
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    @forelse($services as $service)
    <div class="col-xl-6 col-md-12 mb-4">
        <div class="card h-100 shadow-sm border-0 rounded-3 card-hover transition-all bg-white">
            <div class="card-body d-flex flex-column justify-content-between p-4">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="p-2 bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                            <i class="bi bi-file-earmark-text-fill fs-4"></i>
                        </div>
                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-1.5 fs-7 fw-semibold">
                            ● Tersedia
                        </span>
                    </div>

                    <h4 class="fw-bold text-dark mb-2 text-capitalize" style="letter-spacing: -0.3px;">
                        {{ $service->service_name }}
                    </h4>
                    
                    <p class="text-secondary fs-6 lh-base mb-4">
                        {{ $service->description ?? 'Tidak ada deskripsi deskriptif untuk jenis layanan ini.' }}
                    </p>
                    
                    <div class="bg-light p-3 rounded-3 border border-dashed mt-3">
                        <small class="fw-bold d-flex align-items-center gap-2 mb-3 text-dark text-opacity-75 fs-7 text-uppercase" style="letter-spacing: 0.5px;">
                            <i class="bi bi-info-circle-fill text-primary"></i> Berkas Syarat Wajib:
                        </small>
                        
                        <ul class="list-unstyled mb-0 ps-1 d-flex flex-column gap-2">
                            @foreach($service->requirements as $req)
                                <li class="d-flex align-items-start gap-2 text-secondary fs-6">
                                    <span class="text-success fw-bold mt-0.5">
                                        <i class="bi bi-check2-circle"></i>
                                    </span>
                                    <div>
                                        <span class="fw-semibold text-dark d-inline-block mb-0.5">{{ $req->name }}</span>
                                        <span class="d-block text-muted font-monospace" style="font-size: 0.75rem;">
                                            ({{ str_replace(',', '/', strtoupper($req->allowed_extensions)) }} — Max {{ $req->max_size_kb / 1024 }}MB)
                                        </span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('user.register', $service->id) }}" class="btn btn-primary w-100 fw-bold py-2.5 rounded-3 d-flex align-items-center justify-content-center gap-2 shadow-sm">
                        Pilih & Upload Berkas <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm rounded-3 text-center py-5 bg-white">
            <div class="card-body py-4">
                <span class="fs-1 d-block mb-3 text-warning">📂</span>
                <h5 class="fw-bold text-dark">Layanan Belum Tersedia</h5>
                <p class="text-muted mb-0 mx-auto" style="max-width: 400px;">Saat ini belum ada master data layanan aktif yang dibuka oleh administrator sistem.</p>
            </div>
        </div>
    </div>
    @endforelse
</div>
@endsection