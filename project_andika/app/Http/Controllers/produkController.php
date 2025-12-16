<?php

namespace App\Http\Controllers;


use App\Models\produk;
use Illuminate\Http\Request;

class produkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $dataproduk = produk::all(); // nama model

        return view('produk.index', compact('dataproduk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
    [
        'nama_produk'  => 'required|string|max:255',
        'harga'        => 'required|string|max:255',
        'stok'        => 'required|string|max:255',
    ],
    [
        'nama_produk.required'   => 'nama produk tidak boleh kosong',
        'harga.required'         => 'harga tidak boleh kosong',
        'stok.required'         => 'stok tidak boleh kosong',
        
    ]
    );

        $dataproduk                   = new produk; // nama model nya
        $dataproduk->nama_produk     =$request->nama_produk;
        $dataproduk->harga            =$request->harga;
        $dataproduk->stok             =$request->stok;
        $dataproduk->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('produk.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $dataproduk = produk::findOrFail($id);
        return view('produk.show', compact('dataproduk'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dataproduk = produk::FindOrFail($id);
        return view('produk.edit', compact('dataproduk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
    [
        'nama_produk'  => 'required|string|max:255',
        'harga' => 'required|string|max:255',
        'stok' => 'required|string|max:255',
        
    ],
    [
        'nama_produk.required'  => 'produk tidak boleh kosong',
        'harga.required'  => 'harga wajib di isi',
        'stok.required'  => 'stok wajib di isi',
        
    ]
    );

        $dataproduk                   = produk::FindOrFail($id); // nama model nya
        $dataproduk->nama_produk      = $request->nama_produk;
        $dataproduk->harga            = $request->harga;
        $dataproduk->stok             = $request->stok;
        $dataproduk->save();

        session()->flash('success', 'data berhasil di ubah');

        return redirect()->route('produk.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dataproduk = produk::findorfail($id);
        $dataproduk->delete();
        return redirect()->route('produk.index')->with('success', 'data berhasil di hapus');
    
    }
}
