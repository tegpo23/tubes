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
            // Kita tambahkan 2 kolom baru di sini:
            $table->string('role')->default('user'); // Kolom Role
            $table->string('username')->unique()->after('name'); // Kolom Username
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kedua kolom jika di-rollback
            $table->dropColumn(['role', 'username']);
        });
    }
};