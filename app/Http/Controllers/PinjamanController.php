<?php

namespace App\Http\Controllers;

use App\Models\Pinjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PinjamanController extends Controller
{
    public function index()
    {
        $pinjaman = Pinjaman::with(['user', 'buku'])->get();
        return view('pinjaman.index', compact('pinjaman'));
    }

    public function create(Request $request)
    {
        $bukuId = $request->query('buku_id');
        $buku = null;
        if ($bukuId) {
            $buku = Buku::find($bukuId);
        }

        // only show available books
        $bukus = Buku::where('stok', '>', 0)->get();
        return view('pinjaman.create', compact('bukus', 'buku'));
    }

    public function store(Request $request)
    {
        $rules = [
            'buku_id' => 'required|exists:buku,id',
        ];
        // when not authenticated, allow either selecting existing user_id or entering peminjam_nama
        if (!Auth::check()) {
            $rules['peminjam_nama'] = 'required|string|max:255';
        }

        // also validate tanggal fields from the form
        $rules['tanggal_pinjam'] = 'required|date';
        $rules['tanggal_kembali'] = 'required|date|after_or_equal:tanggal_pinjam';

        $validated = $request->validate($rules);

        $buku = Buku::findOrFail($validated['buku_id']);
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku tidak tersedia.');
        }

        // determine user: prefer logged in user, else selected user_id, else create/find a user by provided name
        $userId = null;
        $peminjamNama = null;

        if (Auth::check()) {
            $userId = Auth::id();
            $peminjamNama = Auth::user()->name;
        } else {
            if (!empty($validated['user_id'])) {
                $userId = $validated['user_id'];
                $u = User::find($userId);
                $peminjamNama = $u ? $u->name : ($validated['peminjam_nama'] ?? null);
            } else {
                // create a lightweight user record so foreign key constraint satisfied
                $name = $validated['peminjam_nama'];
                $email = Str::slug($name) . '_' . time() . '@local.test';
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => 'password',
                ]);
                $userId = $user->id;
                $peminjamNama = $name;
            }
        }

        $pinjaman = Pinjaman::create([
            'user_id' => $userId,
            'peminjam_nama' => $peminjamNama,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'status' => 'dipinjam',
        ]);

        // decrement stok
        $buku->decrement('stok');

        return redirect()->route('pinjaman.index')->with('success', 'Berhasil meminjam buku.');
    }

    /**
     * Directly create a pinjaman for a buku (triggered from buku list).
     * Only allowed for authenticated users; unauthenticated users are redirected to the create form.
     */
    public function directStore(Request $request, $bukuId)
    {
        $buku = Buku::findOrFail($bukuId);
        if ($buku->stok <= 0) {
            return back()->with('error', 'Stok buku tidak tersedia.');
        }

        if (!Auth::check()) {
            return redirect()->route('pinjaman.create', ['buku_id' => $bukuId])->with('info', 'Silakan isi nama peminjam terlebih dahulu.');
        }

        $userId = Auth::id();
        $peminjamNama = Auth::user()->name;

        $tanggal_pinjam = Carbon::now()->toDateString();
        $tanggal_kembali = Carbon::now()->addDays(7)->toDateString(); // default 7 hari

        $pinjaman = Pinjaman::create([
            'user_id' => $userId,
            'peminjam_nama' => $peminjamNama,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => $tanggal_pinjam,
            'tanggal_kembali' => $tanggal_kembali,
            'status' => 'dipinjam',
        ]);

        $buku->decrement('stok');

        return redirect()->route('pinjaman.index')->with('success', 'Berhasil meminjam buku.');
    }

    public function edit($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        $users = User::all();
        $bukus = Buku::all();
        return view('pinjaman.edit', compact('pinjaman', 'users', 'bukus'));
    }

    public function update(Request $request, $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'status' => 'required|in:dipinjam,dikembalikan',
        ]);

        // handle stok changes when status or buku_id changes
        $oldStatus = $pinjaman->status;
        $oldBukuId = $pinjaman->buku_id;
        $newStatus = $validated['status'];
        $newBukuId = $validated['buku_id'];

        // if previously dipinjam and now dikembalikan -> increment old buku stok
        if ($oldStatus == 'dipinjam' && $newStatus == 'dikembalikan') {
            $oldBuku = Buku::find($oldBukuId);
            if ($oldBuku) {
                $oldBuku->increment('stok');
            }
        }

        // if previously dikembalikan and now dipinjam -> decrement new buku stok
        if ($oldStatus == 'dikembalikan' && $newStatus == 'dipinjam') {
            $newBuku = Buku::find($newBukuId);
            if ($newBuku && $newBuku->stok > 0) {
                $newBuku->decrement('stok');
            }
        }

        // if buku changed while still dipinjam -> adjust stok for old and new buku
        if ($oldBukuId != $newBukuId && $newStatus == 'dipinjam') {
            // return book to old
            $oldBuku = Buku::find($oldBukuId);
            if ($oldBuku) {
                $oldBuku->increment('stok');
            }
            // take from new
            $newBuku = Buku::find($newBukuId);
            if ($newBuku && $newBuku->stok > 0) {
                $newBuku->decrement('stok');
            }
        }

        $pinjaman->update($validated);

        return redirect()->route('pinjaman.index')->with('success', 'Pinjaman berhasil diperbarui');
    }

    public function destroy($id)
    {
        Pinjaman::findOrFail($id)->delete();
        return redirect()->route('pinjaman.index')->with('success', 'Pinjaman berhasil dihapus');
    }

    public function kembalikan($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        if ($pinjaman->status == 'dikembalikan') {
            return redirect()->route('pinjaman.index')->with('success', 'Pinjaman sudah dikembalikan');
        }

        // ubah status dan tambahkan stok buku
        $pinjaman->status = 'dikembalikan';
        $pinjaman->save();

        $buku = Buku::find($pinjaman->buku_id);
        if ($buku) {
            $buku->increment('stok');
        }

        return redirect()->route('pinjaman.index')->with('success', 'Buku berhasil dikembalikan');
    }

    public function pengembalian()
    {
        $dipinjam = Pinjaman::with(['user', 'buku'])->where('status', 'dipinjam')->get();
        return view('pengembalian.index', compact('dipinjam'));
    }
}
