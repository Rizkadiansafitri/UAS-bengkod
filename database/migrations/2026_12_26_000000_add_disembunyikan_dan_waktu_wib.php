<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daftar_poli', fn (Blueprint $t) => $t->boolean('disembunyikan')->default(false));
        $this->geser(7); // data lama tersimpan UTC, ubah ke WIB
    }

    public function down(): void
    {
        $this->geser(-7);
        Schema::table('daftar_poli', fn (Blueprint $t) => $t->dropColumn('disembunyikan'));
    }

    private function geser(int $jam): void
    {
        foreach (['daftar_poli' => ['created_at'], 'periksa' => ['tgl_periksa', 'created_at']] as $tabel => $kolom) {
            foreach (DB::table($tabel)->get() as $baris) {
                $baru = [];
                foreach ($kolom as $k) {
                    if ($baris->$k) {
                        $baru[$k] = Carbon::parse($baris->$k)->addHours($jam)->format('Y-m-d H:i:s');
                    }
                }
                if ($baru) {
                    DB::table($tabel)->where('id', $baris->id)->update($baru);
                }
            }
        }
    }
};
