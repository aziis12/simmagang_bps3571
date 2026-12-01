<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['hadir', 'terlambat'])->default('hadir');

            $table->time('jam_masuk')->nullable();
            $table->decimal('latitude_masuk', 10, 7)->nullable();
            $table->decimal('longitude_masuk', 10, 7)->nullable();
            $table->unsignedInteger('jarak_masuk')->nullable();
            $table->unsignedInteger('akurasi_masuk')->nullable();
            $table->string('ip_masuk', 45)->nullable();
            $table->enum('lokasi_masuk', ['valid', 'toleransi', 'luar', 'tidak_tersedia'])->nullable();
            $table->string('alasan_masuk')->nullable();

            $table->time('jam_pulang')->nullable();
            $table->decimal('latitude_pulang', 10, 7)->nullable();
            $table->decimal('longitude_pulang', 10, 7)->nullable();
            $table->unsignedInteger('jarak_pulang')->nullable();
            $table->unsignedInteger('akurasi_pulang')->nullable();
            $table->string('ip_pulang', 45)->nullable();
            $table->enum('lokasi_pulang', ['valid', 'toleransi', 'luar', 'tidak_tersedia'])->nullable();
            $table->string('alasan_pulang')->nullable();

            $table->string('catatan_sistem')->nullable();
            $table->timestamps();
            $table->unique(['pengajuan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};