<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['mahasiswa', 'admin', 'pembimbing'])->default('mahasiswa')->change();
        });

        Schema::table('pengajuan', function (Blueprint $table) {
            $table->foreignId('pembimbing_id')->nullable()->constrained('pegawai')->nullOnDelete();
        });

        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained('pengajuan')->cascadeOnDelete();
            $table->foreignId('pegawai_id')->nullable()->constrained('pegawai')->nullOnDelete();
            $table->string('bulan', 7); // format 2027-01
            $table->unsignedTinyInteger('nilai');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->unique(['pengajuan_id', 'bulan']);
        });

        // Data lama: cocokkan nama pembimbing yang diketik dengan nama pegawai.
        foreach (DB::table('pegawai')->get() as $pegawai) {
            DB::table('pengajuan')
                ->whereRaw('LOWER(TRIM(nama_pembimbing)) = ?', [mb_strtolower(trim($pegawai->nama))])
                ->update(['pembimbing_id' => $pegawai->id]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaian');

        Schema::table('pengajuan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pembimbing_id');
        });

        DB::table('users')->where('role', 'pembimbing')->delete();

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['mahasiswa', 'admin'])->default('mahasiswa')->change();
        });
    }
};