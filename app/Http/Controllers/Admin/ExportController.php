<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TableExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function export(string $type, string $format)
    {
        [$headings, $rows] = match ($type) {
            'dokter' => [
                ['Nama', 'Email', 'No KTP', 'No HP', 'Alamat', 'Poli'],
                User::with('poli')->where('role', 'dokter')->get()->map(fn ($u) => [
                    $u->nama, $u->email, $u->no_ktp, $u->no_hp, $u->alamat, $u->poli->nama_poli ?? '-',
                ])->all(),
            ],
            'pasien' => [
                ['No RM', 'Nama', 'Email', 'No KTP', 'No HP', 'Alamat'],
                User::where('role', 'pasien')->get()->map(fn ($u) => [
                    $u->no_rm, $u->nama, $u->email, $u->no_ktp, $u->no_hp, $u->alamat,
                ])->all(),
            ],
            'obat' => [
                ['Nama Obat', 'Kemasan', 'Harga', 'Stok'],
                Obat::all()->map(fn ($o) => [$o->nama_obat, $o->kemasan, $o->harga, $o->stok])->all(),
            ],
        };

        if ($format === 'excel') {
            return Excel::download(new TableExport($headings, $rows), "data-$type.xlsx");
        }

        return Pdf::loadView('exports.table', compact('type', 'headings', 'rows'))
            ->setPaper('a4', 'landscape')->download("data-$type.pdf");
    }
}
