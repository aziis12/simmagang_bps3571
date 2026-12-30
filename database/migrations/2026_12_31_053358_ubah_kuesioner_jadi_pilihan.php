<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->json('opsi')->nullable();
        });

        // Pertanyaan nilai lama menjadi pilihan 1 sampai 5.
        DB::table('pertanyaan')->where('jenis', 'nilai')->update(['opsi' => json_encode(['1', '2', '3', '4', '5'])]);

        foreach (DB::table('jawaban')->whereNotNull('nilai')->get() as $jawaban) {
            DB::table('jawaban')->where('id', $jawaban->id)->update(['isian' => (string) $jawaban->nilai]);
        }

        // Pertanyaan isian lama dinonaktifkan, jawabannya tetap tersimpan.
        DB::table('pertanyaan')->where('jenis', 'isian')->update(['aktif' => false]);
        DB::table('pertanyaan')->update(['jenis' => 'radio']);

        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->dropColumn('untuk');
        });
    }

    public function down(): void
    {
        Schema::table('pertanyaan', function (Blueprint $table) {
            $table->string('untuk')->default('bps');
            $table->dropColumn('opsi');
        });
    }
};