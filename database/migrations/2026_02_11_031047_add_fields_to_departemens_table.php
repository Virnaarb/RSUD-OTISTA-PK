<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('departemens', function (Blueprint $table) {
            if (!Schema::hasColumn('departemens', 'slug')) {
                $table->string('slug')->unique()->after('nama');
            }
            if (!Schema::hasColumn('departemens', 'icon')) {
                $table->string('icon')->nullable()->after('slug');
            }
            if (!Schema::hasColumn('departemens', 'tipe')) {
                $table->string('tipe')->nullable()->after('icon');
            }
            if (!Schema::hasColumn('departemens', 'urutan')) {
                $table->integer('urutan')->default(0)->after('tipe');
            }
        });
    }

    public function down(): void
    {
        Schema::table('departemens', function (Blueprint $table) {
            if (Schema::hasColumn('departemens', 'urutan')) $table->dropColumn('urutan');
            if (Schema::hasColumn('departemens', 'tipe')) $table->dropColumn('tipe');
            if (Schema::hasColumn('departemens', 'icon')) $table->dropColumn('icon');
            if (Schema::hasColumn('departemens', 'slug')) $table->dropColumn('slug');
        });
    }
};
