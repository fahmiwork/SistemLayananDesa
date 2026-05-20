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
        Schema::table('users', function (Blueprint $table) {
            // Cek dan buat masing-masing kolom secara mandiri agar tidak saling mengunci
            
            if (!Schema::hasColumn('users', 'birth_place')) {
                $table->string('birth_place')->nullable()->after('password');
            }
            
            if (!Schema::hasColumn('users', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('birth_place');
            }
            
            if (!Schema::hasColumn('users', 'gender')) {
                $table->string('gender')->nullable()->after('birth_date');
            }
            
            if (!Schema::hasColumn('users', 'job')) {
                $table->string('job')->nullable()->after('gender');
            }
            
            if (!Schema::hasColumn('users', 'religion')) {
                $table->string('religion')->nullable()->after('job');
            }

            // Kolom address tidak akan dibuat ulang karena di database kamu sudah ada
            if (!Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('religion');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom hanya jika kolom tersebut ada saat rollback
            $columns = ['birth_place', 'birth_date', 'gender', 'job', 'religion'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};