<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kebutuhan_magang', function (Blueprint $table) {
            $table->id();
            $table->string('bulan', 7)->unique(); // format 2027-01
            $table->boolean('butuh')->default(true);
            $table->timestamps();
        });

        // Magang tidak dibatasi kuota.
        DB::table('periode_magang')->update(['kuota' => null]);
    }

    public function down(): void
    {
        Schema::dropIfExists('kebutuhan_magang');
    }
};