<x-layouts.app title="Riwayat Pendaftaran">
    <h2 class="text-2xl font-bold mb-6">Riwayat Pendaftaran Poli</h2>
    <div class="card bg-base-100 border overflow-x-auto">
        <table class="table">
            <thead><tr><th>Tanggal</th><th>Poli</th><th>Dokter</th><th>Antrian</th><th>Status</th><th></th></tr></thead>
            <tbody>
            @forelse ($riwayat as $r)
                <tr>
                    <td class="whitespace-nowrap">{{ $r->created_at->format('d-m-Y H:i') }}</td>
                    <td>{{ $r->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}</td>
                    <td>{{ $r->jadwalPeriksa->dokter->nama }}</td>
                    <td>{{ $r->no_antrian }}</td>
                    <td><x-status :status="$r->status" /></td>
                    <td>
                        <div class="flex justify-end gap-2">
                            <a class="link self-center" href="{{ route('pasien.riwayat.show', $r->id) }}">Detail</a>
                            <form method="POST" action="{{ route('pasien.riwayat.destroy', $r->id) }}"
                                onsubmit="return confirm('{{ $r->status === 'Menunggu' ? 'Batalkan antrian ini?' : 'Hapus dari riwayat Anda?' }}')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-error btn-outline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada pendaftaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
