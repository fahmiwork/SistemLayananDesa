<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_documents', function (Blueprint $table) {
            $table->id();
            // Menyimpan ID layanan yang didaftar
            $table->foreignId('service_id')->constrained()->onDelete('cascade');
            // Menyimpan ID form file/persyaratan yang diisi
            $table->foreignId('service_requirement_id')->constrained()->onDelete('cascade');
            // Informasi file
            $table->string('file_name'); // Nama asli file
            $table->string('file_path'); // Path/lokasi file di storage
            $table->string('user_identifier')->nullable(); // Bisa diisi ID User jika ada fitur login, atau nama pendaftar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_documents');
    }
};