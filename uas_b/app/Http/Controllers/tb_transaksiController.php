<?php

namespace App\Http\Controllers;


use App\Models\tb_customer;
use App\Models\tb_petugas;
use App\Models\tb_obat;
use App\Models\tb_transaksi;
use Illuminate\Http\Request;

class tb_transaksiController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            $datatb_transaksi = tb_transaksi::all(); 

        return view('tb_transaksi.index', compact('datatb_transaksi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $datatb_customer        = tb_customer::all();
        $datatb_petugas         = tb_petugas::all();
        $datatb_obat            = tb_obat::all();
        $datatb_transaksi       = tb_transaksi::all();
         return view('tb_transaksi.create', compact('datatb_transaksi', 'datatb_petugas','datatb_obat', 'datatb_customer'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate(
    [
        'id_transaksi.required'      => '        required',
        'tanggal_transaksi.required' => '        required',
        'tb_petugas.required'        => '        required',
        'tb_customer.required'       => '        required',
        'tb_obat.required'          => '        required',
        'jumlah.required'           => '        required',
        'jumlah_beli.required'   => '        required',
        'total_bayar.required'  => '        required|',
    ],
    [
        'id_transaksi.required'      => 'id anggota tidak boleh kosong',
        'tanggal_transaksi.required' => 'id anggota tidak boleh kosong',
        'tb_petugas.required'        => 'id anggota tidak boleh kosong',
        'tb_customer.required'       => 'id petugas tidak boleh kosong',
        'tb_obat.required'          => 'id buku tidak boleh kosong',
        'jumlah.required'           => 'masukan jumlah  tampil di sini',
        'jumlah_beli.required'   => 'masukan tanggal pinjam',
        'total_bayar.required'  => 'masukan tanggal kembali  wajib di isi',
        
    ]
        
); 
        $datatb_transaksi = new tb_transaksi();
        $datatb_transaksi->id_transaksi       = $request->id_transaksi;
        $datatb_transaksi->tanggal_transaksi       = $request->tanggal_transaksi;
        $datatb_transaksi->datatb_petugas          = $request->kd_petugas;
        $datatb_transaksi->datatb_customer         = $request->kd_customer;
        $datatb_transaksi->datatb_obat          = $request->kd_obat;
        $datatb_transaksi->jumlah_beli           = $request->jumlah_beli;
        $datatb_transaksi->total_bayar           = $request->total_bayar;
        $datatb_transaksi->save();

                session()->flash('success', 'perubahan berhasil');

        return redirect()->route('tb_transaksi.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $datatb_transaksi = tb_transaksi::findOrFail($id);
        return view('tb_transaksi.show', compact( 'datatb_transaksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datatb_petugas     = tb_petugas::all();
        $datatb_customer    = tb_customer::all();
        $datatb_obat        = tb_obat::all();
        $datatb_transaksi   = tb_transaksi::findOrFail($id);
        return view('tb_transaksi.edit', compact('datatb_transaksi', 'datatb_petugas', 'datatb_customer', 'datatb_obat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          
        $request->validate(
    [
        'id_transaksi.required'      => '        required',
        'tanggal_transaksi.required' => '        required',
        'tb_petugas.required'        => '        required',
        'tb_customer.required'       => '        required',
        'tb_obat.required'          => '        required',
        'jumlah.required'           => '        required',
        'jumlah_beli.required'   => '        required',
        'total_bayar.required'  => '        required|',
    ],
    [
        'id_transaksi.required'      => 'id anggota tidak boleh kosong',
        'tanggal_transaksi.required' => 'id anggota tidak boleh kosong',
        'tb_petugas.required'        => 'id anggota tidak boleh kosong',
        'tb_customer.required'       => 'id petugas tidak boleh kosong',
        'tb_obat.required'          => 'id buku tidak boleh kosong',
        'jumlah.required'           => 'masukan jumlah  tampil di sini',
        'jumlah_beli.required'   => 'masukan tanggal pinjam',
        'total_bayar.required'  => 'masukan tanggal kembali  wajib di isi',
        
    ]
        
); 
        $datatb_transaksi = new tb_transaksi();
        $datatb_transaksi->id_transaksi            = $request->id_transaksi;
        $datatb_transaksi->tanggal_transaksi       = $request->tanggal_transaksi;
        $datatb_transaksi->datatb_petugas          = $request->kd_petugas;
        $datatb_transaksi->datatb_customer         = $request->kd_customer;
        $datatb_transaksi->datatb_obat             = $request->kd_obat;
        $datatb_transaksi->jumlah_beli             = $request->jumlah_beli;
        $datatb_transaksi->total_bayar             = $request->total_bayar;
        $datatb_transaksi->save();

                session()->flash('success', 'perubahan berhasil');

        return redirect()->route('tb_transaksi.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        {
            $datatb_transaksi = tb_transaksi::findorfail($id);
            $datatb_transaksi->delete();
        return redirect()->route('tb_transaksi.index')->with('success', 'data berhasil di hapus');
    }
    }
 }

