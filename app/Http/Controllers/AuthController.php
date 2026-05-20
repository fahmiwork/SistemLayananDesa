<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister() { return view('auth.register'); }

public function register(Request $request)
{
    // 1. Validasi Input Form dengan Aturan yang Sesuai
    $request->validate([
        'name'         => 'required|string|max:255',
        'email'        => 'required|string|email|max:255|unique:users',
        'nik'          => 'required|string|digits:16|unique:users', // Digits:16 memastikan wajib angka & pas 16 digit
        'phone_number' => 'required|string|max:15',
        'address'      => 'required|string',
        'birth_place'  => 'required|string|max:255',
        'birth_date'   => 'required|date', // Diganti ke date agar format tanggalnya valid
        'gender'       => 'required|string|in:Laki-Laki,Perempuan',
        'job'          => 'required|string|max:255',
        'religion'     => 'required|string|max:255',
        'password'     => 'required|string|min:8|confirmed',
    ], [
        // Pesan error kustom bahasa Indonesia
        'email.unique'        => 'Email sudah terdaftar di sistem!',
        'nik.unique'          => 'NIK KTP sudah terdaftar di sistem!',
        'nik.digits'          => 'NIK KTP wajib berupa 16 digit angka!',
        'password.confirmed'  => 'Konfirmasi password yang Anda masukkan tidak cocok!',
        'password.min'        => 'Password minimal harus berjumlah 8 karakter!',
        'gender.in'           => 'Pilihan jenis kelamin tidak valid!',
    ]);

    try {
        // 2. Simpan data user baru ke database
        $user = User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'nik'          => $request->nik,
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
            'birth_place'  => $request->birth_place,
            'birth_date'   => $request->birth_date,
            'gender'       => $request->gender,
            'job'          => $request->job,
            'religion'     => $request->religion,
            'password'     => Hash::make($request->password),
            'role'         => 'user', // Default role sebagai warga/user biasa
        ]);

        // 3. Login otomatis jika proses pembuatan berhasil
        Auth::login($user);
        
        return redirect()->route('user.services')->with('success', 'Selamat, registrasi akun Anda berhasil!');

    } catch (\Exception $e) {
        // Jika ada masalah tak terduga pada query database, tampilkan pesan errornya
        return redirect()->back()
            ->withInput($request->except('password', 'password_confirmation'))
            ->withErrors(['error' => 'Gagal menyimpan ke database: ' . $e->getMessage()]);
    }
}
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard.index');
            }
            return redirect()->route('user.dashboard.index');
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }



    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}