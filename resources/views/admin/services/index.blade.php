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

    <div class="row mb-4 align-items-center">
        <div class="col-md-8 mb-3 mb-md-0">
            <h3 class="fw-bold text-dark mb-1">
                <i class="bi bi-collection text-primary me-2"></i>Katalog Layanan Tersedia
            </h3>
            <p class="text-muted mb-0">Atur master data jenis layanan pendaftaran, nomor surat pengantar otomatis, beserta berkas dokumen persyaratannya.</p>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary fw-bold px-4 py-2.5 rounded-3 shadow-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-lg fs-5"></i> Tambah Layanan Baru
            </a>
        </div>
    </div>

    <div class="row">
        @forelse($services as $service)
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 rounded-3 bg-white transition-hover">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                            <div>
                                <h5 class="card-title text-dark fw-bold mb-1 text-capitalize fs-5">{{ $service->service_name }}</h5>
                                <span class="badge bg-primary-subtle text-primary font-monospace px-2 py-1 fs-7.5 rounded">
                                    <i class="bi bi-hash me-1"></i>ID: {{ $service->id }}
                                </span>
                            </div>
                            
                            <div class="d-flex gap-1.5 shadow-xs p-1 bg-light rounded-3">
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-sm btn-white text-warning border-0 rounded-2 px-2.5 py-1.5 shadow-xs hover-bg-warning-subtle" title="Edit Layanan">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini? Seluruh data yang terhubung mungkin akan ikut terhapus.')">
                                    @csrf
                                   
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-white text-danger border-0 rounded-2 px-2.5 py-1.5 shadow-xs hover-bg-danger-subtle" title="Hapus Layanan">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mb-3 bg-light rounded-3 p-3 border border-secondary border-opacity-10">
                            <div class="text-dark fw-semibold mb-1 fs-7">
                                <i class="bi bi-file-earmark-text text-secondary me-2"></i>No. Surat Pengantar: 
                                <span class="text-primary font-monospace">{{ $service->no_surat ?? 'Belum Diatur' }}</span>
                            </div>
                        </div>

                        <p class="card-text text-muted fs-6 line-clamp-3 mb-3" style="min-height: 4.5rem;">
                            {{ $service->description ?? 'Tidak ada deskripsi penjelasan untuk jenis layanan ini.' }}
                        </p>
                        
                        <hr class="text-secondary opacity-25 my-3.5">
                        
                        <h6 class="fw-bold text-dark text-opacity-75 fs-7 text-uppercase mb-2.5" style="letter-spacing: 0.5px;">
                            <i class="bi bi-file-earmark-check-fill text-success me-1.5"></i>Syarat Dokumen ({{ $service->requirements->count() }} File):
                        </h6>
                        
                        <div class="d-flex flex-wrap gap-2">
                            @forelse($service->requirements as $requirement)
                                <span class="badge bg-light text-dark border border-secondary border-opacity-25 px-2.5 py-2 fs-7 rounded-3 d-inline-flex align-items-center gap-1.5 fw-medium">
                                    <i class="bi bi-file-earmark-arrow-up text-primary"></i> 
                                    {{ $requirement->name }} 
                                    <span class="text-muted font-monospace" style="font-size: 0.7rem;">({{ strtoupper($requirement->allowed_extensions) }})</span>
                                </span>
                            @empty
                                <span class="text-danger fs-7 fw-semibold bg-danger bg-opacity-10 border border-danger border-opacity-10 px-2.5 py-1.5 rounded-3 d-inline-flex align-items-center gap-1.5">
                                    <i class="bi bi-exclamation-circle-fill"></i> Belum ada syarat dokumen pendaftaran yang diwajibkan.
                                </span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card shadow-sm border-0 rounded-3 text-center py-5 bg-white">
                <div class="card-body">
                    <i class="bi bi-collection-x fs-1 text-secondary text-opacity-50 d-block mb-3"></i>
                    <h5 class="fw-bold text-dark mb-1">Belum Ada Layanan Terdaftar</h5>
                    <p class="text-muted mb-3">Silakan klik tombol tambah di kanan atas untuk membuat master katalog layanan Anda yang pertama.</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</div>
@endsection

<style>
    .fs-7 { font-size: 0.75rem !important; }
    .fs-7\.5 { font-size: 0.8rem !important; }
    .my-3\.5 { margin-top: 0.9rem !important; margin-bottom: 0.9rem !important; }
    .mb-2\.5 { margin-bottom: 0.65rem !important; }
    .gap-1\.5 { gap: 0.375rem !important; }
    .shadow-xs { box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    
    /* Efek tombol di dalam box aksi */
    .btn-white { background-color: #ffffff; color: #64748b; border: 1px border-secondary border-opacity-10; }
    .hover-bg-warning-subtle:hover { background-color: #fffbeb !important; color: #d97706 !important; }
    .hover-bg-danger-subtle:hover { background-color: #fef2f2 !important; color: #dc2626 !important; }
    
    /* Efek hover pada card catalog */
    .transition-hover { transition: all 0.25s ease-in-out; }
    .transition-hover:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important; }
    
    /* Pembatas Baris Deskripsi biar Rapi Sejajar */
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
</style>