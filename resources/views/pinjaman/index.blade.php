@extends('layouts.app')

@section('title', 'Data Pinjaman')
@section('header', 'Data Pinjaman')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Daftar Pinjaman</h2>
        <a href="{{ route('pinjaman.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Tambah Pinjaman
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border-collapse border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Peminjam</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Judul Buku</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Tgl Pinjam</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Tgl Kembali</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pinjaman as $p)
                <tr class="hover:bg-gray-100">
                    <td class="border border-gray-300 px-4 py-2">{{ $loop->iteration }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $p->user->name ?? '-' }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ $p->buku->judul ?? '-' }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</td>
                    <td class="border border-gray-300 px-4 py-2">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') }}</td>
                    <td class="border border-gray-300 px-4 py-2">
                        <span class="px-3 py-1 rounded text-white {{ $p->status == 'dipinjam' ? 'bg-yellow-500' : 'bg-green-500' }}">
                            {{ ucfirst($p->status) }}
                        </span>
                    </td>
                    <td class="border border-gray-300 px-4 py-2 text-center space-x-2">
                        <a href="{{ route('pinjaman.edit', $p->id) }}" class="text-blue-600 hover:text-blue-800">Edit</a>
                        <form action="{{ route('pinjaman.destroy', $p->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Yakin?')">Hapus</button>
                        </form>

                        @if($p->status == 'dipinjam')
                            <form action="{{ route('pinjaman.kembalikan', $p->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800 ml-2" onclick="return confirm('Konfirmasi pengembalian buku?')">Kembalikan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="border border-gray-300 px-4 py-2 text-center text-gray-500">
                        Belum ada data pinjaman
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
