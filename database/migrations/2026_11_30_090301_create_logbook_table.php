<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logbook', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $table->date('tanggal');
            $table->text('kegiatan');
            $table->enum('status', ['menunggu', 'disetujui', 'perbaikan'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
            $table->unique(['pengajuan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logbook');
    }
};