<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('penilaian_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('penilaian_id');
            $table->unsignedBigInteger('karyawan_id');
            $table->enum('nilai', ['baik', 'biasa', 'buruk']);
            $table->timestamps();

            $table->foreign('penilaian_id')->references('id')->on('penilaians')->cascadeOnDelete();
            $table->foreign('karyawan_id')->references('id')->on('karyawans')->cascadeOnDelete();

            $table->index(['penilaian_id']);
            $table->index(['karyawan_id']);
            $table->index(['nilai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian_details');
    }
};
