<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $buku = Produk::orderBy('id','desc')->paginate(9);
        return view('produk.index', compact('buku'));
    }


    public function create()
{
    return view('produk.create');
}


    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'stok' => 'required|integer',
            'gambar'      => 'required|image|max:2048',
            'deskripsi'   => 'nullable|string',
        ]);

        $fileName = time() . '-' . $request->gambar->getClientOriginalName();
        $request->gambar->move(public_path('images'), $fileName);

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'stok' => $request->stok,
            'gambar'      => $fileName,
            'deskripsi'   => $request->deskripsi ?? '',
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function show($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.show', compact('produk'));
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric',
            'stok' => 'required|integer',
            'gambar'      => 'nullable|image|max:2048',
            'deskripsi'   => 'nullable|string',
        ]);

        $fileName = $produk->gambar;
        if ($request->hasFile('gambar')) {
            $fileName = time() . '-' . $request->gambar->getClientOriginalName();
            $request->gambar->move(public_path('images'), $fileName);
        }

        $produk->update([
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'stok' => $request->stok,
            'gambar'      => $fileName,
            'deskripsi'   => $request->deskripsi ?? '',
        ]);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar && file_exists(public_path('images/' . $produk->gambar))) {
            unlink(public_path('images/' . $produk->gambar));
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function kategori($kategori)
    {
    $buku = Produk::where('kategori', $kategori)->orderBy('id','desc')->paginate(9);
    return view('produk.index', compact('buku', 'kategori'));
    }

}
