<?php

namespace App\Http\Controllers;


use App\Models\pembeli;
use Illuminate\Http\Request;

class pembeliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $datapembeli = pembeli::all(); // nama model

        return view('pembeli.index', compact('datapembeli'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('pembeli.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
    [
        'nama_pembeli'  => 'required|string|max:255',
        'alamat'        => 'required|string|max:255',
    ],
    [
        'nama_pembeli.required'   => 'nama pembeli tidak boleh kosong',
        'alamat.required'         => 'alamat tidak boleh kosong',
        
    ]
    );

        $datapembeli                   = new pembeli; // nama model nya
        $datapembeli->nama_pembeli     =$request->nama_pembeli;
        $datapembeli->alamat           =$request->alamat;
        $datapembeli->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('pembeli.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datapembeli = pembeli::findOrFail($id);
        return view('pembeli.show', compact('datapembeli'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datapembeli =pembeli::FindOrFail($id);
        return view('pembeli.edit', compact('datapembeli'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
    [
        'nama_pembeli'  => 'required|string|max:255',
        'alamat' => 'required|string|max:255',
    ],
    [
        'nama_pembeli.required'  => 'pembeli tidak boleh kosong',
        'alamat.required'  => 'alamat wajib di isi',
        
    ]
    );

        $datapembeli                    = pembeli::FindOrFail($id); // nama model nya
        $datapembeli->nama_pembeli      = $request->nama_pembeli;
        $datapembeli->alamat            = $request->alamat;
        $datapembeli->save();

        session()->flash('success', 'data berhasil di ubah');

        return redirect()->route('pembeli.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $datapembeli = pembeli::findorfail($id);
        $datapembeli->delete();
        return redirect()->route('pembeli.index')->with('success', 'data berhasil di hapus');
    
    }
}
