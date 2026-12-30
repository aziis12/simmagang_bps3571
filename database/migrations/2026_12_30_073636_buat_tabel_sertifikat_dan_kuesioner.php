<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->unique()->constrained('pengajuan')->cascadeOnDelete();
            $table->string('file')->nullable();
            $table->timestamp('diingatkan_pada')->nullable();
            $table->timestamp('kuesioner_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('pertanyaan', function (Blueprint $table) {
            $table->id();
            $table->string('untuk');
            $table->string('jenis');
            $table->string('teks');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('jawaban', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $table->foreignId('pertanyaan_id')->constrained('pertanyaan')->cascadeOnDelete();
            $table->unsignedTinyInteger('nilai')->nullable();
            $table->text('isian')->nullable();
            $table->timestamps();
            $table->unique(['pengajuan_id', 'pertanyaan_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jawaban');
        Schema::dropIfExists('pertanyaan');
        Schema::dropIfExists('sertifikat');
    }
};