<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $this->antrianMenunggu($id)->firstOrFail();
        $obats = Obat::all();

        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required|integer',
            'obat_json' => 'required|json',
            'catatan' => 'nullable|string',
        ]);

        // id yang sama boleh berulang: 1 id = 1 buah
        $obatIds = array_map('intval', (array) json_decode($request->obat_json, true));
        $jumlah = array_count_values($obatIds);

        // transaction: kalau satu gagal, semua dibatalkan
        DB::transaction(function () use ($request, $jumlah) {
            $daftar = $this->antrianMenunggu($request->id_daftar_poli)->lockForUpdate()->firstOrFail();
            $obats = Obat::whereIn('id', array_keys($jumlah))->lockForUpdate()->get();

            foreach ($obats as $obat) {
                if ($obat->stok < $jumlah[$obat->id]) {
                    throw ValidationException::withMessages([
                        'obat_json' => "Stok {$obat->nama_obat} tidak cukup (tersisa {$obat->stok}).",
                    ]);
                }
            }

            $periksa = Periksa::create([
                'id_daftar_poli' => $daftar->id,
                'tgl_periksa' => now(),
                'catatan' => $request->catatan,
                // biaya dihitung di server: harga x jumlah + jasa periksa
                'biaya_periksa' => $obats->sum(fn ($o) => $o->harga * $jumlah[$o->id]) + 150000,
            ]);

            foreach ($obats as $obat) {
                for ($i = 0; $i < $jumlah[$obat->id]; $i++) {
                    DetailPeriksa::create(['id_periksa' => $periksa->id, 'id_obat' => $obat->id]);
                }
                $obat->decrement('stok', $jumlah[$obat->id]);
            }

            $daftar->update(['status' => 'Selesai']);
        });

        return redirect()->route('periksa-pasien.index')->with('success', 'Data periksa berhasil disimpan.');
    }

    // antrian milik dokter yang login dan belum diperiksa
    private function antrianMenunggu($id)
    {
        return DaftarPoli::where('id', $id)
            ->where('status', 'Menunggu')
            ->whereHas('jadwalPeriksa', fn ($q) => $q->where('id_dokter', Auth::id()));
    }
}
