@props(['status'])
<span class="inline-block rounded-full px-3 py-1 text-xs font-bold {{ $status === 'Selesai' ? 'bg-green-100 text-green-800' : 'bg-yellow-200 text-yellow-900' }}">{{ $status }}</span>
