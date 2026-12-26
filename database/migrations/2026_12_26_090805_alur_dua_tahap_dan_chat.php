<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->enum('status', ['diajukan', 'diproses', 'booking', 'cek_berkas', 'diterima', 'ditolak', 'hangus'])
                ->default('diajukan')->change();
            $table->string('file_surat')->nullable()->change();
            $table->date('batas_berkas')->nullable();
        });

        Schema::create('pesan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pengirim_id')->constrained('users')->cascadeOnDelete();
            $table->text('isi');
            $table->timestamp('dibaca_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan');

        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropColumn('batas_berkas');
        });
    }
};