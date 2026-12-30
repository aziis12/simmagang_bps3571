<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Index baru dibuat dulu, supaya MySQL tetap punya index untuk foreign key pengajuan_id.
        Schema::table('logbook', function (Blueprint $table) {
            $table->index(['pengajuan_id', 'tanggal']);
        });

        Schema::table('logbook', function (Blueprint $table) {
            $table->dropUnique(['pengajuan_id', 'tanggal']);
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->foreignId('pegawai_id')->nullable()->constrained('pegawai')->nullOnDelete();
            $table->text('hasil')->nullable();
        });

        // Logbook sekarang diisi sepanjang hari, jadi jam buka bawaan 16.00 dimajukan.
        DB::table('periode_magang')
            ->where('buka_logbook', 'like', '16:00%')
            ->update(['buka_logbook' => '07:00']);
    }

    public function down(): void
    {
        Schema::table('logbook', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pegawai_id');
            $table->dropColumn(['jam_mulai', 'jam_selesai', 'hasil']);
        });

        Schema::dropIfExists('pegawai');
    }
};