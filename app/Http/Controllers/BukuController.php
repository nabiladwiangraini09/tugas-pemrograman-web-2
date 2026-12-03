<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BukuController extends Controller
{
    public function index()
    {
       $bukus = Buku::latest()->get(); 
    return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
{
    // Validasi dibuat fleksibel: boleh huruf, angka, atau gabungan keduanya
    $validated = $request->validate([
        'judul_buku' => 'required|string|max:255', // Menerima kata, angka, atau kombinasi bebas
        'kategori'   => 'required|string|max:255',
        'penulis'    => 'required|string|max:255',
        'penerbit'   => 'required|string|max:255',
        'tahun_terbit' => 'required|numeric|digits:4', // Khusus tahun dibatasi angka 4 digit
    ]);

    Buku::create($validated);

    return redirect()->route('buku.index')->with('success', 'Data berhasil ditambahkan!');
}

    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4',
        ]);

        $buku->update($validated);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }
}