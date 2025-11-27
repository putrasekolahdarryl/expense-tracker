@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold">Daftar Transaksi</h1>
    <a href="{{ route('expenses.create') }}"
       class="px-4 py-2 rounded-lg bg-cyan-400 font-semibold text-black hover:bg-cyan-300">
        + Tambah
    </a>
</div>

{{-- Flash Message --}}
@if (session('success')) <div class="mb-4 p-3 bg-green-500 text-white rounded-lg">
{{ session('success') }} </div>
@endif

{{-- TABEL TRANSAKSI --}}

<div class="overflow-x-auto glass-card p-4">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-cyan-400/30">
                <th class="py-2">Judul</th>
                <th class="py-2">Jumlah</th>
                <th class="py-2">Tipe</th>
                <th class="py-2">Tanggal</th>
                <th class="py-2 text-center">Aksi</th>
            </tr>
        </thead>

```
    <tbody>
        @forelse ($expenses as $ex)
            <tr class="border-b border-white/10">
                <td class="py-2">{{ $ex->title }}</td>
                <td class="py-2">Rp {{ number_format($ex->amount, 0, ',', '.') }}</td>
                <td class="py-2 capitalize">{{ $ex->type }}</td>
                <td class="py-2">{{ $ex->date }}</td>
                <td class="py-2 text-center">
                    <form action="{{ route('expenses.destroy', $ex->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            onclick="return confirm('Yakin hapus transaksi ini?')"
                            class="px-3 py-1 bg-red-500 rounded text-white hover:bg-red-400">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center py-4 text-gray-300">
                    Belum ada transaksi.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
```

</div>

@endsection
