<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoliController extends Controller
{
    public function get()
    {
        $user = Auth::user();
        $polis = Poli::all();
        $jadwal = JadwalPeriksa::with('dokter', 'dokter.poli')->get();

        return view('pasien.daftar', [
            'user' => $user,
            'polis' => $polis,
            'jadwals' => $jadwal,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required|exists:jadwal_periksa,id',
            'keluhan' => 'required|string',
        ]);

        $sudahAda = DaftarPoli::where('id_pasien', Auth::id())
            ->where('id_jadwal', $request->id_jadwal)->where('status', 'Menunggu')->exists();
        if ($sudahAda) {
            return back()->withInput()->withErrors(['id_jadwal' => 'Anda masih punya antrian yang menunggu di jadwal ini.']);
        }

        DaftarPoli::create([
            'id_pasien' => Auth::id(), // dari akun login, bukan dari form
            'id_jadwal' => $request->id_jadwal,
            'keluhan' => $request->keluhan,
            'no_antrian' => DaftarPoli::where('id_jadwal', $request->id_jadwal)->max('no_antrian') + 1,
        ]);

        return redirect()->route('pasien.riwayat')->with('success', 'Berhasil mendaftar ke poli.');
    }
}
