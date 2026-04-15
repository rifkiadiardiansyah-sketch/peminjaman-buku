@extends('layouts.app')

@section('title', 'Dashboard Admin - Perpustakaan')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">🔐 Dashboard Admin</h1>
        <p class="text-gray-600">Panel kontrol manajemen perpustakaan</p>
    </div>

    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Judul Buku -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Judul Buku</p>
                    <h3 class="text-4xl font-bold text-blue-600">{{ $totalBukuJudul }}</h3>
                </div>
                <div class="text-blue-100 text-5xl">📚</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Total jenis buku</p>
        </div>

        <!-- Total Salinan Buku -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Total Salinan</p>
                    <h3 class="text-4xl font-bold text-purple-600">{{ number_format($totalBuku ?? 0) }}</h3>
                </div>
                <div class="text-purple-100 text-5xl">📖</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Total koleksi (salinan)</p>
        </div>

        <!-- Sedang Dipinjam -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Sedang Dipinjam</p>
                    <h3 class="text-4xl font-bold text-yellow-600">{{ $sedangDipinjam }}</h3>
                </div>
                <div class="text-yellow-100 text-5xl">🔄</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Buku dalam peminjaman</p>
        </div>

        <!-- Dikembalikan -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Dikembalikan</p>
                    <h3 class="text-4xl font-bold text-green-600">{{ $sudahDikembalikan }}</h3>
                </div>
                <div class="text-green-100 text-5xl">✅</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Buku yang dikembalikan</p>
        </div>
    </div>

    <!-- Card Pengguna -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Total User -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Total Pengguna</p>
                    <h3 class="text-4xl font-bold text-indigo-600">{{ $totalUser }}</h3>
                </div>
                <div class="text-indigo-100 text-5xl">👥</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Member perpustakaan</p>
        </div>

        <!-- Total Admin -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Total Admin</p>
                    <h3 class="text-4xl font-bold text-red-600">{{ $totalAdmin }}</h3>
                </div>
                <div class="text-red-100 text-5xl">🔑</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Administrator sistem</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Pinjaman Terbaru -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <span class="text-2xl mr-2">📋</span> Pinjaman Terbaru
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-3 text-left text-gray-700">Peminjam</th>
                            <th class="px-4 py-3 text-left text-gray-700">Buku</th>
                            <th class="px-4 py-3 text-left text-gray-700">Status</th>
                            <th class="px-4 py-3 text-left text-gray-700">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pinjamanTerbaru as $pinjam)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-800">{{ $pinjam->user->name }}</td>
                                <td class="px-4 py-3 text-gray-800">{{ $pinjam->buku->judul }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                        @if($pinjam->status === 'dipinjam')
                                            bg-yellow-100 text-yellow-800
                                        @else
                                            bg-green-100 text-green-800
                                        @endif">
                                        {{ ucfirst($pinjam->status) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $pinjam->created_at->format('d-m-Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-gray-500">Tidak ada data pinjaman</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('pinjaman.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                    Lihat Semua Pinjaman →
                </a>
            </div>
        </div>

        <!-- Sidebar - Alert & Info -->
        <div class="space-y-6">
            <!-- Buku Stok Rendah -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <span class="text-lg mr-2">⚠️</span> Stok Rendah
                </h3>
                <div class="space-y-3">
                    @forelse($bukuStokRendah as $buku)
                        <div class="p-3 bg-red-50 border-l-4 border-red-500 rounded">
                            <p class="text-sm font-semibold text-gray-800">{{ $buku->judul }}</p>
                            <p class="text-xs text-gray-600">Stok: 
                                <span class="font-bold text-red-600">{{ $buku->stok }}</span>
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Semua buku stok terpenuhi ✓</p>
                    @endforelse
                </div>
            </div>

            <!-- User Paling Aktif -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <span class="text-lg mr-2">⭐</span> Pengguna Aktif
                </h3>
                <div class="space-y-3">
                    @forelse($userAktif as $user)
                        <div class="p-2 bg-blue-50 rounded">
                            <p class="text-sm font-semibold text-gray-800">{{ $user->name }}</p>
                            <p class="text-xs text-gray-600">
                                Sedang meminjam: <span class="font-bold text-blue-600">{{ $user->pinjaman_count }}</span>
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm">Belum ada data pengguna aktif</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 p-6 rounded-xl shadow-md text-white">
                <h3 class="text-lg font-bold mb-4">⚡ Aksi Cepat</h3>
                <div class="space-y-2">
                    <a href="{{ route('buku.create') }}" class="block p-2 bg-white bg-opacity-20 rounded hover:bg-opacity-30 text-center font-semibold">
                        Tambah Buku
                    </a>
                    <a href="{{ route('pinjaman.create') }}" class="block p-2 bg-white bg-opacity-20 rounded hover:bg-opacity-30 text-center font-semibold">
                        Proses Pinjaman
                    </a>
                    <a href="{{ route('buku.index') }}" class="block p-2 bg-white bg-opacity-20 rounded hover:bg-opacity-30 text-center font-semibold">
                        Kelola Buku
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
