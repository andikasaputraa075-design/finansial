<?php

namespace App\Http\Controllers;


use App\Models\petugas;
use App\Models\anggota;
use App\Models\buku;
use App\Models\peminjaman;
use Illuminate\Http\Request;

class peminjamanController extends Controller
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
            $datapeminjaman = peminjaman::all(); 

        return view('peminjaman.index', compact('datapeminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $petugas     = petugas::all();
        $buku        = buku::all();
        $anggota     = anggota::all();
        $peminjaman  = peminjaman::all();
         return view('peminjaman.create', compact('peminjaman', 'petugas','buku', 'anggota'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate(
    [
        'id_anggota' => 'required|string|max:255',
        'id_petugas' => 'required|string|max:255',
        'id_buku' => 'required|string|max:255',
        'jumlah'  => 'required|string|max:255',
        'tanggal_pinjam' => 'required|string|max:255',
        'tanggal_pembeli' => 'required|string|max:255',
    ],
    [
        'id_anggota.required'       => 'id anggota tidak boleh kosong',
        'id_petugas.required'       => 'id petugas tidak boleh kosong',
        'id_buku.required'          => 'id buku tidak boleh kosong',
        'jumlah.required'           => 'masukan jumlah  tampil di sini',
        'tanggal_pinjam.required'   => 'masukan tanggal pinjam',
        'tanggal_pembeli.required'  => 'masukan tanggal kembali  wajib di isi',
        
    ]
        
); 
        $datapeminjaman = new peminjaman();
        $datapeminjaman->id_anggota       = $request->id_anggota;
        $datapeminjaman->id_petugas       = $request->id_petugas;
        $datapeminjaman->id_buku          = $request->id_buku;
        $datapeminjaman->jumlah           = $request->jumlah;
        $datapeminjaman->tanggal_pinjam   = $request->tanggal_pinjam;
        $datapeminjaman->tanggal_pembeli  = $request->tanggal_pembeli;
        $datapeminjaman->save();

                session()->flash('success', 'perubahan berhasil');

        return redirect()->route('peminjaman.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $datapeminjaman = peminjaman::findOrFail($id);
        return view('peminjaman.show', compact( 'datapeminjaman'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datapetugas    = petugas::all();
        $dataanggota    = anggota::all();
        $databuku       = buku::all();
        $datapeminjaman = peminjaman::findOrFail($id);
        return view('peminjaman.edit', compact('datapeminjaman', 'dataanggota', 'datapetugas', 'databuku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
           $request->validate(
    [
        'id_anggota' => 'required|string|max:255',
        'id_petugas' => 'required|string|max:255',
        'id_buku' => 'required|string|max:255',
        'jumlah'  => 'required|string|max:255',
        'tanggal_pinjam' => 'required|string|max:255',
        'tanggal_pembeli' => 'required|string|max:255',
    ],
    [
        'id_anggota.required'       => 'id anggota tidak boleh kosong',
        'id_petugas.required'       => 'id petugas tidak boleh kosong',
        'id_buku.required'          => 'id buku tidak boleh kosong',
        'jumlah.required'           => 'masukan jumlah  tampil di sini',
        'tanggal_pinjam.required'   => 'masukan tanggal pinjam',
        'tanggal_pembeli.required'  => 'masukan tanggal kembali  wajib di isi',
        
    ]
        
); 
        $datapeminjaman =  peminjaman::findOrFail($id);
        $datapeminjaman->id_anggota       = $request->id_anggota;
        $datapeminjaman->id_petugas       = $request->id_petugas;
        $datapeminjaman->id_buku          = $request->id_buku;
        $datapeminjaman->jumlah           = $request->jumlah;
        $datapeminjaman->tanggal_pinjam   = $request->tanggal_pinjam;
        $datapeminjaman->tanggal_pembeli  = $request->tanggal_pembeli;
        $datapeminjaman->save();

                session()->flash('success', 'perubahan berhasil');

        return redirect()->route('peminjaman.index');   
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        {
            $datapeminjaman = peminjaman::findorfail($id);
            $datapeminjaman->delete();
        return redirect()->route('peminjaman.index')->with('success', 'data berhasil di hapus');
    }
    }
 }

