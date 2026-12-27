<x-layouts.app title="Daftar Poli">
    <h2 class="text-2xl font-bold mb-6">Daftar Poli</h2>
    <form method="POST" action="{{ route('pasien.daftar.submit') }}" class="card bg-base-100 border shadow-sm p-6">
        @csrf
        @if ($errors->any()) <div class="alert alert-error mb-4">{{ $errors->first() }}</div> @endif
        <label class="font-semibold">Jadwal</label>
        <select name="id_jadwal" class="select select-bordered w-full mb-4" required>
            <option value="">-- Pilih Jadwal --</option>
            @foreach ($jadwals as $j)
                <option value="{{ $j->id }}">{{ $j->dokter->poli->nama_poli ?? 'Tanpa Poli' }} - {{ $j->dokter->nama }} ({{ $j->hari }} {{ $j->jam_mulai }}-{{ $j->jam_selesai }})</option>
            @endforeach
        </select>
        <label class="font-semibold">Keluhan</label>
        <textarea name="keluhan" class="textarea textarea-bordered w-full mb-4" required>{{ old('keluhan') }}</textarea>
        <button class="btn btn-primary">Daftar</button>
    </form>
</x-layouts.app>
