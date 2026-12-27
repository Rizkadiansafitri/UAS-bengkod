<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayat = DaftarPoli::with('jadwalPeriksa.dokter.poli')
            ->where('id_pasien', Auth::id())->where('disembunyikan', false)->latest()->get();

        return view('pasien.riwayat', compact('riwayat'));
    }

    public function show($id)
    {
        // where id_pasien: pasien tidak bisa melihat data orang lain
        $daftar = DaftarPoli::with('jadwalPeriksa.dokter.poli', 'periksas.detailPeriksas.obat')
            ->where('id_pasien', Auth::id())->findOrFail($id);

        return view('pasien.riwayat-detail', compact('daftar'));
    }

    public function destroy($id)
    {
        $daftar = DaftarPoli::where('id_pasien', Auth::id())->findOrFail($id);

        // antrian yang belum diperiksa dibatalkan; rekam medis yang sudah selesai
        // hanya disembunyikan dari pasien, datanya tetap ada untuk dokter
        if ($daftar->status === 'Menunggu') {
            $daftar->delete();
        } else {
            $daftar->update(['disembunyikan' => true]);
        }

        return redirect()->route('pasien.riwayat')->with('success', 'Riwayat berhasil dihapus.');
    }
}
