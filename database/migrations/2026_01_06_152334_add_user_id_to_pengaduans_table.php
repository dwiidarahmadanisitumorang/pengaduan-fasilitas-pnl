
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Periksa apakah kolom user_id sudah ada
        if (!Schema::hasColumn('pengaduans', 'user_id')) {
            Schema::table('pengaduans', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')
                    ->nullable()
                    ->after('status');
            });
        }

        // Periksa apakah foreign key user_id sudah ada
        $foreignKeyExists = DB::selectOne("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'pengaduans'
              AND COLUMN_NAME = 'user_id'
              AND REFERENCED_TABLE_NAME = 'users'
            LIMIT 1
        ");

        // Tambahkan foreign key jika belum ada
        if (!$foreignKeyExists) {
            Schema::table('pengaduans', function (Blueprint $table) {
                $table->foreign('user_id')
                    ->references('id')
                    ->on('users')
                    ->onDelete('set null');
            });
        }
    }

    public function down(): void
    {
        // Hapus foreign key dan kolom jika tersedia
        if (Schema::hasColumn('pengaduans', 'user_id')) {
            $foreignKeyExists = DB::selectOne("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'pengaduans'
                  AND COLUMN_NAME = 'user_id'
                  AND REFERENCED_TABLE_NAME = 'users'
                LIMIT 1
            ");

            if ($foreignKeyExists) {
                Schema::table('pengaduans', function (Blueprint $table) {
                    $table->dropForeign(['user_id']);
                });
            }

            Schema::table('pengaduans', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }
};
