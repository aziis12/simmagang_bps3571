<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->text('deskripsi_projek')->nullable();
        });

        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropColumn('file_rencana_projek');
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan', function (Blueprint $table) {
            $table->string('file_rencana_projek')->nullable();
            $table->dropColumn('deskripsi_projek');
        });
    }
};