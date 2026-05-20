<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Facade ini sudah di-import dengan benar

class DashboardController extends Controller
{
    public function index() 
    {
        // Menggunakan Auth::id() agar VS Code Intelephense tidak merah lagi
        $userId = Auth::id(); 

        // Hitung data dokumen berdasarkan user yang sedang login
        $totalFiles    = UserDocument::where('user_id', $userId)
                                ->distinct('registration_code')
                                ->count('registration_code');
        // Berkas Unik yang Sedang Proses
        $pendingFiles  = UserDocument::where('user_id', $userId)
                                    ->where('status', 'pending')
                                    ->distinct('registration_code')
                                    ->count('registration_code');

        // Berkas Unik yang Disetujui
        $approvedFiles = UserDocument::where('user_id', $userId)
                                    ->where('status', 'disetujui')
                                    ->distinct('registration_code')
                                    ->count('registration_code');
        // $pendingFiles  = UserDocument::where('user_id', $userId)->where('status', 'pending')->count();
        // $approvedFiles = UserDocument::where('user_id', $userId)->where('status', 'disetujui')->count();

        // Mengembalikan view ke halaman dashboard
        return view('user.dashboard.index', compact('totalFiles', 'pendingFiles', 'approvedFiles'));
    }
}