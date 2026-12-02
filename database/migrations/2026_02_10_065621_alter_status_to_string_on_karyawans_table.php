<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {
            $table->string('status', 20)->default('aktif')->change();
        });

        // Kalau sebelumnya ada data angka 1/0, convert jadi aktif/nonaktif
        // Aman dijalankan walau status sudah string (akan abaikan yang tidak cocok)
        DB::table('karyawans')->where('status', '1')->update(['status' => 'aktif']);
        DB::table('karyawans')->where('status', '0')->update(['status' => 'nonaktif']);
    }

    public function down(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {
            $table->tinyInteger('status')->default(1)->change();
        });
    }
};
