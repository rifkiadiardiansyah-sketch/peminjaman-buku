@extends('layouts.app')

@section('title', 'Dashboard - Perpustakaan')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header Selamat Datang -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Halo, {{ $user->name }} 👋</h1>
        <p class="text-gray-600">Selamat datang di dashboard perpustakaan Anda</p>
    </div>

    <!-- Statistik Perpustakaan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Buku -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Total Koleksi</p>
                    <h3 class="text-4xl font-bold text-blue-600">{{ number_format($totalBuku ?? 0) }}</h3>
                </div>
                <div class="text-blue-100 text-5xl">📚</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Buku tersedia di perpustakaan</p>
        </div>

        <!-- Sedang Dipinjam Total -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Sedang Dipinjam</p>
                    <h3 class="text-4xl font-bold text-yellow-600">{{ $sedangDipinjam }}</h3>
                </div>
                <div class="text-yellow-100 text-5xl">🔄</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Total pinjaman aktif</p>
        </div>

        <!-- Dikembalikan -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Sudah Dikembalikan</p>
                    <h3 class="text-4xl font-bold text-green-600">{{ $sudahDikembalikan }}</h3>
                </div>
                <div class="text-green-100 text-5xl">✅</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Total pengembalian</p>
        </div>

        <!-- Total Member -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Total Member</p>
                    <h3 class="text-4xl font-bold text-purple-600">{{ $totalPeminjam }}</h3>
                </div>
                <div class="text-purple-100 text-5xl">👥</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Anggota perpustakaan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Pinjaman Saya (Aktif) -->
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <span class="text-2xl mr-2">📖</span> Buku yang Saya Pinjam
            </h2>

            @if($pinjamanAktif->count() > 0)
                <div class="space-y-4">
                    @foreach($pinjamanAktif as $pinjam)
                        <div class="p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded-lg hover:shadow-md transition">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">{{ $pinjam->buku->judul }}</h3>
                                    <p class="text-sm text-gray-600">📝 Pengarang: {{ $pinjam->buku->penulis ?? '-' }}</p>
                                    <p class="text-sm text-gray-600">📅 Dipinjam: {{ $pinjam->created_at->format('d M Y') }}</p>
                                    @if($pinjam->tanggal_kembali)
                                        <p class="text-sm text-red-600 font-semibold">⏰ Kembalikan sebelum: {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}</p>
                                    @endif
                                </div>
                                <span class="px-4 py-2 bg-yellow-500 text-white rounded-full text-xs font-bold">
                                    Sedang Dipinjam
                                </span>
                            </div>
                            <div class="mt-3">
                                <form action="{{ route('pinjaman.kembalikan', $pinjam->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold text-sm">
                                        ✓ Kembalikan Buku
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center bg-blue-50 rounded-lg">
                    <p class="text-2xl mb-2">✨</p>
                    <p class="text-gray-600 font-semibold">Anda tidak memiliki pinjaman yang aktif</p>
                    <a href="{{ route('buku.index') }}" class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-semibold">
                        Cari buku untuk dipinjam →
                    </a>
                </div>
            @endif
        </div>

        <!-- Sidebar Info -->
        <div class="space-y-6">
            <!-- Profil User -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-bold mb-4 flex items-center">
                    <span class="text-2xl mr-2">👤</span> Profil Anda
                </h3>
                <div class="space-y-2 text-sm">
                    <p><strong>Nama:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Status:</strong> <span class="bg-blue-600 px-2 py-1 rounded-full text-xs font-bold">Member</span></p>
                    <p><strong>Role:</strong> <span class="bg-blue-600 px-2 py-1 rounded-full text-xs font-bold">{{ ucfirst($user->role) }}</span></p>
                </div>
            </div>

            <!-- Riwayat Pinjaman -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <span class="text-lg mr-2">📚</span> Riwayat Pinjaman
                </h3>
                <div class="space-y-2 max-h-96 overflow-y-auto">
                    @forelse($pinjamanSaya->take(10) as $pinjam)
                        <div class="p-2 bg-gray-50 rounded border-l-4 
                            @if($pinjam->status === 'dipinjam') border-yellow-500 
                            @else border-green-500 
                            @endif">
                            <p class="text-sm font-semibold text-gray-800">{{ $pinjam->buku->judul }}</p>
                            <p class="text-xs text-gray-600">
                                <span class="@if($pinjam->status === 'dipinjam') text-yellow-600 @else text-green-600 @endif font-semibold">
                                    {{ ucfirst($pinjam->status) }}
                                </span>
                                - {{ $pinjam->created_at->format('d M Y') }}
                            </p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm text-center py-4">Belum ada riwayat pinjaman</p>
                    @endforelse
                </div>
                @if($pinjamanSaya->count() > 0)
                    <div class="mt-4 text-center">
                        <a href="{{ route('pinjaman.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">
                            Lihat Semua Riwayat →
                        </a>
                    </div>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <span class="text-lg mr-2">⚡</span> Aksi Cepat
                </h3>
                <div class="space-y-2">
                    <a href="{{ route('buku.index') }}" class="block p-3 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition text-center font-semibold">
                        Cari & Pinjam Buku
                    </a>
                    <a href="{{ route('pengembalian.index') }}" class="block p-3 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition text-center font-semibold">
                        Kembalikan Buku
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Pinjaman Terbaru (Semua User) -->
    <div class="mt-8 bg-white p-6 rounded-xl shadow-md">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <span class="text-2xl mr-2">📊</span> Aktivitas Terbaru Perpustakaan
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
                    @forelse($allPinjamanTerbaru as $pinjam)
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
    </div>
</div>
@endsection
