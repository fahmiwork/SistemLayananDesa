<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FRtech.id - Sistem Layanan Desa Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #334155;
            overflow-x: hidden;
        }
        
        /* Navbar Styling */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        /* Hero Section */
        .hero-section {
            padding: 120px 0 80px 0;
            background: radial-gradient(circle at 90% 10%, rgba(37, 99, 235, 0.08) 0%, rgba(255, 255, 255, 0) 50%),
                        radial-gradient(circle at 10% 90%, rgba(20, 184, 166, 0.06) 0%, rgba(255, 255, 255, 0) 50%);
        }
        
        /* Feature Cards */
        .feature-card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s ease;
            background: #ffffff;
        }
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05) !important;
        }
        
        /* Custom Button */
        .btn-gradient {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-gradient:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }
        
        /* Footer styling */
        footer {
            background-color: #0f172a;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light navbar-custom fixed-top py-3">
        <div class="container">
            <a class="navbar-brand fw-extrabold text-dark d-flex align-items-center gap-2 fs-4" href="#">
                <span class="bg-primary text-white rounded-3 px-2 py-1 shadow-sm fs-5"><i class="bi bi-cpu-fill"></i></span>
                FRtech<span class="text-primary">.id</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-dark px-3" href="#fitur">Fitur Utama</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold text-dark px-3" href="#alur">Alur Layanan</a>
                    </li>
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item">
                                <a href="{{ route('user.dashboard.index') }}" class="btn btn-gradient fw-bold px-4 rounded-pill">Ke Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a href="{{ route('login') }}" class="btn btn-light border fw-bold text-dark px-4 rounded-pill me-2">Masuk</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a href="{{ route('register') }}" class="btn btn-gradient fw-bold px-4 rounded-pill">Daftar Akun</a>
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
                <div class="col-lg-6">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-3">
                        <i class="bi bi-stars me-1 text-warning"></i> Solusi Digitalisasi Desa Modern
                    </span>
                    <h1 class="display-4 fw-extrabold tracking-tight text-dark mb-3" style="line-height: 1.2;">
                        Urus Dokumen Desa Kini <span class="text-primary">Lebih Cepat & Mandiri</span>
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Selamat datang di Portal Sistem Layanan Desa Terpadu. Ajukan surat pengantar, pantau status berkas, dan dapatkan pelayanan administrasi tanpa perlu mengantre lama di kantor balai desa.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('register') }}" class="btn btn-gradient btn-lg fw-bold px-4 py-3 rounded-3 shadow-sm fs-6">
                            Mulai Ajukan Layanan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="#fitur" class="btn btn-white border border-secondary border-opacity-25 text-dark btn-lg fw-semibold px-4 py-3 rounded-3 fs-6">
                            Pelajari Fitur
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="position-relative d-inline-block p-4 bg-white shadow-lg rounded-4 border" style="max-width: 480px; width: 100%;">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                            <span class="fw-bold text-dark"><i class="bi bi-circle-fill text-danger fs-8 me-1"></i> Portal Warga</span>
                            <span class="badge bg-success-subtle text-success rounded-pill px-2.5">Aktif</span>
                        </div>
                        <div class="bg-light p-3 rounded-3 mb-2 text-start">
                            <div class="small text-muted mb-1">Status Pengajuan Surat</div>
                            <div class="fw-bold text-dark d-flex align-items-center gap-2">
                                <i class="bi bi-file-earmark-check-fill text-primary"></i> Surat Keterangan Usaha (SKU)
                            </div>
                        </div>
                        <div class="bg-light p-3 rounded-3 text-start mb-3">
                            <div class="small text-muted mb-1">Waktu Proses Tercepat</div>
                            <div class="fw-bold text-success"><i class="bi bi-lightning-charge-fill text-warning"></i> &plusmn; 15 Menit Selesai</div>
                        </div>
                        <div class="p-2.5 bg-primary bg-gradient text-white rounded-3 small fw-semibold">
                            <i class="bi bi-shield-check me-1"></i> Terintegrasi Sistem Keamanan FRtech
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5" id="fitur">
        <div class="container py-4">
            <div class="text-center max-w-xl mx-auto mb-5">
                <h2 class="fw-bold text-dark">Layanan Unggulan Desa Digital</h2>
                <p class="text-muted">Kemudahan layanan publik dalam satu genggaman tanpa batasan waktu.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 shadow-sm">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center mb-3 shadow-xs" style="width: 50px; height: 50px;">
                            <i class="bi bi-file-earmark-text-fill fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Pengajuan Surat Online</h5>
                        <p class="text-muted small mb-0">Warga bisa mengajukan permohonan berbagai jenis surat (SKTM, SKU, Domisili) langsung dari rumah.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 shadow-sm">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center mb-3 shadow-xs" style="width: 50px; height: 50px;">
                            <i class="bi bi-hourglass-split fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Tracking Status Realtime</h5>
                        <p class="text-muted small mb-0">Pantau pergerakan berkas pengajuan Anda, mulai dari tahap verifikasi staf hingga tanda tangan kepala desa.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card feature-card h-100 p-4 shadow-sm">
                        <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center mb-3 shadow-xs" style="width: 50px; height: 50px;">
                            <i class="bi bi-printer-fill fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Cetak Mandiri</h5>
                        <p class="text-muted small mb-0">Jika dokumen sudah disetujui, warga dapat langsung mengunduh file format PDF resmi dan mencetaknya mandiri.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white border-top border-bottom" id="alur">
        <div class="container py-3">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-dark">Hanya Dengan 3 Langkah Mudah</h2>
                <p class="text-muted">Prosedur ringkas pengurusan berkas administrasi digital.</p>
            </div>
            <div class="row g-4 justify-content-center text-center">
                <div class="col-md-3">
                    <div class="fw-black text-primary display-5 mb-2 font-monospace">01</div>
                    <h6 class="fw-bold text-dark">Daftar / Login Akun</h6>
                    <p class="text-muted small">Buat akun menggunakan data kependudukan NIK yang valid.</p>
                </div>
                <div class="col-md-3">
                    <div class="fw-black text-primary display-5 mb-2 font-monospace">02</div>
                    <h6 class="fw-bold text-dark">Isi Form & Upload</h6>
                    <p class="text-muted small">Pilih jenis surat, isi formulir elektronik, serta unggah berkas syarat pendukung.</p>
                </div>
                <div class="col-md-3">
                    <div class="fw-black text-success display-5 mb-2 font-monospace">03</div>
                    <h6 class="fw-bold text-dark">Unduh Surat Selesai</h6>
                    <p class="text-muted small">Ambil surat yang telah ditandatangani secara digital langsung dari dashboard.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 mt-5">
        <div class="container text-center text-md-between d-md-flex align-items-center justify-content-between">
            <div class="mb-3 mb-md-0">
                <span class="fw-bold text-white"><i class="bi bi-cpu-fill text-primary"></i> FRtech.id</span>
                <span class="mx-2 text-muted">|</span>
                <span class="small">&copy; {{ date('Y') }} Sistem Layanan Desa Terpadu. All Rights Reserved.</span>
            </div>
            <div class="d-flex gap-3 justify-content-center small">
                <a href="#" class="text-decoration-none text-muted">Kebijakan Privasi</a>
                <a href="#" class="text-decoration-none text-muted">Syarat & Ketentuan</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>