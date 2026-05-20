<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class ServiceRequirement extends Model
{
    use HasFactory;

    // Tambahkan baris ini untuk mengizinkan kolom diisi oleh Controller
    protected $fillable = [
        'name', 
        'allowed_extensions', 
        'max_size_kb'
    ];
    // Tambahkan ini agar model tahu kalau syarat ini milik sebuah layanan
    public function service()
    {
        // Parameter kedua adalah foreign key 'service_id' yang ada di tabel Anda
        return $this->belongsTo(Service::class, 'service_id');
    }
}