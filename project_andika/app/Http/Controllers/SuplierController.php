<?php

namespace App\Http\Controllers;


use App\Models\Suplier;
use Illuminate\Http\Request;

class SuplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $datasuplier = Suplier::all(); // nama model

        return view('suplier.index', compact('datasuplier'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('suplier.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
    [
        'nama_suplier'  => 'required|string|max:255',
        'alamat'        => 'required|string|max:255',
    ],
    [
        'nama_suplier.required'   => 'suplier tidak boleh kosong',
        'alamat.required'         => 'alamat tidak boleh kosong',
        
    ]
    );

        $datasuplier                   = new Suplier; // nama model nya
        $datasuplier->nama_suplier     =$request->nama_suplier;
        $datasuplier->alamat           =$request->alamat;
        $datasuplier->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('suplier.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datasuplier = Suplier::findOrFail($id);
        return view('suplier.show', compact('datasuplier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datasuplier = Suplier::FindOrFail($id);
        return view('suplier.edit', compact('datasuplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
    [
        'nama_suplier'  => 'required|string|max:255',
        'alamat' => 'required|string|max:255',
    ],
    [
        'nama_suplier.required'  => 'suplier tidak boleh kosong',
        'alamat.required'  => 'alamat wajib di isi',
        
    ]
    );

        $datasuplier                    = Suplier::FindOrFail($id); // nama model nya
        $datasuplier->nama_suplier      = $request->nama_suplier;
        $datasuplier->alamat            = $request->alamat;
        $datasuplier->save();

        session()->flash('success', 'data berhasil di ubah');

        return redirect()->route('suplier.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $datasuplier = Suplier::findorfail($id);
        $datasuplier->delete();
        return redirect()->route('suplier.index')->with('success', 'data berhasil di hapus');
    
    }
}
