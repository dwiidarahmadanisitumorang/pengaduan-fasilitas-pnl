<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            if (!Schema::hasColumn('laporans', 'nim')) {
                $table->string('nim')->after('nama_pengadu')->nullable();
            }
            if (!Schema::hasColumn('laporans', 'no_hp')) {
                $table->string('no_hp')->after('nim')->nullable();
            }
            if (!Schema::hasColumn('laporans', 'lokasi')) {
                $table->string('lokasi')->nullable();
            }
            if (!Schema::hasColumn('laporans', 'jenis_fasilitas')) {
                $table->string('jenis_fasilitas')->nullable();
            }
            if (!Schema::hasColumn('laporans', 'deskripsi')) {
                $table->text('deskripsi')->nullable();
            }
            if (!Schema::hasColumn('laporans', 'status')) {
                $table->string('status')->default('Belum Diproses');
            }
            if (!Schema::hasColumn('laporans', 'tanggal')) {
                $table->date('tanggal')->nullable();
            }
            if (!Schema::hasColumn('laporans', 'foto')) {
                $table->string('foto')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropColumn([
                'nim',
                'no_hp',
                'lokasi',
                'jenis_fasilitas',
                'deskripsi',
                'status',
                'tanggal',
                'foto'
            ]);
        });
    }
};
