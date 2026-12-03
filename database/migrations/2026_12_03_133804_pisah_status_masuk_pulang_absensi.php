<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->enum('status_masuk', ['tepat', 'terlambat'])->nullable();
            $table->enum('status_pulang', ['normal', 'cepat'])->nullable();
        });

        DB::table('absensi')
            ->where('status', 'terlambat')
            ->orWhere('status_awal', 'terlambat')
            ->update(['status_masuk' => 'terlambat']);

        DB::table('absensi')
            ->whereNotNull('jam_masuk')
            ->whereNull('status_masuk')
            ->update(['status_masuk' => 'tepat']);

        DB::table('absensi')->where('status', 'terlambat')->update(['status' => 'hadir']);
        DB::table('absensi')->where('status_awal', 'terlambat')->update(['status_awal' => 'hadir']);

        DB::table('absensi')
            ->whereNotNull('jam_pulang')
            ->whereNotNull('pulang_cepat')
            ->update(['status_pulang' => 'cepat']);

        DB::table('absensi')
            ->whereNotNull('jam_pulang')
            ->whereNull('pulang_cepat')
            ->update(['status_pulang' => 'normal']);

        Schema::table('absensi', function (Blueprint $table) {
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpa'])->default('hadir')->change();
        });
    }

    public function down(): void
    {
        Schema::table('absensi', function (Blueprint $table) {
            $table->enum('status', ['hadir', 'terlambat', 'sakit', 'izin', 'alpa'])->default('hadir')->change();
        });

        DB::table('absensi')
            ->where('status', 'hadir')
            ->where('status_masuk', 'terlambat')
            ->update(['status' => 'terlambat']);

        Schema::table('absensi', function (Blueprint $table) {
            $table->dropColumn(['status_masuk', 'status_pulang']);
        });
    }
};