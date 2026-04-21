<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = Produk::all();
        return view('produk.index', compact('produks'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga'       => 'required|numeric',
            'stock'       => 'required|integer',
            'deskripsi'   => 'required',
        ]);
      produk::create([
        'nama_produk' => $request->nama_produk,
        'harga' => $request->harga,
        'stock' => $request ->stock,
        'deskripsi' => $request ->deskripsi
      ]);
      
      return redirect('/produk');
    }

    public function show(string $id)
    {
        
    }

    public function edit(string $id)
    {
      $produk = produk::findOrFail($id);
      return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, string $id)
    {
       $request->validate([
        'nama_produk' => 'required',
        'harga' => 'required|numeric',
        'stock' => 'required|integer',
        'deskripsi' => 'required',
    ]);

    $produk = Produk::findOrFail($id);
    $produk->update([
        'nama_produk' => $request->nama_produk,
        'harga' => $request->harga,
        'stock' => $request->stock,
        'deskripsi' => $request->deskripsi,
    ]); 

    return redirect('/produk')->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy(string $id)

{
   
    $produk = Produk::findOrFail($id);
    
    $produk->delete();

    return redirect('/produk')->with('success', 'Produk berhasil dihapus!');
}
}