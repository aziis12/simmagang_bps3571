<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('pengajuan', 'unit_kerja_id')) {
            Schema::table('pengajuan', function (Blueprint $table) {
                $table->dropForeign(['unit_kerja_id']);
                $table->dropColumn('unit_kerja_id');
            });
        }

        Schema::dropIfExists('unit_kerja');
    }

    public function down(): void
    {
        if (! Schema::hasTable('unit_kerja')) {
            Schema::create('unit_kerja', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('pengajuan', 'unit_kerja_id')) {
            Schema::table('pengajuan', function (Blueprint $table) {
                $table->foreignId('unit_kerja_id')
                    ->nullable()
                    ->after('periode_magang_id')
                    ->constrained('unit_kerja')
                    ->nullOnDelete();
            });
        }
    }
};
