@extends('layouts.app')

@section('content')
<div class="container-fluid px-0 py-2 text-start">

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 rounded-3 text-white overflow-hidden shadow-sm position-relative" 
                 style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                <div class="position-absolute top-0 end-0 p-5 opacity-10 fs-1">
                    <i class="bi bi-rocket-takeoff-fill" style="font-size: 10rem; transform: rotate(15deg); display: block;"></i>
                </div>
                
                <div class="card-body p-4 p-md-5 position-relative" style="z-index: 2;">
                    <span class="badge bg-white bg-opacity-20 text-black px-3 py-1.5 rounded-pill fs-7.5 fw-bold mb-3">
                        <i class="bi bi-calendar-check-fill me-1.5 text-warning"></i> 
                        <span id="currentDate">Memuat tanggal...</span>
                    </span>
                    <h2 class="fw-bold tracking-tight text-white mb-2 text-capitalize">
                        Selamat Datang Kembali, {{ Auth::user()->name ?? 'Pendaftar' }}! 👋
                    </h2>
                    <p class="text-white-50 fs-6 mb-0 max-w-xl">
                        Aplikasi Portal Layanan Desa siap membantu Anda mengurus segala keperluan administrasi berkas dan pendaftaran secara online dengan cepat, aman, dan transparan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white transition-hover">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fw-bold fs-7.5 d-block mb-1" style="letter-spacing: 0.5px;">Layanan yang di submit</span>
                        <h2 class="fw-black text-dark mb-0 font-monospace">{{ $totalFiles }}</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center shadow-xs" style="width: 52px; height: 52px;">
                        <i class="bi bi-folder-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm rounded-3 bg-white transition-hover">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fw-bold fs-7.5 d-block mb-1" style="letter-spacing: 0.5px;">Sedang Proses</span>
                        <h2 class="fw-black text-warning mb-0 font-monospace">{{ $pendingFiles }}</h2>
                    </div>
                    <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center shadow-xs" style="width: 52px; height: 52px;">
                        <i class="bi bi-hourglass-split fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-12">
            <div class="card border-0 shadow-sm rounded-3 bg-white transition-hover">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted text-uppercase fw-bold fs-7.5 d-block mb-1" style="letter-spacing: 0.5px;">Disetujui & Siap Cetak</span>
                        <h2 class="fw-black text-success mb-0 font-monospace">{{ $approvedFiles }}</h2>
                    </div>
                    <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center shadow-xs" style="width: 52px; height: 52px;">
                        <i class="bi bi-printer-fill fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white border-bottom border-secondary border-opacity-10 py-3 px-4">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-bezier2 text-primary"></i> Alur Langkah Pendaftaran Online
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4 position-relative timeline-custom-row">
                        <div class="col-md-4 text-center text-md-start">
                            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-3">
                                <div class="bg-light border border-primary text-primary rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">1</div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Pilih Layanan</h6>
                                    <p class="text-muted fs-7 mb-0">Buka menu pilihan layanan, tentukan jenis pengajuan administrasi yang Anda butuhkan.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center text-md-start">
                            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-3">
                                <div class="bg-light border border-primary text-primary rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">2</div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Upload Berkas</h6>
                                    <p class="text-muted fs-7 mb-0">Unggah berkas persyaratan wajib (format PDF/Gambar) sesuai dengan instruksi ukuran.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-center text-md-start">
                            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-3">
                                <div class="bg-light border border-success text-success rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">3</div>
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">Cetak Pengantar</h6>
                                    <p class="text-muted fs-7 mb-0">Pantau status berkas secara berkala. Jika disetujui, tombol Cetak Surat akan otomatis aktif.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-white border-bottom border-secondary border-opacity-10 py-3 px-4">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-lightning-charge-fill text-warning"></i> Menu Pintasan
                    </h5>
                </div>
                <div class="card-body p-4 d-flex flex-column justify-content-center gap-3">
                    <a href="{{ route('user.services') }}" class="btn btn-primary w-100 py-2.5 fw-bold rounded-3 d-flex align-items-center justify-content-between px-3 shadow-sm">
                        <span><i class="bi bi-grid-1x2-fill me-2"></i> Mulai Ajukan Berkas</span>
                        <i class="bi bi-chevron-right fs-7"></i>
                    </a>
                    <a href="{{ route('user.profile') }}" class="btn btn-outline-secondary w-100 py-2.5 fw-bold rounded-3 d-flex align-items-center justify-content-between px-3 border border-secondary border-opacity-25 text-dark hover-bg-light">
                        <span><i class="bi bi-person-badge-fill text-muted me-2"></i> Lihat Riwayat & Profil</span>
                        <i class="bi bi-chevron-right fs-7 text-muted"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dateSpan = document.getElementById('currentDate');
    if (dateSpan) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const today = new Date();
        dateSpan.innerText = today.toLocaleDateString('id-ID', options);
    }
});
</script>
@endsection

<style>
    .fs-7\.5 { font-size: 0.8rem !important; }
    .fs-7 { font-size: 0.75rem !important; }
    .shadow-xs { box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .tracking-tight { letter-spacing: -0.5px; }
    .fw-black { font-weight: 800 !important; }
    .max-w-xl { max-width: 36rem; }
    
    /* Efek Hover Mengambang pada Counter Card */
    .transition-hover { transition: all 0.2s ease-in-out; }
    .transition-hover:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.05) !important; }
    
    .hover-bg-light:hover { background-color: #f8fafc !important; }
    
    /* Responsive Styling khusus Alur Hub Langkah */
    @media (min-width: 768px) {
        .timeline-custom-row::before {
            content: "";
            position: absolute;
            top: 20px;
            left: 40px;
            right: 40px;
            height: 2px;
            background-color: #e2e8f0;
            z-index: 1;
        }
        .timeline-custom-row .col-md-4 {
            position: relative;
            z-index: 2;
        }
    }
</style>