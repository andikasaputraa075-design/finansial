<?php

namespace App\Http\Controllers;


use App\Models\kasir;
use Illuminate\Http\Request;

class kasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $datakasir = kasir::all(); // nama model

        return view('kasir.index', compact('datakasir'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            return view('kasir.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    //     $request->validate(
    // [
    //     'nama_pemesanan'  => 'required|string|max:255',
    //     'telepon'        => 'required|string|max:255',
    //     'menu'           => 'required|string|max:255',
    //     'foto'           => 'required|string|max:255',
    //     'harga'          => 'required|string|max:255',
    //     'jumlah'         => 'required|string|max:255',
    //     'total_harga'        => 'required|string|max:255',
    // ],
    // [
        
    //     'nama_pemesanan'  => 'nama pemesan wajib di isi',
    //     'telepon'        => 'telepon wajib di isi',
    //     'menu'           => 'pilih menu',
    //     'foto'           => 'masukan foto',
    //     'harga'           => 'masukan harga',
    //     'jumlah'        => 'masukan jumlah',
    //     'total_harga'        => 'masukan total harga',
        
    // ]
    // );

        $datakasir                     = new kasir; // nama model nya
        $datakasir->nama_pemesanan     =$request->nama_pemesanan;
        $datakasir->telepon            =$request->telepon;
        $datakasir->menu               =$request->menu;
        
        if ($request ->hasFile('foto')) {
            $img = $request->file('foto');
            $name = rand(1000, 9999) . $img->getClientOriginalName();
            $img->move('images/kasir/', $name);
            $datakasir->foto = $name;
        }
        $datakasir->harga              =$request->harga;
        $datakasir->jumlah             =$request->jumlah;
        $datakasir->total_harga        =$request->total_harga;
        $datakasir->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('kasir.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datakasir = kasir::findOrFail($id);
        return view('kasir.show', compact('datakasir'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datakasir = kasir::FindOrFail($id);
        return view('kasir.edit', compact('datakasir'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $request->validate(
    [
        'nama_pemesanan'  => 'required|string|max:255',
        'telepon'        => 'required|string|max:255',
        'menu'        => 'required|string|max:255',
        'foto'        => 'required',
        'harga'        => 'required|string|max:255',
        'jumlah'        => 'required|string|max:255',
        'total_harga'        => 'required|string|max:255',
    ],
    [
        
        'nama_pemesanan'  => 'nama pemesan wajib di isi',
        'telepon'        => 'telepon wajib di isi',
        'menu'        => 'pilih menu',
        'foto'        => 'masukan foto',
        'harga'        => 'masukan harga',
        'jumlah'        => 'masukan jumlah',
        'total_harga'        => 'masukan total harga',
        
    ]
    );

        $datakasir                     = Kasir::findOrFail($id); // nama model nya
        $datakasir->nama_pemesanan     =$request->nama_pemesanan;
        $datakasir->telepon            =$request->telepon;
        $datakasir->menu               =$request->menu;
        
         if ($request ->hasFile('foto')) {
            $img = $request->file('foto');
            $name = rand(1000, 9999) . $img->getClientOriginalName();
            $img->move('images/kasir/', $name);
            $datakasir->foto = $name;
        }
        $datakasir->harga              =$request->harga;
        $datakasir->jumlah             =$request->jumlah;
        $datakasir->total_harga        =$request->total_harga;
        $datakasir->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('kasir.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
            
        $datakasir = kasir::findOrFail($id);
        $datakasir->delete();
        return redirect()->route('kasir.index')->with('success', 'data berhasil di hapus');
    }
}
