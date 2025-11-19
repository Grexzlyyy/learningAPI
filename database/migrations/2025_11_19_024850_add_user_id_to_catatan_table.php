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
        Schema::table('catatan', function (Blueprint $table) {
            // Tambahkan baris ini
            $table->unsignedBigInteger('user_id')->after('id')->nullable(); 

            // Ini opsional, tapi bagus: membuat foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('catatan', function (Blueprint $table) {
            // Ini untuk membatalkan (rollback)
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });     
    }
};