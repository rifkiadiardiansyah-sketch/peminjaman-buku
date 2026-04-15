@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="max-w-3xl bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold">{{ $buku->judul }}</h2>
    <p class="text-sm text-gray-600">{{ $buku->penulis }} — {{ $buku->penerbit }} ({{ $buku->tahun }})</p>

    <div class="mt-4">
        <p>Stok tersedia: <span class="font-bold">{{ $buku->stok }}</span></p>
    </div>

    <div class="mt-6 flex gap-3">
        @if(Auth::check() && Auth::user()->id == 1)
            <a href="{{ route('buku.edit', $buku->id) }}" class="px-4 py-2 bg-yellow-400 rounded">Edit</a>
            <form action="{{ route('buku.destroy', $buku->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="px-4 py-2 bg-red-500 text-white rounded">Hapus</button>
            </form>
        @endif
        <a href="{{ route('pinjaman.create', ['buku_id' => $buku->id]) }}" class="px-4 py-2 bg-green-600 text-white rounded">Pinjam</a>
    </div>
</div>
@endsection
