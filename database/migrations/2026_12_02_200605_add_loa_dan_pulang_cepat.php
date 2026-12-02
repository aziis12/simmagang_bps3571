<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->string('file_loa')->nullable();
        });

        Schema::table('absensi', function (Blueprint $table) {
            $table->string('pulang_cepat')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropColumn('file_loa');
        });

        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn('pulang_cepat');
        });
    }
};