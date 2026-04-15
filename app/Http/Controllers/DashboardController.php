<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pinjaman;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard (auto route ke admin atau user)
     */
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            return $this->adminDashboard();
        }
        return $this->userDashboard();
    }

    /**
     * Dashboard Admin
     */
    public function adminDashboard()
    {
        // Statistik untuk admin
        $totalBuku = Buku::sum('stok');
        $totalBukuJudul = Buku::count();
        $sedangDipinjam = Pinjaman::where('status', 'dipinjam')->count();
        $sudahDikembalikan = Pinjaman::where('status', 'dikembalikan')->count();
        $totalUser = User::where('role', 'user')->count();
        $totalAdmin = User::where('role', 'admin')->count();

        // Pinjaman terbaru
        $pinjamanTerbaru = Pinjaman::with(['user', 'buku'])
            ->latest('created_at')
            ->take(10)
            ->get();

        // Buku dengan stok terendah
        $bukuStokRendah = Buku::where('stok', '<', 3)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        // User paling aktif (pinjaman terbanyak)
        $userAktif = User::where('role', 'user')
            ->withCount(['pinjaman' => function ($query) {
                $query->where('status', 'dipinjam');
            }])
            ->orderBy('pinjaman_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalBuku',
            'totalBukuJudul',
            'sedangDipinjam',
            'sudahDikembalikan',
            'totalUser',
            'totalAdmin',
            'pinjamanTerbaru',
            'bukuStokRendah',
            'userAktif'
        ));
    }

    /**
     * Dashboard User
     */
    public function userDashboard()
    {
        $user = auth()->user();

        // Statistik perpustakaan umum
        $totalBuku = Buku::sum('stok');
        $sedangDipinjam = Pinjaman::where('status', 'dipinjam')->count();
        $sudahDikembalikan = Pinjaman::where('status', 'dikembalikan')->count();
        $totalPeminjam = User::where('role', 'user')->count();

        // Pinjaman user saat ini
        $pinjamanSaya = Pinjaman::where('user_id', $user->id)
            ->with('buku')
            ->latest('created_at')
            ->get();

        // Pinjaman yang belum dikembalikan
        $pinjamanAktif = Pinjaman::where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->with('buku')
            ->get();

        // Pinjaman terbaru (untuk home/overview)
        $allPinjamanTerbaru = Pinjaman::with(['user', 'buku'])
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('dashboard.user', compact(
            'totalBuku',
            'sedangDipinjam',
            'sudahDikembalikan',
            'totalPeminjam',
            'pinjamanSaya',
            'pinjamanAktif',
            'allPinjamanTerbaru',
            'user'
        ));
    }
}
