<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    protected $fillable = ['service_name', 'no_surat', 'description'];

    public function requirements(): BelongsToMany
    {
        // Tambahkan 'service_requirement_service' sebagai parameter kedua
        return $this->belongsToMany(ServiceRequirement::class, 'service_requirement_service');
    }
}