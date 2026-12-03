<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Mengecek dulu apakah tabel 'pengaduans' sudah ada atau belum
        if (Schema::hasTable('pengaduans')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                if (!Schema::hasColumn('pengaduans', 'jenis_fasilitas')) {
                    $table->string('jenis_fasilitas')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengaduans')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                if (Schema::hasColumn('pengaduans', 'jenis_fasilitas')) {
                    $table->dropColumn('jenis_fasilitas');
                }
            });
        }
    }
};