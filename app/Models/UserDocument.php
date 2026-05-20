<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDocument extends Model
{
    protected $fillable = [
        'service_id', 
        'service_requirement_id', 
        'user_id', // Berubah dari user_identifier
        'registration_code',
        'file_name', 
        'file_path',
        'uploaded_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

// 1. Relasi LANGSUNG ke tabel services sesuai penjelasan kamu
    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    // 2. Relasi ke tabel syarat dokumen (untuk memunculkan nama syarat seperti KTP, KKa, dll)
    public function requirement()
    {
        return $this->belongsTo(ServiceRequirement::class, 'service_requirement_id');
    }
}