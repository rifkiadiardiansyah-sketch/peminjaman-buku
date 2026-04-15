<!-- resources/views/buku/index.blade.php -->
@extends('layouts.app')

@section('title', 'Data Buku')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold">Data Buku</h2>
            <p class="text-sm text-gray-500">Koleksi buku di perpustakaan</p>
        </div>
        <div class="flex items-center space-x-3">
            @if(Auth::check() && Auth::user()->id == 1)
            <a href="{{ route('buku.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">Tambah Buku</a>
            @endif
        </div>
    </div>

    <form method="GET" class="flex items-center gap-3">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, penulis, penerbit" class="border rounded px-3 py-2 w-1/3">
        <select name="sort" class="border rounded px-3 py-2">
            <option value="latest" {{ request('sort')=='latest' ? 'selected' : '' }}>Terbaru</option>
            <option value="judul_asc" {{ request('sort')=='judul_asc' ? 'selected' : '' }}>Judul A-Z</option>
            <option value="judul_desc" {{ request('sort')=='judul_desc' ? 'selected' : '' }}>Judul Z-A</option>
            <option value="tahun_desc" {{ request('sort')=='tahun_desc' ? 'selected' : '' }}>Tahun Terbaru</option>
            <option value="stok_desc" {{ request('sort')=='stok_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
        </select>
        <label class="flex items-center gap-2">
            <input type="checkbox" name="available" value="1" {{ request('available') ? 'checked' : '' }}>
            <span class="text-sm">Hanya yang tersedia</span>
        </label>
        <button type="submit" class="px-3 py-2 bg-gray-800 text-white rounded">Filter</button>
    </form>

    @if($buku->count() == 0)
        <div class="p-6 bg-white rounded shadow text-center text-gray-600">Belum ada buku. Tambah koleksi untuk menampilkan.</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($buku as $b)
        <div class="bg-white rounded-lg shadow p-4 flex flex-col">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="font-semibold text-lg">{{ $b->judul }}</h3>
                    <p class="text-sm text-gray-500">{{ $b->penulis }} - {{ $b->penerbit }}</p>
                </div>
                <div class="text-right">
                    <span class="text-sm text-gray-400">Tahun</span>
                    <div class="font-bold">{{ $b->tahun }}</div>
                </div>
            </div>

            <div class="mt-4 flex-1">
                <p class="text-sm text-gray-700">Sisa stok: <span class="font-semibold">{{ $b->stok }}</span></p>
                <div class="mt-3 text-sm text-gray-500 italic">{{ Str::limit($b->judul, 60) }}</div>
            </div>

            <div class="mt-4 flex items-center justify-between">
                <div class="space-x-2">
                    @if(Auth::check() && Auth::user()->id == 1)
                        <a href="{{ route('buku.edit', $b->id) }}" class="px-3 py-1 bg-yellow-400 text-black rounded">Edit</a>
                        <form action="{{ route('buku.destroy', $b->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="px-3 py-1 bg-red-500 text-white rounded">Hapus</button>
                        </form>
                    @endif
                </div>

                <div class="flex items-center gap-2">
                    @if($b->stok > 0)
                        <form action="{{ route('pinjaman.direct', $b->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded">Pinjam</button>
                        </form>
                    @else
                        <span class="px-3 py-1 bg-gray-300 text-gray-700 rounded">Kosong</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $buku->links() }}
    </div>
</div>
@endsection
