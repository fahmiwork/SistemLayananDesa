@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center text-start" style="min-height: 80vh;">
    <div class="col-xl-4 col-lg-5 col-md-7 col-sm-9">
        
        <div class="card shadow-lg border-0 rounded-3 bg-white overflow-hidden">
            
            <div class="bg-primary bg-gradient py-4 px-4 text-center text-white position-relative">
                <div class="mb-2 d-inline-flex align-items-center justify-content-center bg-white bg-opacity-15 rounded-circle shadow-xs" style="width: 50px; height: 50px;">
                    <i class="bi bi-shield-lock-fill fs-3 text-white"></i>
                </div>
                <h4 class="mb-1 fw-bold tracking-tight">FRtech App</h4>
                <p class="text-white-50 fs-7.5 mb-0">Silakan masuk untuk mengakses Portal Anda</p>
            </div>
            
            <div class="card-body p-4">
                
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2.5 px-3 mb-4 d-flex align-items-start gap-2.5">
                        <i class="bi bi-exclamation-triangle-fill fs-5 mt-0.5 opacity-90"></i>
                        <ul class="mb-0 fs-7.5 ps-3 flex-grow-1">
                            @foreach ($errors->all() as $error)
                                <li class="fw-semibold">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3.5">
                        <label class="form-label fw-bold text-dark text-opacity-75 fs-7.5 mb-2">Alamat Email</label>
                        <div class="input-group group-focus-custom">
                            <span class="input-group-text bg-light border-2 border-end-0 text-secondary opacity-75 px-3 rounded-start-3">
                                <i class="bi bi-envelope-fill"></i>
                            </span>
                            <input type="email" name="email" class="form-control border-2 border-start-0 ps-1 py-2.5 rounded-end-3 fs-6" 
                                   placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold text-dark text-opacity-75 fs-7.5 m-0">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-primary fs-7.5 fw-semibold text-decoration-none hover-underline">Lupa Password?</a>
                            @endif
                        </div>
                        <div class="input-group group-focus-custom" id="show_hide_password">
                            <span class="input-group-text bg-light border-2 border-end-0 text-secondary opacity-75 px-3 rounded-start-3">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" name="password" class="form-control border-2 border-start-0 border-end-0 ps-1 py-2.5 fs-6" 
                                   placeholder="••••••••" required>
                            <button class="btn btn-light bg-light border-2 border-start-0 text-secondary opacity-75 px-3 rounded-end-3 transition-all" type="button">
                                <i class="bi bi-eye-slash-fill" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid gap-2.5">
                        <button type="submit" class="btn btn-primary fw-bold py-2.5 rounded-3 d-flex align-items-center justify-content-center gap-2 shadow-sm shadow-primary-subtle fs-6">
                            Masuk Sistem <i class="bi bi-box-arrow-in-right"></i>
                        </button>
                        
                        <div class="position-relative my-2 text-center">
                            <hr class="text-secondary opacity-20 m-0">
                            <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted fs-7.5 fw-medium">atau</span>
                        </div>

                        <a href="{{ route('register') }}" class="btn btn-white text-dark fw-bold py-2.5 rounded-3 border fs-6 shadow-xs d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-person-plus-fill text-secondary"></i> Belum Punya Akun? Daftar
                        </a>
                    </div>
                </form>

            </div>
        </div>
        
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const passwordContainer = document.getElementById('show_hide_password');
    if (passwordContainer) {
        const input = passwordContainer.querySelector('input');
        const button = passwordContainer.querySelector('button');
        const icon = document.getElementById('togglePasswordIcon');

        button.addEventListener('click', function (e) {
            e.preventDefault();
            if (input.type === "text") {
                input.type = 'password';
                icon.classList.add("bi-eye-slash-fill");
                icon.classList.remove("bi-eye-fill");
            } else if (input.type === "password") {
                input.type = 'text';
                icon.classList.remove("bi-eye-slash-fill");
                icon.classList.add("bi-eye-fill");
            }
        });
    }
});
</script>
@endsection

<style>
    .fs-7\.5 { font-size: 0.8rem !important; }
    .gap-2\.5 { gap: 0.65rem !important; }
    .shadow-xs { box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .tracking-tight { letter-spacing: -0.5px; }
    
    /* Elegant Header Gradient */
    .bg-gradient { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important; }
    .bg-white.bg-opacity-15 { background-color: rgba(255, 255, 255, 0.15) !important; }
    
    /* Button Custom Putih */
    .btn-white { background-color: #ffffff; color: #1e293b; border: 1px solid rgba(0,0,0,0.12) !important; transition: all 0.2s ease; }
    .btn-white:hover { background-color: #f8fafc; border-color: rgba(0,0,0,0.18) !important; }
    
    /* Custom Input Group Border Focus Effects */
    .group-focus-custom:focus-within .input-group-text,
    .group-focus-custom:focus-within .btn {
        border-color: #93c5fd !important;
    }
    .group-focus-custom:focus-within .form-control {
        border-color: #93c5fd !important;
        box-shadow: none !important;
    }
    .form-control:focus {
        box-shadow: none !important;
    }
    
    .hover-underline:hover { text-decoration: underline !important; }
</style>