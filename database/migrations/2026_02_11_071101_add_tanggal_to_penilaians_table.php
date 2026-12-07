<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Kolom 'tanggal' sudah dibuat di create_penilaians_table,
        // jadi hanya tambahkan kalau belum ada (biar migrate di DB baru tidak error).
        if (Schema::hasColumn('penilaians', 'tanggal')) {
            return;
        }

        Schema::table('penilaians', function (Blueprint $table) {
            $table->date('tanggal')->nullable(); // jangan pakai after()
        });
    }

    public function down(): void
    {
        Schema::table('penilaians', function (Blueprint $table) {
            $table->dropColumn('tanggal');
        });
    }
};
