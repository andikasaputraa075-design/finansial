<?php

namespace App\Http\Controllers;


use App\Models\Barang;
use App\Models\Suplier;
use Illuminate\Http\Request;

class barangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $databarang = barang::all(); // nama model

        return view('barang.index', compact('databarang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $datasuplier = Suplier::all();
         return view('barang.create', compact('datasuplier'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate(
    [
        'nama_barang'  => 'required|string|max:255',
        'harga' => 'required|string|max:255',
        'stok' => 'required|string|max:255',
        'id_suplier' => 'required|string|max:255',
    ],
    [
        'nama_barang.required'  => 'nama barang tidak boleh kosong',
        'id_harga.required'  => 'harga wajib di isi',
        'stok.required'  => 'stok wajib di isi',
        'id_suplier.required'  => 'id suplier kelas wajib di isi',
        
    ]
        
); 
        $barang = new Barang();
        $barang->nama_barang = $request->nama_barang;
        $barang->harga = $request->harga;
        $barang->stok = $request->stok;
        $barang->id_suplier = $request->id_suplier;
        $barang->save();

                session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('barang.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $databarang = Barang::FindOrFail($id);
        return view('barang.show', compact( 'databarang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datasuplier = Suplier::all();
        $databarang = barang::FindOrFail($id);
        return view('barang.edit', compact('databarang', 'datasuplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $request->validate(
    [
        'nama_barang'  => 'required|string|max:255',
        'harga'  => 'required|string|max:255',
        'stok'  => 'required|string|max:255',
        'id_suplier'  => 'required|string|max:255',
    ],
    [
        'nama_barang'  => 'nama barang tidak boleh kosong',
        'harga'  => 'harga tidak boleh kosong',
        'stok'  => 'stok wajib di isi',
        'id_suplier'  => 'wajib memasukan id suplier',
        
    ]
);

    
$databarang                    = Barang::FindOrFail($id); // nama model nya
        $databarang->nama_barang     = $request->nama_barang;
        $databarang->harga            = $request->harga;
        $databarang->stok            = $request->stok;
        $databarang->id_suplier            = $request->id_suplier;
        $databarang->save();

        session()->flash('success', 'data berhasil di ubah');

        return redirect()->route('barang.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        {
            $databarang = barang::findorfail($id);
            $databarang->delete();
        return redirect()->route('barang.index')->with('success', 'data berhasil di hapus');
    }
    }
 }

