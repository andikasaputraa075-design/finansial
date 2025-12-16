<?php

namespace App\Http\Controllers;


use App\Models\buku;
use Illuminate\Http\Request;

class bukuController extends Controller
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
         $databuku = buku::all(); // nama model

        return view('buku.index', compact('databuku'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
            return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
    [
        'kode_buku'          => 'required|string',
        'judul'              => 'required|string',
        'pengarang'          => 'required|string',
        'penerbit'           => 'required|string',
        'tahun_terbit'       => 'required|string',
        'stok'               => 'required|string',
    ],
    [
        'kode_buku.required'      => 'kode buku tidak boleh kosong',
        'judul.required'          => 'judul buku wajib di isi, tidak boleh kosong',
        'pengarang.required'      => 'masukan perngarang',
        'penerbit.required'       => 'penerbit tidak boleh kosong',
        'tahun_terbit.required'   => 'masukan tahun terbit, tidak boleh kosong',
        'stok.required'           => 'masukan stok',
        
    ]
    );

        $databuku                   = new buku(); // nama model nya
        $databuku->kode_buku        =$request->kode_buku;
        $databuku->judul            =$request->judul;
        $databuku->pengarang        =$request->pengarang;
        $databuku->penerbit         =$request->penerbit;
        $databuku->tahun_terbit     =$request->tahun_terbit;
        $databuku->stok             =$request->stok;
        if ($request ->hasFile('cover')) {
            $img = $request->file('cover');
            $name = rand(1000, 9999) . $img->getClientOriginalName();
            $img->move('images/buku/', $name);
            $databuku->cover = $name;
        }

        $databuku->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('buku.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $databuku = buku::FindOrFail($id);
        return view('buku.show', compact('databuku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $databuku = buku::FindOrFail($id);
        return view('buku.edit', compact('databuku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $request->validate(
    [
        'kode_buku'          => 'required|string|max:255',
        'judul'              => 'required|string|max:255',
        'pengarang'          => 'required|string|max:255',
        'penerbit'           => 'required|string|max:255',
        'tahun_terbit'       => 'required|string|max:255',
        'stok'               => 'required|string|max:255',
        'cover'              => 'required|string|max:255',
    ],
    [
        'kode_buku.required'      => 'kode buku tidak boleh kosong',
        'judul.required'          => 'judul buku wajib di isi, tidak boleh kosong',
        'pengarang.required'      => 'masukan perngarang',
        'penerbit.required'       => 'penerbit tidak boleh kosong',
        'tahun_terbit.required'   => 'masukan tahun terbi, tidak boleh kosong',
        'stok.required'           => 'masukan stok',
        'cover.required'          => 'alamat tidak boleh kosong',
        
    ]
    );

        $databuku                   = buku::FindOrfail($id); // nama model nya
        $databuku->kode_buku        =$request->kode_buku;
        $databuku->judul            =$request->judul;
        $databuku->pengarang        =$request->pengarang;
        $databuku->penerbit         =$request->penerbit;
        $databuku->tahun_terbit     =$request->tahun_terbit;
        $databuku->stok             =$request->stok;

        if ($request ->hasFile('cover')) {
            $img = $request->file('cover');
            $name = rand(1000, 9999) . $img->getClientOriginalName();
            $img->move('images/buku/', $name);
            $databuku->cover = $name;
        }
         $databuku->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('buku.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $databuku = buku::findorfail($id);
        $databuku->delete();
        return redirect()->route('buku.index')->with('success', 'data berhasil di hapus');
    
    }
}
