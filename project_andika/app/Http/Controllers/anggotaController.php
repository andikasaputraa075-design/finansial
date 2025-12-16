<?php

namespace App\Http\Controllers;


use App\Models\anggota;
use Illuminate\Http\Request;

class anggotaController extends Controller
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
         $dataanggota = anggota::all(); // nama model

        return view('anggota.index', compact('dataanggota'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('anggota.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
    [
        'nis'          => 'required|string|max:255',
        'nama_anggota' => 'required|string|max:255',
        'kelas'        => 'required|string|max:255',
        'no_telepon'   => 'required|string|max:255',
    ],
    [
        'nis.required'                => 'nis tidak boleh kosong',
        'nama_anggota.required'       => 'nama wajib di isi',
        'kelas.required'              => 'masukan kelasmu',
        'no_telepon.required'         => 'masukan nomor teleponmu',
        
    ]
    );

        $dataanggota                           = new anggota; // nama model nya
        $dataanggota->nis                      =$request->nis;
        $dataanggota->nama_anggota             =$request->nama_anggota;
        $dataanggota->kelas                    =$request->kelas;
        $dataanggota->no_telepon               =$request->no_telepon;
        $dataanggota->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('anggota.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $dataanggota = anggota::FindOrFail($id);
        return view('anggota.show', compact('dataanggota'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $dataanggota = anggota::findOrFail($id);
        return view('anggota.edit', compact('dataanggota'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate(
    [
        'nis'               => 'required|string|max:255',
        'nama_anggota'      => 'required|string|max:255',
        'kelas'             => 'required|string|max:255',
        'no_telepon'        => 'required|string|max:255',
    ],
    [
        'nis.required'                => 'nis tidak boleh kosong',
        'nama_anggota.required'       => 'nama wajib di isi',
        'kelas.required'              => 'masukan kelasmu',
        'no_telepon.required'         => 'masukan nomor teleponmu',
        
    ]
    );

        $dataanggota                           =anggota::FindOrFail($id); // nama model nya
        $dataanggota->nis                      =$request->nis;
        $dataanggota->nama_anggota             =$request->nama_anggota;
        $dataanggota->kelas                    =$request->kelas;
        $dataanggota->no_telepon               =$request->no_telepon;
        $dataanggota->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('anggota.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $dataanggota = anggota::findorfail($id);
        $dataanggota->delete();
        return redirect()->route('anggota.index')->with('success', 'data berhasil di hapus');
    
    }
}
