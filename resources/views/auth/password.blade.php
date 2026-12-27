<x-layouts.app title="Ganti Password">
    <h2 class="text-2xl font-bold mb-6">Ganti Password</h2>
    <form method="POST" action="{{ route('password.update') }}" class="card bg-base-100 border shadow-sm p-6">
        @csrf
        @method('PUT')
        @if ($errors->any()) <div class="alert alert-error mb-4">{{ $errors->first() }}</div> @endif
        <label class="font-semibold">Password Lama</label>
        <input type="password" name="password_lama" class="input input-bordered w-full mb-4" required>
        <label class="font-semibold">Password Baru</label>
        <input type="password" name="password" class="input input-bordered w-full mb-4" required>
        <label class="font-semibold">Ulangi Password Baru</label>
        <input type="password" name="password_confirmation" class="input input-bordered w-full mb-4" required>
        <button class="btn btn-primary">Simpan</button>
    </form>
</x-layouts.app>
