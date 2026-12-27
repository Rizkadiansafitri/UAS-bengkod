<x-layouts.app title="Detail Pemeriksaan">
    <h2 class="text-2xl font-bold mb-6">Detail Pemeriksaan</h2>
    <a class="btn btn-sm mb-4" href="{{ route('pasien.riwayat') }}"><i class="fas fa-arrow-left"></i> Kembali</a>

    <div class="hero">
        <div>
            <h1>{{ $daftar->jadwalPeriksa->dokter->poli->nama_poli ?? 'Poli' }}</h1>
            <p>{{ $daftar->jadwalPeriksa->dokter->nama }}</p>
            <p class="mb-3">Didaftarkan {{ $daftar->created_at->format('d-m-Y, H:i') }} WIB</p>
            <x-status :status="$daftar->status" />
        </div>
        <div class="ticket">Nomor antrian<b>{{ $daftar->no_antrian }}</b></div>
    </div>

    <div class="card bg-base-100 border shadow-sm p-6 mb-4">
        <h3 class="font-bold mb-2">Keluhan</h3>
        <p>{{ $daftar->keluhan }}</p>
    </div>

    @forelse ($daftar->periksas as $p)
        <div class="card bg-base-100 border shadow-sm p-6 mb-4">
            <h3 class="font-bold">Hasil pemeriksaan</h3>
            <p class="text-sm text-slate-500 mb-4">{{ \Carbon\Carbon::parse($p->tgl_periksa)->format('d-m-Y, H:i') }} WIB</p>
            <h4 class="font-semibold">Catatan dokter</h4>
            <p class="mb-5">{{ $p->catatan ?: 'Tidak ada catatan.' }}</p>

            <div class="overflow-x-auto">
                <table class="table">
                    <thead><tr><th>Rincian</th><th>Jumlah</th><th class="text-right">Subtotal</th></tr></thead>
                    <tbody>
                        @foreach ($p->detailPeriksas->groupBy('id_obat') as $grup)
                            <tr>
                                <td>{{ $grup->first()->obat->nama_obat }}</td>
                                <td>{{ $grup->count() }}</td>
                                <td class="text-right">Rp {{ number_format($grup->first()->obat->harga * $grup->count(), 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr><td>Jasa periksa</td><td></td><td class="text-right">Rp 150.000</td></tr>
                        <tr class="text-lg font-bold"><td colspan="2">Total biaya</td><td class="text-right text-primary">Rp {{ number_format($p->biaya_periksa, 0, ',', '.') }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="card bg-base-100 border shadow-sm p-6">Belum diperiksa. Hasil akan muncul di sini setelah dokter menyimpannya.</div>
    @endforelse

    @if ($daftar->status === 'Menunggu')
        @push('scripts')<script>setTimeout(() => location.reload(), 30000)</script>@endpush
    @endif
</x-layouts.app>
