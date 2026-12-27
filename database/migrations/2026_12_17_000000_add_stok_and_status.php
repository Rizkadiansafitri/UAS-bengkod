<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obat', fn (Blueprint $t) => $t->unsignedInteger('stok')->default(0));
        Schema::table('daftar_poli', fn (Blueprint $t) => $t->string('status')->default('Menunggu'));

        // data lama yang sudah diperiksa
        DB::table('daftar_poli')->whereIn('id', DB::table('periksa')->select('id_daftar_poli'))
            ->update(['status' => 'Selesai']);
    }

    public function down(): void
    {
        Schema::table('obat', fn (Blueprint $t) => $t->dropColumn('stok'));
        Schema::table('daftar_poli', fn (Blueprint $t) => $t->dropColumn('status'));
    }
};
