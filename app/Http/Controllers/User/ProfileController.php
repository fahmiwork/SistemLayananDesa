<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
{
    $user = Auth::user();

    // Ambil dokumen beserta relasi langsung ke service dan requirement
    $documents = UserDocument::with(['service', 'requirement'])
        ->where('user_id', $user->id)
        ->latest()
        ->get();

    $groupedServices = [];

    foreach ($documents as $doc) {
        // AMBIL MURNI DARI TABEL SERVICES KOLOM service_name LEWAT service_id
        if ($doc->service) {
            $serviceName = $doc->service->service_name; // Mengambil kolom service_name dari tabel services
            $serviceId = $doc->service->id;
        } else {
            // Cadangan jika ada data lama yang service_id-nya kosong atau tidak sinkron
            $serviceId = $doc->service_id ?? 'umum';
            $serviceName = 'Layanan Tidak Diketahui';
        }
        
        // Membuat kunci kelompok transaksi berdasarkan nomor registrasi
        $regKey = $doc->registration_code ?? ('OLD-' . $serviceId);

        // 1. Kelompokkan berdasarkan ID Layanan Utama dari database
        if (!isset($groupedServices[$serviceId])) {
            $groupedServices[$serviceId] = [
                'service_name'  => $serviceName,
                'registrations' => []
            ];
        }

        // 2. Kelompokkan berdasarkan Transaksi Nomor Registrasi (REG)
        if (!isset($groupedServices[$serviceId]['registrations'][$regKey])) {
            $groupedServices[$serviceId]['registrations'][$regKey] = [
                'registration_code' => $doc->registration_code ?? 'Pendaftaran Lama',
                'created_at'        => $doc->created_at,
                'files'             => collect()
            ];
        }

        // Masukkan file dokumen ke dalam kelompok transaksi
        $groupedServices[$serviceId]['registrations'][$regKey]['files']->push($doc);
    }

    return view('user.profile', compact('groupedServices', 'user'));
}

}
