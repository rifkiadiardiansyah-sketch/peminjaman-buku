@extends('layouts.app')

@section('title', 'Tambah Pinjaman')
@section('header', 'Tambah Pinjaman Baru')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-2xl">
    <form action="{{ route('pinjaman.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Peminjam</label>
            @if(Auth::check())
                <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                <input type="text" value="{{ Auth::user()->name }}" class="w-full border border-gray-300 rounded px-3 py-2 bg-gray-100" readonly>
            @else
                <label class="block text-gray-700 font-bold mb-2">Nama Peminjam</label>
                <input type="text" name="peminjam_nama" value="{{ old('peminjam_nama') }}" class="w-full border border-gray-300 rounded px-3 py-2 @error('peminjam_nama') border-red-500 @enderror" placeholder="Masukan nama peminjam">
                @error('peminjam_nama') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
            @endif
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Buku</label>
            <select name="buku_id" class="w-full border border-gray-300 rounded px-3 py-2 @error('buku_id') border-red-500 @enderror">
                <option value="">-- Pilih Buku --</option>
                @foreach($bukus as $b)
                    <option value="{{ $b->id }}"
                        @if(old('buku_id') == $b->id) selected
                        @elseif(isset($buku) && $buku && $buku->id == $b->id) selected
                        @endif
                    >{{ $b->judul }} @if($b->stok <= 0) (Kosong) @endif</option>
                @endforeach
            </select>

            @error('buku_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam') }}" class="w-full border border-gray-300 rounded px-3 py-2 @error('tanggal_pinjam') border-red-500 @enderror" required>
            @error('tanggal_pinjam') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" class="w-full border border-gray-300 rounded px-3 py-2 @error('tanggal_kembali') border-red-500 @enderror" required>
            @error('tanggal_kembali') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="flex space-x-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('pinjaman.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
