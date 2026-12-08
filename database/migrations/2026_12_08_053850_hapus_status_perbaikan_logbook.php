<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('logbook')
            ->where('status', 'perbaikan')
            ->update(['status' => 'menunggu', 'catatan_admin' => null]);
    }

    public function down(): void
    {
        //
    }
};