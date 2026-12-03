<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Set default 'mahasiswa' untuk kolom role
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa')->change();
        });
    }

    public function down(): void
    {
        // Kembalikan tanpa default
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default(null)->change();
        });
    }
};
