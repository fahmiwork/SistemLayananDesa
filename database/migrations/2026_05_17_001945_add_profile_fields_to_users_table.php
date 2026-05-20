<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nik', 16)->unique()->nullable()->after('email');
            $table->text('address')->nullable()->after('nik');
            $table->string('phone_number', 15)->nullable()->after('address');
            $table->enum('role', ['admin', 'user'])->default('user')->after('phone_number'); // Untuk memisahkan hak akses
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nik', 'address', 'phone_number', 'role']);
        });
    }
};