<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\waliKelas;
use Illuminate\Http\Request;

class kelascontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $datakelas = kelas::all(); // nama model

        return view('kelas.index', compact('datakelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $datawalikelas = walikelas::all();
         return view('kelas.create', compact('datawalikelas'));

    }











    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         {
        $request->validate(
    [
        'nama_kelas'  => 'required|string|max:255',
        'id_walikelas' => 'required|string|max:255',
    ],
    [
        'nama_kelas.required'  => 'nama kelas tidak boleh kosong',
        'id_walikelas.required'  => 'id wali kelas wajib di isi',
        
    ]
);

    
        $datawali            = new kelas; // nama model nya
        $datawali->nama_kelas     =$request->nama_kelas;
        $datawali->id_walikelas   =$request->id_walikelas;
        $datawali->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('kelas.index');
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datawali = walikelas::all();
        $datakelas = kelas::findOrFail($id);
        return view('kelas.show', compact('kelas', 'datawali'));
    }













    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datawalikelas = walikelas::all();
        $datakelas = kelas::FindOrFail($id);
        return view('kelas.edit', compact('datakelas', 'datawalikelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
    [
        'nama_kelas'  => 'required|string|max:255',
    ],
    [
        'nama_kelas.required'  => 'nama tidak boleh kosong',
       
        
    ]
);

    
        $walikelas            = new kelas; // nama model nya
        $walikelas->nama_kelas     =$request->nama_kelas;
        $walikelas->id_walikelas   =$request->id_walikelas;
        $walikelas->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('kelas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        {
        $datakelas = kelas::findorfail($id);
        $datakelas->delete();
        return redirect()->route('kelas.index')->with('success', 'data berhasil di hapus');
    }
    }
}
