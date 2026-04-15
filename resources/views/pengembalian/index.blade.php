@extends('layouts.app')

@section('title', 'Pengembalian Buku')
@section('header', 'Pengembalian Buku')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <h2 class="text-2xl font-bold mb-4">Daftar Buku yang Sedang Dipinjam</h2>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 text-left">Peminjam</th>
                <th class="px-4 py-2 text-left">Buku</th>
                <th class="px-4 py-2 text-left">Tanggal Pinjam</th>
                <th class="px-4 py-2 text-left">Tanggal Kembali</th>
                <th class="px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dipinjam as $p)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-2">{{ $p->user->name ?? '-' }}</td>
                <td class="px-4 py-2">{{ $p->buku->judul ?? '-' }}</td>
                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</td>
                <td class="px-4 py-2">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') }}</td>
                <td class="px-4 py-2 text-center">
                    <form action="{{ route('pinjaman.kembalikan', $p->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian?')">
                        @csrf
                        <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded">Kembalikan</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
