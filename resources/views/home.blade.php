<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FRtech.id - Portal Pelayanan Publik Desa Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            overflow-x: hidden;
        }
        
        /* Flag Top Bar Resmi Pemerintah */
        .gov-top-bar {
            background: linear-gradient(to right, #db2777, #cc0000, #cc0000, #eab308);
            height: 4px;
            width: 100%;
            position: fixed;
            top: 0;
            z-index: 1032;
        }
        
        /* Identity Bar dengan Padding Tetap */
        .gov-identity-bar {
            background-color: #f1f5f9;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #cbd5e1;
            position: fixed;
            width: 100%;
            z-index: 1031;
        }
        
        /* Navbar Styling - Jarak Diatur Pas */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid #e2e8f0;
            top: 26px; /* Sesuai ketebalan bar identitas */
            z-index: 1030;
        }
        
        /* Hero Section Dengan Background Gambar & Overlay Premium */
        .hero-section {
            padding: 190px 0 120px 0;
            position: relative;
            background-image: url('data:image/png;base64,{{ base64_encode(file_get_contents(public_path('asset/image/layanan.jpeg'))) }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        
        /* Overlay Kontras Teks Hero */
        .hero-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(15, 23, 42, 0.75) 100%);
            z-index: 1;
        }
        .hero-section .container {
            position: relative;
            z-index: 2;
        }
        
        /* Bento Grid & Feature Cards */
        .gov-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #ffffff;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .gov-card:hover {
            transform: translateY(-4px);
            border-color: #cc0000;
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.04) !important;
        }
        
        /* Badge Lambang Status Resmi */
        .badge-gov {
            background-color: rgba(204, 0, 0, 0.15);
            color: #ff4d4d;
            border: 1px solid rgba(204, 0, 0, 0.3);
        }
        
        /* Tombol Utama */
        .btn-gov {
            background-color: #cc0000;
            color: white;
            font-weight: 600;
            border: none;
            transition: all 0.2s ease;
        }
        .btn-gov:hover {
            background-color: #a30000;
            color: white;
            box-shadow: 0 4px 12px rgba(204, 0, 0, 0.3);
        }

        /* Alur Timeline Langkah */
        .step-circle {
            width: 50px;
            height: 50px;
            background-color: #0f172a;
            color: #ffffff;
            font-weight: 700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 4px solid #f1f5f9;
        }
        
        /* Footer Kontras Tinggi */
        footer {
            background-color: #0f172a;
            color: #cbd5e1;
            border-top: 4px solid #eab308;
        }
        .footer-text-muted {
            color: #94a3b8 !important; /* Terang dan terbaca di bg gelap */
        }
        footer a {
            color: #94a3b8;
            transition: color 0.2s ease;
        }
        footer a:hover {
            color: #ffffff;
        }
    </style>
