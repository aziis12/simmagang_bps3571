<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->enum('status', ['diajukan', 'diproses', 'booking', 'cek_berkas', 'diterima', 'ditolak', 'hangus', 'dibatalkan'])
                ->default('diajukan')->change();
            $table->string('alasan_batal')->nullable();
            $table->timestamp('dibatalkan_pada')->nullable();
        });
    }

    public function down(): void
    {
        DB::table('pengajuan')->where('status', 'dibatalkan')->update(['status' => 'ditolak']);

        Schema::table('pengajuan', function (Blueprint $table) {
            $table->enum('status', ['diajukan', 'diproses', 'booking', 'cek_berkas', 'diterima', 'ditolak', 'hangus'])
                ->default('diajukan')->change();
            $table->dropColumn(['alasan_batal', 'dibatalkan_pada']);
        });
    }
};