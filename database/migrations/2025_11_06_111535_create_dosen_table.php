<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('dosen', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('nip', 20)->unique();
            $table->string('nidn', 20)->nullable();
            $table->string('jabatan', 100);
            $table->string('no_hp', 15)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('dosen');
    }
};
