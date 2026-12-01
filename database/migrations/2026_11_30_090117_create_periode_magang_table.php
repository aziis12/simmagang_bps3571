<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_magang', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->unsignedInteger('kuota')->nullable();
            $table->time('batas_masuk')->default('08:35');
            $table->time('buka_pulang')->default('16:00');
            $table->time('buka_logbook')->default('16:00');
            $table->unsignedInteger('radius_meter')->default(200);
            $table->unsignedInteger('toleransi_meter')->default(100);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_magang');
    }
};