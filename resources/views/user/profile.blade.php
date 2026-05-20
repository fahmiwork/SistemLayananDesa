@extends('layouts.app')

@section('content')
<div class="container-fluid px-0 py-2">
    <div class="row text-start g-4">
        
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white">
                <div class="bg-primary bg-gradient" style="height: 80px;"></div>
                
                <div class="card-body text-center pt-0 pb-4 position-relative">
                    <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mx-auto position-relative border border-3 border-white" 
                         style="width: 90px; height: 90px; margin-top: -45px; z-index: 2;">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 78px; height: 78px;">
                            <i class="bi bi-person-fill fs-2"></i>
                        </div>
                    </div>
                    
                    <h4 class="fw-bold text-dark mt-2 mb-1 text-capitalize tracking-tight">{{ $user->name }}</h4>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-1.5 rounded-pill fs-7 fw-semibold">
                        <i class="bi bi-patch-check-fill me-1"></i>Pendaftar Aktif
                    </span>
                </div>
                
                <ul class="list-group list-group-flush border-top border-light">
                    <li class="list-group-item px-4 py-3 bg-white">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="text-secondary opacity-75 fs-4"><i class="bi bi-card-heading"></i></div>
                            <div>
                                <strong class="text-muted d-block fs-7.5 text-uppercase fw-bold" style="letter-spacing: 0.5px;">NIK KTP</strong>
                                <span class="fw-bold text-dark font-monospace fs-6">{{ $user->nik }}</span>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item px-4 py-3 bg-white">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="text-secondary opacity-75 fs-4"><i class="bi bi-envelope-paper-fill"></i></div>
                            <div>
                                <strong class="text-muted d-block fs-7.5 text-uppercase fw-bold" style="letter-spacing: 0.5px;">Alamat Email</strong>
                                <span class="fw-semibold text-dark fs-6">{{ $user->email }}</span>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item px-4 py-3 bg-white">
                        <div class="d-flex align-items-center gap-2.5">
                            <div class="text-secondary opacity-75 fs-4"><i class="bi bi-telephone-fill"></i></div>
                            <div>
                                <strong class="text-muted d-block fs-7.5 text-uppercase fw-bold" style="letter-spacing: 0.5px;">No. Handphone</strong>
                                <span class="fw-semibold text-dark fs-6">{{ $user->phone_number ?? 'Belum diisi' }}</span>
                            </div>
                        </div>
                    </li>
                    <li class="list-group-item px-4 py-3 bg-white">
                        <div class="d-flex align-items-start gap-2.5">
                            <div class="text-secondary opacity-75 fs-4 mt-0.5"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <strong class="text-muted d-block fs-7.5 text-uppercase fw-bold" style="letter-spacing: 0.5px;">Alamat Lengkap</strong>
                                <span class="text-dark fs-6 d-block lh-base">{{ $user->address ?? 'Belum diisi' }}</span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 rounded-3 bg-white overflow-hidden">
                <div class="card-header bg-white border-bottom border-secondary border-opacity-10 d-flex flex-sm-row flex-column justify-content-between align-items-sm-center align-items-start gap-3 py-3 px-4">
                    <span class="fs-5 fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history text-primary"></i> Riwayat Berkas Pendaftaran
                    </span>
                    
                    @if(!empty($groupedServices))
                    <div style="min-width: 240px;">
                        <select id="filterLayanan" class="form-select form-select-sm border border-secondary border-opacity-25 fw-semibold text-dark bg-light rounded-2 py-1.5 px-3">
                            <option value="semua">📂 Tampilkan Semua Layanan</option>
                            @foreach($groupedServices as $id => $data)
                                <option value="layanan-{{ $id }}">🔹 {{ $data['service_name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                </div>
                
                <div class="card-body p-4">
                    @forelse($groupedServices as $serviceId => $serviceData)
                        <div class="service-group-wrapper mb-2" id="layanan-{{ $serviceId }}">
                            <div class="mb-3 border-bottom border-light pb-2">
                                <h5 class="fw-bold text-primary mb-0 text-uppercase d-flex align-items-center gap-2" style="letter-spacing: 0.5px;">
                                    <i class="bi bi-folder-fill"></i> {{ $serviceData['service_name'] }}
                                </h5>
                            </div>
                            
                            @foreach($serviceData['registrations'] as $regKey => $regData)
                                <div class="card shadow-xs border border-secondary border-opacity-10 rounded-3 mb-4 bg-white overflow-hidden">
                                    <div class="card-header bg-light bg-opacity-50 d-flex flex-wrap justify-content-between align-items-center py-2.5 px-3 border-bottom border-light gap-2">
                                        <div class="d-flex align-items-center gap-2">
                                            @if(str_contains($regKey, 'OLD-'))
                                                <span class="badge bg-warning text-dark fw-bold px-2.5 py-1.5 fs-7.5 shadow-xs rounded-2">
                                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Pendaftaran Lama
                                                </span>
                                            @else
                                                <span class="badge bg-dark text-white fw-bold px-2.5 py-1.5 fs-7.5 font-monospace shadow-xs rounded-2" style="background-color: #0f172a !important;">
                                                    {{ $regData['registration_code'] }}
                                                </span>
                                            @endif
                                            
                                            <span class="text-muted fw-semibold fs-7.5">
                                                <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($regData['created_at'])->timezone('Asia/Jakarta')->translatedFormat('d M Y — H:i') }} WIB
                                            </span>
                                        </div>

                                        <div class="d-flex align-items-center gap-2">
                                            @if(data_get($regData, 'files.0.status') == 'disetujui')
                                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 fs-7.5 px-2.5 py-1.5 rounded-2 fw-bold">
                                                    <i class="bi bi-check-circle-fill me-1"></i>Disetujui
                                                </span>
                                                
                                                <a href="{{ route('user.print_document', data_get($regData, 'registration_code')) }}" 
                                                   class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1.5 py-1 px-2.5 fs-7.5 fw-bold rounded-2 shadow-xs transition-all" 
                                                   target="_blank">
                                                    <i class="bi bi-printer-fill"></i> Cetak Surat Pengantar
                                                </a>
                                            @elseif(data_get($regData, 'files.0.status') == 'pending')
                                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 fs-7.5 px-2.5 py-1.5 rounded-2 fw-bold">
                                                    <i class="bi bi-hourglass-split me-1"></i>Diproses / Menunggu Persetujuan
                                                </span>
                                            @else
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 fs-7.5 px-2.5 py-1.5 rounded-2 fw-bold">
                                                    <i class="bi bi-gear-wide-connected me-1"></i>Proses Perubahan
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="card-body p-0">
                                        <ul class="list-group list-group-flush mb-0">
                                            @foreach($regData['files'] as $file)
                                                <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-4 bg-white border-bottom border-light">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="bg-light p-2 rounded-3 text-secondary d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                                                            <i class="bi bi-file-earmark-pdf-fill fs-4 text-danger"></i>
                                                        </div>
                                                        <div class="text-start">
                                                            <strong class="text-dark d-block fs-6 mb-0 text-capitalize">
                                                                {{ $file->requirement->name ?? 'Syarat Dokumen' }}
                                                            </strong>
                                                            <small class="text-muted font-monospace d-block mt-0.5" style="font-size: 0.725rem;">
                                                                <i class="bi bi-paperclip me-0.5"></i>{{ $file->file_name }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                    <a href="{{ asset($file->file_path) }}" target="_blank" class="btn btn-sm btn-white text-primary border rounded-2 px-3 py-1.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1.5 hover-bg-primary-subtle">
                                                        <i class="bi bi-eye-fill"></i> Lihat Berkas
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div> 
                    @empty
                        <div class="text-center py-5 text-muted" id="emptyStateGlobal">
                            <i class="bi bi-folder-x text-secondary text-opacity-40 d-block mb-3" style="font-size: 3.5rem;"></i>
                            <h5 class="fw-bold text-dark mb-1">Riwayat Kosong</h5>
                            <p class="mb-0 fs-6">Anda belum pernah mengunggah berkas pendaftaran apapun.</p>
                        </div>
                    @endforelse

                    <div id="filterEmptyMessage" class="text-center py-5 text-muted d-none">
                        <i class="bi bi-search-heart text-secondary text-opacity-40 d-block mb-3" style="font-size: 3.5rem;"></i>
                        <h5 class="fw-bold text-dark mb-1">Tidak Ditemukan</h5>
                        <p class="mb-0 fs-6">Tidak ada riwayat pendaftaran untuk jenis layanan ini.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterSelect = document.getElementById('filterLayanan');
    const serviceGroups = document.querySelectorAll('.service-group-wrapper');
    const emptyMessage = document.getElementById('filterEmptyMessage');

    if (filterSelect) {
        filterSelect.addEventListener('change', function () {
            const selectedValue = this.value;
            let totalVisible = 0;

            serviceGroups.forEach(group => {
                if (selectedValue === 'semua' || group.id === selectedValue) {
                    group.classList.remove('d-none');
                    totalVisible++;
                } else {
                    group.classList.add('d-none');
                }
            });

            if (totalVisible === 0) {
                emptyMessage.classList.remove('d-none');
            } else {
                emptyMessage.classList.add('d-none');
            }
        });
    }
});
</script>
@endsection

<style>
    .fs-7 { font-size: 0.75rem !important; }
    .fs-7\.5 { font-size: 0.8rem !important; }
    .gap-2\.5 { gap: 0.65rem !important; }
    .gap-1\.5 { gap: 0.375rem !important; }
    .shadow-xs { box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    
    .btn-white { background-color: #ffffff; color: #64748b; border: 1px solid rgba(0,0,0,0.1) !important; }
    .hover-bg-primary-subtle:hover { background-color: #f0f6ff !important; color: #2563eb !important; border-color: rgba(37,99,235,0.2) !important; }
    
    .tracking-tight { letter-spacing: -0.5px; }
    .bg-gradient { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important; }
</style>