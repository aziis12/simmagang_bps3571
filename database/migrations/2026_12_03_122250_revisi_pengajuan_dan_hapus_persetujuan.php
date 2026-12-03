<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('pengajuan')->where('status', 'revisi')->update(['status' => 'ditolak']);

        Schema::table('pengajuan', function (Blueprint $table) {
            $table->enum('status', ['diajukan', 'diproses', 'diterima', 'ditolak'])->default('diajukan')->change();
        });

        if (Schema::hasColumn('pengajuan', 'setuju_lokasi_pada')) {
            Schema::table('pengajuan', function (Blueprint $table) {
                $table->dropColumn('setuju_lokasi_pada');
            });
        }
    }

    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->enum('status', ['diajukan', 'diproses', 'revisi', 'diterima', 'ditolak'])->default('diajukan')->change();
            $table->timestamp('setuju_lokasi_pada')->nullable();
        });
    }
};