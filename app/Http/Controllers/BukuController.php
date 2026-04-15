<?php

// app/Http/Controllers/BukuController.php
namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
{
    $query = Buku::query();

    // search
    if ($search = $request->query('q')) {
        $query->where(function($q) use ($search) {
            $q->where('judul', 'like', "%{$search}%")
              ->orWhere('penulis', 'like', "%{$search}%")
              ->orWhere('penerbit', 'like', "%{$search}%");
        });
    }

    // filter availability
    if ($request->query('available') === '1') {
        $query->where('stok', '>', 0);
    }

    // sorting
    $sort = $request->query('sort', 'latest');
    if ($sort === 'judul_asc') {
        $query->orderBy('judul', 'asc');
    } elseif ($sort === 'judul_desc') {
        $query->orderBy('judul', 'desc');
    } elseif ($sort === 'tahun_asc') {
        $query->orderBy('tahun', 'asc');
    } elseif ($sort === 'tahun_desc') {
        $query->orderBy('tahun', 'desc');
    } elseif ($sort === 'stok_desc') {
        $query->orderBy('stok', 'desc');
    } else {
        $query->latest();
    }

    $buku = $query->paginate(12)->withQueryString();

    return view('buku.index', compact('buku'));
}

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required',
            'stok' => 'required|numeric'
        ]);

        Buku::create($request->all());
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $buku->update($request->all());

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diupdate');
    }

    public function destroy($id)
    {
        Buku::destroy($id);
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus');
    }
}

