<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('user_documents', function (Blueprint $table) {
        // Default 'pending', bisa berubah jadi 'approved' atau 'rejected'
        $table->string('status')->default('pending')->after('registration_code');
    });
}

public function down()
{
    Schema::table('user_documents', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}
};
