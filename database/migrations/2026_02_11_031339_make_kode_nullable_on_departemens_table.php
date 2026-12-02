<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('departemens', function (Blueprint $table) {
            // jadikan nullable (butuh doctrine/dbal sudah terpasang - kamu sudah install)
            $table->string('kode')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('departemens', function (Blueprint $table) {
            $table->string('kode')->nullable(false)->change();
        });
    }
};