</head>
<body>


    <div class="gov-identity-bar py-1">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <span class="fw-bold text-dark"><i class="bi bi-shield-check text-danger me-1"></i> LAYANAN RESMI</span> <span class="text-secondary">| PEMERINTAHAN DIGITAL INDONESIA</span>
            </div>
            <div class="d-none d-md-block text-dark fw-medium">
                Sistem Terintegrasi Keamanan Siber & Sandi Negara
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark d-flex align-items-center gap-2 fs-4" href="#">
                <span class="bg-dark text-white rounded-2 px-2.5 py-1 shadow-sm fs-5"><i class="bi bi-bank2 text-warning"></i></span>
                FRtech<span class="text-danger">.id</span>
                <span class="fs-6 text-muted fw-normal d-none d-lg-inline border-start ps-2">Kecamatan Digital</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-3">
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark px-2" href="#fitur">Pusat Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium text-dark px-2" href="#alur">Panduan Permohonan</a>
                    </li>
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item">
                                <a href="{{ route('user.dashboard.index') }}" class="btn btn-gov px-4 rounded-2">Masuk Panel Warga</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a href="{{ route('login') }}" class="btn btn-outline-dark fw-bold px-4 rounded-2 me-1">Masuk</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a href="{{ route('register') }}" class="btn btn-gov fw-bold px-4 rounded-2">Registrasi NIK</a>
                                </li>
                            @endif
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-start">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge badge-gov px-3 py-2 rounded-pill fw-bold mb-3">
                        <i class="bi bi-globe-asia-australia text-warning me-1"></i> SPBE (Sistem Pemerintahan Berbasis Elektronik)
                    </span>
                    <h1 class="display-5 fw-extrabold tracking-tight text-white mb-3" style="line-height: 1.25; font-weight:800;">
                        Satu Pintu Layanan <br><span class="text-warning">Administrasi Mandiri Desa</span>
                    </h1>
                    <p class="lead text-white-50 mb-4 fs-6" style="max-width: 540px;">
                        Wujudkan pelayanan publik yang cepat, transparan, dan akuntabel. Ajukan dokumen administrasi, surat pengantar, dan surat keterangan kependudukan langsung secara mandiri tanpa birokrasi berbelit.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('user.dashboard.index') }}" class="btn btn-gov btn-lg fw-bold px-4 py-3 rounded-2 shadow-sm fs-6">
                                <i class="bi bi-grid-1x2-fill me-2"></i> Buka Panel Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-gov btn-lg fw-bold px-4 py-3 rounded-2 shadow-sm fs-6">
                                <i class="bi bi-file-earmark-plus-fill me-2"></i> Buat Pengajuan Surat
                            </a>
                        @endauth
                        <a href="#fitur" class="btn btn-outline-light btn-lg fw-semibold px-4 py-3 rounded-2 fs-6">
                            Daftar Layanan Publik
                        </a>
                    </div>
                </div>
                
                <div class="col-lg-5 text-center">
                    <div class="p-4 bg-white bg-opacity-10 rounded-3 border border-secondary border-opacity-25 text-start shadow-lg mx-auto" style="max-width: 480px; backdrop-filter: blur(8px);">
                        <div class="d-flex align-items-center gap-2 mb-3 border-bottom border-secondary border-opacity-25 pb-2">
                            <i class="bi bi-broadcast text-warning fs-5"></i>
                            <span class="fw-bold text-white text-uppercase small" style="letter-spacing: 1px;">Informasi Alur Proses Efisien</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="bg-dark bg-opacity-50 p-3 rounded-2 border border-secondary border-opacity-25">
                                    <div class="text-white-50 small mb-1">Rata-rata Dokumen</div>
                                    <div class="fs-4 fw-bold text-white">&plusmn; 15 Menit</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-dark bg-opacity-50 p-3 rounded-2 border border-secondary border-opacity-25">
                                    <div class="text-white-50 small mb-1">Tingkat Akurasi</div>
                                    <div class="fs-4 fw-bold text-success">100% Valid</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 p-3 bg-dark rounded-2 d-flex align-items-center justify-content-between small text-white-50 border border-secondary border-opacity-25">
                            <span><i class="bi bi-check-circle-fill text-warning me-1"></i> Tanda Tangan Elektronik (TTE) Resmi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5" id="fitur">
        <div class="container py-4">
            <div class="text-center max-w-xl mx-auto mb-5">
                <span class="text-danger fw-bold text-uppercase fs-7 d-block mb-1" style="letter-spacing: 1px;">Kategori Informasi</span>
                <h2 class="fw-extrabold text-dark">Layanan Kependudukan & Publik</h2>
                <p class="text-muted">Ajukan permohonan surat administrasi kedesa-an secara daring dengan standardisasi nasional.</p>
            </div>
            
            <div class="row g-4">
                @forelse($services as $service)
                    <div class="col-md-4">
                        <div class="card gov-card h-100 p-4 shadow-sm">
                            <div class="text-danger mb-3">
                                <i class="bi {{ $service->icon ?? 'bi-file-earmark-text-fill' }} fs-2"></i>
                            </div>
                            <h5 class="fw-bold text-dark mb-2">{{ $service->service_name }}</h5>
                            <p class="text-muted small mb-0">{{ $service->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="text-muted border rounded-3 p-5 bg-white shadow-xs">
                            <i class="bi bi-folder-x fs-1 d-block mb-2 text-danger"></i>
                            <h6 class="fw-bold text-dark mb-1">Arsip Layanan Belum Tersedia</h6>
                            <p class="small text-muted mb-0">Silakan isi data master layanan di panel administrator terlebih dahulu.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="py-5 bg-light border-top border-bottom" id="alur">
        <div class="container py-3">
            <div class="text-center mb-5">
                <span class="text-danger fw-bold text-uppercase fs-7 d-block mb-1" style="letter-spacing: 1px;">Standar Operasional</span>
                <h2 class="fw-extrabold text-dark">Alur Mekanisme Pengajuan</h2>
            </div>
            
            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="d-flex gap-3 align-items-start p-3">
                        <div class="step-circle">1</div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Otentikasi NIK</h5>
                            <p class="text-muted small mb-0">Wajib login akun menggunakan NIK KTP Terdaftar untuk validitas hak kepemilikan data.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-3 align-items-start p-3">
                        <div class="step-circle" style="background-color: #cc0000;">2</div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Pengisian Form Elektrik</h5>
                            <p class="text-muted small mb-0">Isi data variabel formulir secara riil dan unggah file persyaratan pendukung asli.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="d-flex gap-3 align-items-start p-3">
                        <div class="step-circle" style="background-color: #eab308; color:#000;">3</div>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Penerbitan Surat Resmi</h5>
                            <p class="text-muted small mb-0">Pantau panel pendaftar, jika status disetujui unduh file PDF resmi dan cetak secara mandiri.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-5 col-md-12">
                    <h4 class="fw-bold text-white mb-3 d-flex align-items-center gap-2">
                        <span class="bg-white bg-opacity-10 text-white rounded-2 px-2 py-0.5 fs-5"><i class="bi bi-bank2 text-warning"></i></span>
                        FRtech<span class="text-danger">.id</span>
                    </h4>
                    <p class="small footer-text-muted mb-3" style="max-width: 400px; line-height: 1.6;">
                        Sistem Informasi Pelayanan Mandiri Terpadu Pemerintahan Desa Berbasis Elektronik (SPBE). Menyediakan integrasi arsip kependudukan yang efisien demi memangkas alur birokrasi konvensional.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#" class="btn btn-sm btn-dark bg-opacity-40 border-secondary rounded-circle text-white" style="width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center;"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-sm btn-dark bg-opacity-40 border-secondary rounded-circle text-white" style="width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center;"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-sm btn-dark bg-opacity-40 border-secondary rounded-circle text-white" style="width:36px; height:36px; display:inline-flex; align-items:center; justify-content:center;"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold text-uppercase mb-3 small" style="letter-spacing: 1px;">Pusat Informasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="#fitur" class="text-decoration-none">Katalog Layanan Publik</a></li>
                        <li><a href="#alur" class="text-decoration-none">Prosedur Operasional (SOP)</a></li>
                        <li><a href="#" class="text-decoration-none">Prasyarat Dokumen Utama</a></li>
                        <li><a href="#" class="text-decoration-none">Panduan Integrasi NIK</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h6 class="text-white fw-bold text-uppercase mb-3 small" style="letter-spacing: 1px;">Kontak Pengaduan</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small text-white-50">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt-fill text-danger mt-0.5 fs-6"></i>
                            <span class="footer-text-muted">Gedung Pusat Layanan SPBE FRtech.id, Lt. 1, Kantor Kecamatan Digital, Indonesia.</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-envelope-fill text-warning fs-6"></i>
                            <span class="text-white">helpdesk@frtech.id</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-whatsapp text-success fs-6"></i>
                            <span class="text-white">+62 8XX-XXXX-XXXX <small class="footer-text-muted">(Jam Kerja)</small></span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr class="border-secondary opacity-20 my-4">
            
            <div class="row align-items-center justify-content-between g-3">
                <div class="col-md-7 text-center text-md-start small footer-text-muted">
                    &copy; {{ date('Y') }} Pemerintah Daerah Republik Indonesia. Dikembangkan secara resmi oleh <strong>FRtech.id</strong>. Seluruh Hak Cipta Dilindungi Undang-Undang.
                </div>
                <div class="col-md-5 text-center text-md-end">
                    <div class="d-flex gap-3 justify-content-center justify-content-md-end small">
                        <a href="#" class="text-decoration-none footer-text-muted">Kebijakan Privasi</a>
                        <a href="#" class="text-decoration-none footer-text-muted">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>