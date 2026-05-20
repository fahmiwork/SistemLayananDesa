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

    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h3 class="fw-bold text-dark mb-1">
                        <i class="bi bi-inbox-fill text-warning me-2"></i>Berkas Masuk Pendaftar
                    </h3>
                    <p class="text-muted mb-0">Kelola, verifikasi data, validasi, serta lakukan pencetakan berkas masuk pengguna secara real-time.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4 bg-white rounded-3">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label fw-bold text-dark text-opacity-75 fs-7 text-uppercase mb-2" style="letter-spacing: 0.5px;">
                        <i class="bi bi-funnel-fill text-primary me-1"></i> Filter Layanan:
                    </label>
                    <select id="serviceFilter" class="form-select border-2 py-2 fs-6 rounded-3">
                        <option value="all">-- Tampilkan Semua Jenis Layanan --</option>
                        @foreach($groupedServices as $serviceId => $serviceData)
                            <option value="service-{{ $serviceId }}">{{ $serviceData['service_name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-7">
                    <label class="form-label fw-bold text-dark text-opacity-75 fs-7 text-uppercase mb-2" style="letter-spacing: 0.5px;">
                        <i class="bi bi-search text-primary me-1"></i> Pencarian Global:
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-2 border-end-0 text-muted px-3 rounded-start-3">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchInput" class="form-control border-2 border-start-0 py-2 fs-6 rounded-end-3" placeholder="Ketik kata kunci nama pendaftar, kode registrasi, NIK KTP, atau No. HP...">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-3 bg-white overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="documentsTable">
                    <thead class="bg-dark text-white" style="background-color: #0f172a !important;">
                        <tr>
                            <th class="ps-4 py-3 text-uppercase fs-7 fw-bold" style="letter-spacing: 0.5px; color: #94a3b8;">Nama Pendaftar</th>
                            <th class="py-3 text-uppercase fs-7 fw-bold" style="letter-spacing: 0.5px; color: #94a3b8;">Kontak & Profil NIK</th>
                            <th class="py-3 text-uppercase fs-7 fw-bold" style="letter-spacing: 0.5px; color: #94a3b8;">Pilihan Layanan</th>
                            <th class="py-3 text-uppercase fs-7 fw-bold" style="letter-spacing: 0.5px; color: #94a3b8;">Total Berkas</th>
                            <th class="text-center pe-4 py-3 text-uppercase fs-7 fw-bold" style="letter-spacing: 0.5px; color: #94a3b8; width: 280px;">Aksi Validasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $hasData = false; @endphp
                        @foreach($groupedServices as $serviceId => $serviceData)
                            @foreach($serviceData['applicants'] as $regKey => $applicant)
                                @php $hasData = true; @endphp
                                
                                <tr class="applicant-row service-{{ $serviceId }}" data-service="service-{{ $serviceId }}">
                                    <td class="ps-4 py-3.5">
                                        <span class="fw-bold text-dark d-block text-capitalize fs-6 mb-0.5">{{ $applicant['user']->name }}</span>
                                        <span class="badge bg-primary-subtle text-primary font-monospace px-2 py-1 fs-7 rounded">
                                            <i class="bi bi-qr-code me-1"></i>{{ $applicant['registration_code'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5">
                                        <div class="d-flex flex-column">
                                            <span class="text-dark fw-semibold mb-0.5">
                                                <i class="bi bi-card-heading text-secondary me-1.5"></i><code>{{ $applicant['user']->nik }}</code>
                                            </span>
                                            <small class="text-muted fs-7">
                                                <i class="bi bi-calendar3 me-1.5"></i>{{ $applicant['created_at']->format('d M Y - H:i') }} WIB
                                            </small>
                                        </div>
                                    </td>
                                    <td class="py-3.5">
                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 fw-bold px-2.5 py-1.5 fs-7 rounded-pill">
                                            ● {{ $serviceData['service_name'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2.5 py-1.5 fs-7 rounded-3 fw-semibold">
                                            <i class="bi bi-file-earmark-pdf-fill me-1"></i>{{ $applicant['documents']->count() }} File Diupload
                                        </span>
                                    </td>
                                    <td class="text-center pe-4 py-3.5">
                                        <div class="d-flex justify-content-center gap-2">
                                            
                                            <button type="button" class="btn btn-sm btn-outline-dark fw-bold px-3 py-1.5 rounded-3 d-inline-flex align-items-center gap-1.5 shadow-xs" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#detailModal-{{ $serviceId }}-{{ $regKey }}">
                                                <i class="bi bi-eye-fill"></i> Detail
                                            </button>

                                            @if(($applicant['status'] ?? 'pending') === 'pending')
                                                @if(!str_contains($regKey, 'OLD-'))
                                                    <form action="{{ url('/admin/approve/' . $applicant['registration_code']) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui seluruh berkas pendaftaran ini?')">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success fw-bold px-3 py-1.5 rounded-3 d-inline-flex align-items-center gap-1.5 shadow-sm shadow-success-subtle">
                                                            <i class="bi bi-patch-check-fill"></i> Setujui
                                                        </button>
                                                    </form>
                                                @endif
                                            @else
                                                <a href="{{ route('admin.print_document', $applicant['registration_code']) }}" target="_blank" class="btn btn-sm btn-warning text-dark fw-bold px-3 py-1.5 rounded-3 d-inline-flex align-items-center gap-1.5 shadow-sm shadow-warning-subtle">
                                                    <i class="bi bi-printer-fill"></i> Cetak Surat
                                                </a>
                                            @endif

                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="detailModal-{{ $serviceId }}-{{ $regKey }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg rounded-3">
                                            <div class="modal-header bg-dark text-white py-3 border-0" style="background-color: #0f172a !important;">
                                                <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
                                                    <i class="bi bi-folder2-open text-warning"></i> Detail Profil & Dokumen Kelengkapan
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                                                    <i class="bi bi-person-fill-gear"></i> Informasi Data Diri Pendaftar
                                                </h6>
                                                <div class="row g-3 bg-light rounded-3 p-3 mb-4 border border-secondary border-opacity-10 shadow-inner">
                                                    <div class="col-md-6">
                                                        <small class="text-muted d-block fs-7 text-uppercase fw-semibold mb-0.5">Nama Lengkap</small>
                                                        <span class="fw-bold text-dark text-capitalize fs-6">{{ $applicant['user']->name }}</span>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted d-block fs-7 text-uppercase fw-semibold mb-0.5">NIK KTP</small>
                                                        <span class="fw-bold text-danger fs-6 font-monospace">{{ $applicant['user']->nik }}</span>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted d-block fs-7 text-uppercase fw-semibold mb-0.5">No. Handphone / WA</small>
                                                        <span class="fw-bold text-dark fs-6">{{ $applicant['user']->phone_number }}</span>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted d-block fs-7 text-uppercase fw-semibold mb-0.5">Alamat Email</small>
                                                        <span class="fw-bold text-dark fs-6">{{ $applicant['user']->email }}</span>
                                                    </div>
                                                    <div class="col-12 border-top border-secondary border-opacity-10 pt-2.5 mt-2.5">
                                                        <small class="text-muted d-block fs-7 text-uppercase fw-semibold mb-0.5">Alamat Lengkap Rumah</small>
                                                        <span class="text-dark fw-medium">{{ $applicant['user']->address }}</span>
                                                    </div>
                                                </div>

                                                <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-2">
                                                    <i class="bi bi-file-earmark-check-fill"></i> Berkas Berhasil Diunggah
                                                </h6>
                                                <div class="list-group rounded-3 shadow-sm border border-secondary border-opacity-10">
                                                    @foreach($applicant['documents'] as $doc)
                                                        <div class="list-group-item d-flex justify-content-between align-items-center py-3 bg-white border-bottom">
                                                            <div>
                                                                <span class="d-block fw-bold text-dark mb-1">
                                                                    <i class="bi bi-pin-angle-fill text-danger me-1.5"></i>{{ $doc->requirement->name ?? 'Syarat Dokumen' }}
                                                                </span>
                                                                <small class="text-secondary font-monospace d-block" style="font-size: 0.75rem;">
                                                                    <i class="bi bi-paperclip me-1"></i>File: {{ $doc->file_name }}
                                                                </small>
                                                            </div>
                                                            <div class="btn-group shadow-sm">
                                                                <a href="{{ asset($doc->file_path) }}" target="_blank" class="btn btn-xs btn-outline-dark fw-bold px-3 d-flex align-items-center gap-1">
                                                                    <i class="bi bi-eye"></i> Lihat
                                                                </a>
                                                                <button type="button" class="btn btn-xs btn-primary fw-bold px-3 d-flex align-items-center gap-1" onclick="printFileDirectly('{{ asset($doc->file_path) }}')">
                                                                    <i class="bi bi-printer"></i> Cetak
                                                                </button>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-0 py-3">
                                                <button type="button" class="btn btn-secondary px-4 py-2 fw-bold rounded-3" data-bs-dismiss="modal">
                                                    <i class="bi bi-x-circle me-1.5"></i>Tutup Detail
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            @endforeach
                        @endforeach

                        @if(!$hasData)
                            <tr id="noDataRow">
                                <td colspan="5" class="text-center py-5 text-muted bg-light">
                                    <i class="bi bi-folder-x fs-1 d-block mb-2 text-secondary text-opacity-50"></i>
                                    <span class="fw-semibold">Belum ada dokumen pendaftaran masuk saat ini.</span>
                                </td>
                            </tr>
                        @endif
                        
                        <tr id="emptyResultRow" style="display: none;">
                            <td colspan="5" class="text-center py-5 text-danger bg-light-subtle">
                                <i class="bi bi-exclamation-triangle-fill fs-2 d-block mb-2 text-danger text-opacity-75"></i>
                                <span class="fw-bold fs-6">Data pendaftar atau layanan yang Anda cari tidak ditemukan.</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<iframe id="printIframe" style="position: absolute; width: 0; height: 0; border: 0;"></iframe>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const serviceFilter = document.getElementById("serviceFilter");
    const rows = document.querySelectorAll(".applicant-row");
    const emptyResultRow = document.getElementById("emptyResultRow");
    const noDataRow = document.getElementById("noDataRow");

    function filterTable() {
        const searchText = searchInput.value.toLowerCase().trim();
        const selectedService = serviceFilter.value;
        let visibleCount = 0;

        rows.forEach(row => {
            const rowService = row.getAttribute("data-service");
            const rowText = row.innerText.toLowerCase();

            const matchesService = (selectedService === "all" || rowService === selectedService);
            const matchesSearch = rowText.includes(searchText);

            if (matchesService && matchesSearch) {
                row.style.display = "";
                visibleCount++;
            } else {
                row.style.display = "none";
            }
        });

        // Manajemen baris kosong dinamis
        if (visibleCount === 0 && rows.length > 0) {
            emptyResultRow.style.display = "";
            if(noDataRow) noDataRow.style.display = "none";
        } else {
            emptyResultRow.style.display = "none";
        }
    }

    searchInput.addEventListener("input", filterTable);
    serviceFilter.addEventListener("change", filterTable);
});

function printFileDirectly(fileUrl) {
    const iframe = document.getElementById('printIframe');
    iframe.src = fileUrl;
    
    iframe.onload = function() {
        try {
            const iframeDoc = iframe.contentWindow.document;
            const style = iframeDoc.createElement('style');
            style.textContent = `
                @page { margin: 0; }
                body { margin: 1cm; }
            `;
            iframeDoc.head.appendChild(style);

            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        } catch (e) {
            window.open(fileUrl, '_blank');
        }
    };
}
</script>

<style>
    .fs-7 { font-size: 0.75rem !important; }
    .py-3\.5 { padding-top: 0.95rem !important; padding-bottom: 0.95rem !important; }
    .btn-xs { padding: 0.25rem 0.6rem; font-size: 0.75rem; border-radius: 0.375rem; }
    .shadow-xs { box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .table-hover tbody tr:hover { background-color: rgba(248, 249, 250, 0.85) !important; }
</style>
@endsection