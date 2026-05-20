<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceRequirement;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::with('requirements')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        $requirements = ServiceRequirement::all();
        return view('admin.services.create', compact('requirements'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'no_surat' => 'nullable|string',
            'requirements' => 'required|array',
            'requirements.*' => 'exists:service_requirements,id',
        ]);

        $service = Service::create([
            'service_name' => $request->service_name,
            'no_surat' => $request->no_surat,
            'description' => $request->description,
        ]);

        // Pasangkan form file ke dalam layanan (bisa lebih dari 1)
        $service->requirements()->attach($request->requirements);

        return redirect()->route('admin.services.index')->with('success', 'Layanan Baru berhasil disimpan!');
    }
// FITUR EDIT (Menampilkan halaman edit layanan beserta checkbox-nya)
    public function edit($id)
    {
        $service = Service::with('requirements')->findOrFail($id);
        $requirements = ServiceRequirement::all();
        
        // Mengambil array ID persyaratan yang sudah dicentang sebelumnya pada layanan ini
        $selectedRequirements = $service->requirements->pluck('id')->toArray();

        return view('admin.services.edit', compact('service', 'requirements', 'selectedRequirements'));
    }

    // FITUR UPDATE LAYANAN
    public function update(Request $request, $id)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'no_surat' => 'nullable|string',
            'description' => 'nullable|string',
            'requirements' => 'required|array',
            'requirements.*' => 'exists:service_requirements,id',
        ]);

        $service = Service::findOrFail($id);
        $service->update([
            'service_name' => $request->service_name,
            'no_surat' => $request->no_surat,
            'description' => $request->description,
        ]);

        // Menggunakan sync() agar relasi di tabel pivot otomatis diperbarui (yang baru ditambah, yang tidak dicentang dihapus)
        $service->requirements()->sync($request->requirements);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    // FITUR DELETE LAYANAN
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete(); // Karena di migration menggunakan onDelete('cascade'), relasi pivot otomatis ikut terhapus

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus!');
    }

    public function adminIncomingDocuments()
    {
        // Ambil semua berkas pendaftaran beserta data user dan service pendukung
        $documents = UserDocument::with(['user', 'requirement', 'service'])->latest()->get();

        $groupedServices = [];

        foreach ($documents as $doc) {
            // Lewati jika data service atau user kosong/dihapus
            if (!$doc->service || !$doc->user) {
                continue;
            }

            $serviceId = $doc->service_id;
            
            // Menggunakan kode registrasi unik sebagai pemisah transaksi
            $regKey = $doc->registration_code ?? ('OLD-USR-' . $doc->user_id);

            if (!isset($groupedServices[$serviceId])) {
                $groupedServices[$serviceId] = [
                    'service_name' => $doc->service->service_name, 
                    'applicants'   => []
                ];
            }

            if (!isset($groupedServices[$serviceId]['applicants'][$regKey])) {
                $groupedServices[$serviceId]['applicants'][$regKey] = [
                    'user'              => $doc->user,
                    'registration_code' => $doc->registration_code ?? 'Pendaftaran Lama',
                    'created_at'        => $doc->created_at,
                    'status'            => $doc->status ?? 'pending', 
                    'documents'         => collect()
                ];
            }

            $groupedServices[$serviceId]['applicants'][$regKey]['documents']->push($doc);
        }

        return view('admin.documents.index', compact('groupedServices'));
    }
    public function printDocument($reg_code)
    {
        $document = UserDocument::with(['user', 'service'])->where('registration_code', $reg_code)->firstOrFail();
        $user = $document->user;
        $service = $document->service;

        // Pemetaan nama bulan ke bahasa Indonesia secara manual agar aman di semua OS server
        $bulanIndo = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        
        // Menghasilkan format: 19 Mei 2026
        $hariIni = date('d') . ' ' . $bulanIndo[(int)date('m')] . ' ' . date('Y');

        $data = [
            'nama'            => $user->name,
            'tempat_lahir'    => $user->birth_place ?? 'Panton Labu',
            'tanggal_lahir'   => $user->birth_date ? date('d F Y', strtotime($user->birth_date)) : '25 Nopember 1977',
            'jenis_kelamin'   => $user->gender ?? 'Laki-Laki',
            'pekerjaan'       => $user->job ?? 'Wiraswasta',
            'agama'           => $user->religion ?? 'Islam',
            'alamat'          => $user->address ?? 'Gampong Lamdaya Kecamatan Ingin Jaya Kabupaten Aceh Besar',
            'nomor_surat' => ($service->no_surat ?? '126 /X/SKBB/LDY/') .'/'.date('m').'/'.date('Y'),
            
            // UPDATE: Tanggal cetak hari ini menggunakan format Indonesia murni
            'tanggal_cetak'   => $hariIni, 
            'nama_layanan'    => $service ? $service->service_name : 'Keperluan Terkait'
        ];

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.documents.print_skbb', $data)->setPaper('a4', 'portrait');
        return $pdf->stream('Surat_Keterangan_' . $reg_code . '.pdf');
    }

    /**
     * PERBAIKAN BARU: Proses Aksi Tombol Setujui Berkas Pendaftar
     * Mengubah seluruh berkas dalam satu kode registrasi menjadi 'disetujui'
     */
    public function approveRegistration($reg_code)
    {
        try {
            // Ambil semua dokumen yang memiliki kode registrasi tersebut
            $documents = UserDocument::where('registration_code', $reg_code)->get();

            if ($documents->isEmpty()) {
                return redirect()->back()->with('error', 'Data pendaftaran tidak ditemukan.');
            }

            // Update status semua dokumen dengan kode registrasi tersebut menjadi disetujui
            UserDocument::where('registration_code', $reg_code)->update([
                'status' => 'disetujui'
            ]);

            return redirect()->back()->with('success', 'Berkas pendaftaran berhasil disetujui!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyetujui berkas: ' . $e->getMessage());
        }
    }
}