<?php

namespace App\Http\Controllers;


use App\Models\produk;
use App\Models\pembeli;
use App\Models\transaksi;
use Illuminate\Http\Request;

class transaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $datatransaksi = transaksi::all(); 

        return view('transaksi.index', compact('datatransaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pembeli   = pembeli::all();
        $produk    = produk::all();
        $transaksi = transaksi::all();
         return view('transaksi.create', compact('transaksi', 'pembeli','produk'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate(
    [
        'tanggal_transaksi'  => 'required|string|max:255',
        'jumlah' => 'required|string|max:255',
        'total_harga' => 'required|string|max:255',
        'id_produk' => 'required|string|max:255',
        'id_pembeli' => 'required|string|max:255',
    ],
    [
        'tanggal_transaksi.required'  => 'tanggal tidak boleh kosong',
        'jumlah.required'  => 'jumlah akan tampil di sini',
        'total_harga.required'  => 'masukan total harga',
        'id_produk.required'  => 'id produk  wajib di isi',
        'id_pembeli.required'  => 'id pembeli  wajib di isi',
        
    ]
        
); 
        $datatransaksi = new transaksi();
        $datatransaksi->tanggal_transaksi = $request->tanggal_transaksi;
        $datatransaksi->jumlah = $request->jumlah;
        $datatransaksi->total_harga = $request->total_harga;
        $datatransaksi->id_produk = $request->id_produk;
        $datatransaksi->id_pembeli = $request->id_pembeli;
        $datatransaksi->save();

                session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('transaksi.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $datatransaksi = transaksi::findOrFail($id);
        return view('transaksi.show', compact( 'datatransaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dataproduk = produk::all();
        $datapembeli = pembeli::all();
        $datatransaksi = transaksi::findOrFail($id);
        return view('transaksi.edit', compact('datatransaksi', 'dataproduk', 'datapembeli'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
           $request->validate(
    [
        'tanggal_transaksi'  => 'required|string|max:255',
        'jumlah' => 'required|string|max:255',
        'total_harga' => 'required|string|max:255',
        'id_produk' => 'required|string|max:255',
        'id_pembeli' => 'required|string|max:255',
    ],
    [
        'tanggal_transaksi.required'  => 'tanggal tidak boleh kosong',
        'jumlah.required'  => 'jumlah akan tampil di sini',
        'total_harga.required'  => 'masukan total harga',
        'id_produk.required'  => 'id produk  wajib di isi',
        'id_pembeli.required'  => 'id pembeli  wajib di isi',
        
    ]
);
        $datatransaksi = new transaksi();
        $datatransaksi->tanggal_transaksi = $request->tanggal_transaksi;
        $datatransaksi->jumlah = $request->jumlah;
        $datatransaksi->total_harga = $request->total_harga;
        $datatransaksi->id_produk = $request->id_produk;
        $datatransaksi->id_pembeli = $request->id_pembeli;
        $datatransaksi->save();

                session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('transaksi.index');
    
       
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        {
            $datatransaksi = transaksi::findorfail($id);
            $datatransaksi->delete();
        return redirect()->route('transaksi.index')->with('success', 'data berhasil di hapus');
    }
    }
 }

