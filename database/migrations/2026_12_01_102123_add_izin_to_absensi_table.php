<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->enum('status', ['hadir', 'terlambat', 'sakit', 'izin', 'alpa'])->default('hadir')->change();
            $table->string('keterangan')->nullable();
            $table->string('file_bukti')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn(['keterangan', 'file_bukti']);
        });
    }
};