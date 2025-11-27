@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')

<div class="glass-card max-w-2xl mx-auto p-10">

    <h1 class="text-4xl font-bold mb-8 bg-gradient-to-r from-cyan-300 to-green-300 text-transparent bg-clip-text">
        Tambah Transaksi
    </h1>

    <form action="{{ route('expenses.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- JUDUL -->
        <div>
            <label class="block mb-1 text-cyan-300 font-semibold">Judul</label>
            <input type="text"
                   name="title"
                   placeholder="Contoh: Gaji Bulanan"
                   required
                   class="w-full bg-white/15 p-3 rounded-xl text-white outline-none focus:ring-2 focus:ring-cyan-300">
        </div>

        <!-- JUMLAH -->
        <div>
            <label class="block mb-1 text-cyan-300 font-semibold">Jumlah</label>
            <input type="number"
                   name="amount"
                   placeholder="500000"
                   required
                   class="w-full bg-white/15 p-3 rounded-xl text-white outline-none focus:ring-2 focus:ring-green-300">
        </div>

        <!-- TIPE -->
        <div>
            <label class="block mb-1 text-cyan-300 font-semibold">Tipe</label>
            <select name="type"
                    required
                    class="w-full bg-white/15 p-3 rounded-xl text-white outline-none focus:ring-2 focus:ring-cyan-300">
                <option value="income" class="text-black">Pemasukan</option>
                <option value="expense" class="text-black">Pengeluaran</option>
            </select>
        </div>

        <!-- KATEGORI -->
        <div>
            <label class="block mb-1 text-cyan-300 font-semibold">Kategori</label>
            <input type="text"
                   name="category"
                   placeholder="Makanan, Transportasi, dsb"
                   class="w-full bg-white/15 p-3 rounded-xl text-white outline-none focus:ring-2 focus:ring-yellow-300">
        </div>

        <!-- TANGGAL -->
        <div>
            <label class="block mb-1 text-cyan-300 font-semibold">Tanggal</label>
            <input type="date"
                   name="date"
                   required
                   class="w-full bg-white/15 p-3 rounded-xl text-white outline-none focus:ring-2 focus:ring-green-300">
        </div>

        <!-- BUTTON SIMPAN -->
        <button type="submit"
                class="w-full py-4 rounded-xl font-bold bg-gradient-to-r from-cyan-300 to-green-300 text-black shadow-lg hover:scale-[1.03] transition">
            Simpan Transaksi
        </button>

    </form>

    <!-- BACK BUTTON -->
    <div class="mt-6">
        <a href="{{ route('expenses.index') }}"
           class="block text-center py-3 rounded-xl bg-white/10 text-white hover:bg-white/20 transition">
            ← Kembali
        </a>
    </div>

</div>

@endsection
