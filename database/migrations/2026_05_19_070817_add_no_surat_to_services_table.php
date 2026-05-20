<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Menambahkan kolom no_surat setelah kolom service_name
            // nullable() diberikan agar data layanan lama yang sudah ada tidak error
            $table->string('no_surat')->nullable()->after('service_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Menghapus kembali kolom jika dilakukan rollback
            $table->dropColumn('no_surat');
        });
    }
};