<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Membuat tabel rekan_teknisi
     */
    public function up(): void
    {
        Schema::create('rekan_teknisi', function (Blueprint $table) {
            $table->id(); // Primary key auto increment
            $table->string('nama'); // Nama teknisi
            $table->string('email')->unique(); // Email teknisi, tidak boleh duplikat
            $table->string('no_hp')->nullable(); // Nomor HP, boleh kosong
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * Menghapus tabel rekan_teknisi jika migasi di-rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('rekan_teknisi');
    }
};
