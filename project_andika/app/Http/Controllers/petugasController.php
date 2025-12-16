<?php

namespace App\Http\Controllers;


use App\Models\petugas;
use Illuminate\Http\Request;


class petugasController extends Controller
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
         $datapetugas = petugas::all(); // nama model

        return view('petugas.index', compact('datapetugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('petugas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
    [
        'nama_petugas'    => 'required|string|max:255',
        'username'        => 'required|string|max:255',
        'password'        => 'required|string|max:255',
        'email'           => 'required|string|max:255',
    ],
    [
        'nama_petugas.required'     => 'nama petugas tidak boleh kosong',
        'username.required'         => 'username tidak boleh kosong',
        'password.required'         => 'masukan password',
        'email.required'            => 'masukan email',
        
    ]
    );

        $datapetugas                   = new petugas; // nama model nya
        $datapetugas->nama_petugas     =$request->nama_petugas;
        $datapetugas->username         =$request->username;
        $datapetugas->password         =$request->password;
        $datapetugas->email            =$request->email;
        $datapetugas->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('petugas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datapetugas = petugas::findOrFail($id);
        return view('petugas.show', compact('datapetugas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datapetugas =petugas::FindOrFail($id);
        return view('petugas.edit', compact('datapetugas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $request->validate(
    [
        'nama_petugas'    => 'required|string|max:255',
        'username'        => 'required|string|max:255',
        'password'        => 'required|string|max:255',
        'email'            => 'required|string|max:255',
    ],
    [
        'nama_petugas.required'     => 'nama petugas tidak boleh kosong',
        'username.required'         => 'username tidak boleh kosong',
        'password.required'         => 'masukan password',
        'email.required'            => 'masukan email',
        
    ]
    );

        $datapetugas                   =petugas::find($id); // nama model nya
        $datapetugas->nama_petugas     =$request->nama_petugas;
        $datapetugas->username         =$request->username;
        $datapetugas->password         =$request->password;
        $datapetugas->email            =$request->email;
        $datapetugas->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('petugas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $datapetugas = petugas::findorfail($id);
        $datapetugas->delete();
        return redirect()->route('petugas.index')->with('success', 'data berhasil di hapus');
    
    }
}
