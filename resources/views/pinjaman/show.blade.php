@extends('layouts.app')

@section('title', 'Detail Pinjaman')
@section('header', 'Detail Pinjaman')

@section('content')
<div class="max-w-3xl bg-white rounded-lg shadow p-6">
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="col-span-2">
            <h2 class="text-xl font-semibold">{{ $pinjaman->buku->judul ?? '-' }}</h2>
            <p class="text-sm text-gray-500">Penulis: {{ $pinjaman->buku->penulis ?? '-' }} | Penerbit: {{ $pinjaman->buku->penerbit ?? '-' }}</p>

            <div class="mt-4">
                <p><span class="font-semibold">Peminjam:</span> {{ $pinjaman->user->name ?? '-' }}</p>
                <p class="mt-1"><span class="font-semibold">Tanggal Pinjam:</span> {{ optional($pinjaman->tanggal_pinjam)->format('d-m-Y') ?? (\Carbon\Carbon::parse($pinjaman->tanggal_pinjam)->format('d-m-Y') ?? '-') }}</p>
                <p class="mt-1"><span class="font-semibold">Tanggal Kembali:</span> {{ $pinjaman->tanggal_kembali ? \Carbon\Carbon::parse($pinjaman->tanggal_kembali)->format('d-m-Y') : '-' }}</p>
                <p class="mt-1"><span class="font-semibold">Status:</span> <span class="px-2 py-1 rounded {{ $pinjaman->status == 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800' }}">{{ ucfirst($pinjaman->status) }}</span></p>
            </div>
        </div>

        <div class="flex flex-col items-end">
            <div class="text-sm text-gray-500">Stok sekarang</div>
            <div class="text-2xl font-bold">{{ $pinjaman->buku->stok ?? 0 }}</div>

            <div class="mt-4 space-y-2">
                <a href="{{ route('pinjaman.index') }}" class="block text-center px-4 py-2 bg-gray-200 rounded">Kembali ke daftar</a>

                @if($pinjaman->status === 'dipinjam')
                    <form action="{{ route('pinjaman.kembalikan', $pinjaman->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian?')">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded">Kembalikan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
