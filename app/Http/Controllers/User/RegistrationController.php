<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    // Menampilkan daftar layanan di halaman depan user
    public function index()
    {
        $services = Service::with('requirements')->get();
        return view('user.index', compact('services'));
    }

    // Form upload dokumen berdasarkan layanan pilihan
    public function createForm($id)
    {
        $service = Service::with('requirements')->findOrFail($id);
        return view('user.form', compact('service'));
    }

    // Proses kirim berkas pendaftaran
    public function storeForm(Request $request, int $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'attachments'   => 'required|array',
            'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $registrationCode = 'REG-' . date('Ymd') . '-' . strtoupper(uniqid());

        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $requirementId => $file) {
                $originalName = $file->getClientOriginalName();
                $fileName = time() . '_' . uniqid() . '_' . $originalName;
                
                $file->move(public_path('berkas_pendaftaran'), $fileName);

                UserDocument::create([
                    'service_id'             => $service->id,
                    'service_requirement_id' => $requirementId,
                    'user_id'                => Auth::id(),
                    'registration_code'      => $registrationCode,
                    'file_name'              => $originalName,
                    'file_path'              => 'berkas_pendaftaran/' . $fileName,
                ]);
            }
        }

        return redirect()->route('user.profile')->with('success', 'Berkas berhasil dikirim!');
    }
}