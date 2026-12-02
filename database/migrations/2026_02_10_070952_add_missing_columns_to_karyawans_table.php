<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {

            if (!Schema::hasColumn('karyawans', 'jabatan')) {
                $table->string('jabatan', 150)->nullable()->after('nama');
            }

            if (!Schema::hasColumn('karyawans', 'gelar')) {
                $table->string('gelar', 100)->nullable()->after('jabatan');
            }

            // status 0/1 (aktif/nonaktif) — kalau belum ada
            if (!Schema::hasColumn('karyawans', 'status')) {
                $table->tinyInteger('status')->default(1)->after('gelar');
            }

            // foto path — kalau belum ada
            if (!Schema::hasColumn('karyawans', 'foto')) {
                $table->string('foto')->nullable()->after('status');
            }

            // foreign key bidang/departemen — kalau belum ada
            if (!Schema::hasColumn('karyawans', 'departemen_id')) {
                $table->unsignedBigInteger('departemen_id')->nullable()->after('foto');
            }
        });
    }

    public function down(): void
    {
        Schema::table('karyawans', function (Blueprint $table) {

            if (Schema::hasColumn('karyawans', 'departemen_id')) {
                $table->dropColumn('departemen_id');
            }

            if (Schema::hasColumn('karyawans', 'foto')) {
                $table->dropColumn('foto');
            }

            if (Schema::hasColumn('karyawans', 'status')) {
                $table->dropColumn('status');
            }

            if (Schema::hasColumn('karyawans', 'gelar')) {
                $table->dropColumn('gelar');
            }

            if (Schema::hasColumn('karyawans', 'jabatan')) {
                $table->dropColumn('jabatan');
            }
        });
    }
};
