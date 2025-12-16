<?php

namespace App\Http\Controllers;

use App\Models\walikelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class walikelascontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $walikelas = walikelas::all();

        return view('walikelas.index', compact('walikelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('walikelas.create');
    }

    /**
     * Store a newly createwalid resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
    [
        'nama_walikelas'  => 'required|string|max:255',
        'jenis_kelamin' => 'required|string|max:255',
    ],
    [
        'nama_walikelas.required'  => 'nama tidak boleh kosong',
        'jenis_kelamin.required'  => 'jenis kelamin wajib di isi',
        
    ]
);

    
        $walikelas                     = new walikelas; // nama model nya
        $walikelas->nama_walikelas     =$request->nama_walikelas;
        $walikelas->jenis_kelamin      =$request->jenis_kelamin;
        if ($request ->hasFile('foto')) {
            $img = $request->file('foto');
            $name = rand(1000, 9999) . $img->getClientOriginalName();
            $img->move('images/walikelas/', $name);
            $walikelas->foto = $name;
        }
        $walikelas->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('walikelas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $walikelas = walikelas::findOrFail($id);
        return view('walikelas.show', compact('walikelas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $walikelas = walikelas::FindOrFail($id);
        return view('walikelas.edit', compact('walikelas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
                $request->validate(
    [
        'nama_walikelas'  => 'required|string|max:255',
        'jenis_kelamin' => 'required|string|max:255',
    ],
    [
        'nama_walikelas.required'  => 'nama tidak boleh kosong',
        'jenis_kelamin.required'  => 'jenis kelamin wajib di isi',
        
    ]
    );

        $walikelas                    = walikelas::FindOrFail($id); // nama model nya
        $walikelas->nama_walikelas    =$request->nama_walikelas;
        $walikelas->jenis_kelamin     =$request->jenis_kelamin;
         if ($request ->hasFile('foto')) {
            $img = $request->file('foto');
            $name = rand(1000, 9999) . $img->getClientOriginalName();
            $img->move('images/walikelas/', $name);
            $walikelas->foto = $name;
        }
        $walikelas->save();

        session()->flash('success', 'data berhasil di ubah');

        return redirect()->route('walikelas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $walikelas = walikelas::findorfail($id);
        if($walikelas->foto) {
            $FilePath = public_path('image/walikelas/' . $walikelas->foto);
            if (file::excists($filePath)) {
               file::delete($filePath);

            }
        }
        $walikelas->delete();
        return redirect()->route('walikelas.index')->with('success', 'data berhasil di hapus');
    }
}
