<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rekan_teknisi', function (Blueprint $table) {
            $table->boolean('is_admin')->default(0); // 1 = admin, 0 = teknisi biasa
        });
    }

    public function down(): void
    {
        Schema::table('rekan_teknisi', function (Blueprint $table) {
            $table->dropColumn('is_admin');
        });
    }
};
