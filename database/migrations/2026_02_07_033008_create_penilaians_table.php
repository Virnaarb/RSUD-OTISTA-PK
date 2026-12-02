<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bidang_id')->constrained('departemens')->cascadeOnDelete();

            // identitas perangkat / anti spam harian
            $table->string('device_id', 100);
            $table->string('ip_hash', 64);

            $table->text('saran')->nullable();
            $table->date('tanggal');

            $table->timestamps();

            $table->unique(['bidang_id', 'device_id', 'tanggal'], 'uniq_vote_per_device_per_day');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
