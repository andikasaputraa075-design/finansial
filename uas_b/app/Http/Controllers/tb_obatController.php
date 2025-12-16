<?php

namespace App\Http\Controllers;

use App\Models\tb_obat;
use Illuminate\Http\Request;

class tb_obatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datatb_obat = tb_obat::all(); 
        return view('tb_obat.index', compact('datatb_obat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tb_obat.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kd_obat' => 'required|string|max:255',
            'nama_obat' => 'required|string|max:255',
            'jenis_obat' => 'required|string|max:255',
            'bentuk_obat' => 'required|string|max:255',
            'harga' => 'required|string|max:255',
            'kd_suplier' => 'required|string|max:255',
        ],[
            'kd_obat.required' => 'tindakan ini wajib di isi',
            'nama_obat.required' => 'tindakan ini wajib di isi',
            'jenis_obat.required' => 'tindakan ini wajib di isi',
            'bentuk_obat.required' => 'tindakan ini wajib di isi',
            'harga.required' => 'tindakan ini wajib di isi',
            'kd_suplier.required' => 'tindakan ini wajib di isi',
        ]);

        $datatb_obat = new tb_obat();
        $datatb_obat->kd_obat = $request->kd_obat;
        $datatb_obat->nama_obat = $request->nama_obat;
        $datatb_obat->jenis_obat = $request->jenis_obat;
        $datatb_obat->bentuk_obat = $request->bentuk_obat;
        $datatb_obat->harga = $request->harga;
        $datatb_obat->kd_suplier = $request->kd_suplier;
        $datatb_obat->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('tb_obat.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datatb_obat = tb_obat::findOrFail($id);
        return view('tb_obat.show', compact('datatb_obat'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datatb_obat = tb_obat::findOrFail($id);
        return view('tb_obat.edit', compact('datatb_obat'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kd_obat' => 'required|string|max:255',
            'nama_obat' => 'required|string|max:255',
            'jenis_obat' => 'required|string|max:255',
            'bentuk_obat' => 'required|string|max:255',
            'harga' => 'required|string|max:255',
            'kd_suplier' => 'required|string|max:255',
        ],[
            'kd_obat.required' => 'tindakan ini wajib di isi',
            'nama_obat.required' => 'tindakan ini wajib di isi',
            'jenis_obat.required' => 'tindakan ini wajib di isi',
            'bentuk_obat.required' => 'tindakan ini wajib di isi',
            'harga.required' => 'tindakan ini wajib di isi',
            'kd_suplier.required' => 'tindakan ini wajib di isi',
        ]);

        $datatb_obat = tb_obat::findOrFail($id);
        $datatb_obat->kd_obat = $request->kd_obat;
        $datatb_obat->nama_obat = $request->nama_obat;
        $datatb_obat->jenis_obat = $request->jenis_obat;
        $datatb_obat->bentuk_obat = $request->bentuk_obat;
        $datatb_obat->harga = $request->harga;
        $datatb_obat->kd_suplier = $request->kd_suplier;
        $datatb_obat->save();

        session()->flash('success', 'data berhasil di update');

        return redirect()->route('tb_obat.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $datatb_obat = tb_obat::findOrFail($id);
        $datatb_obat->delete();

        return redirect()->route('tb_obat.index')->with('success', 'data berhasil di hapus');
    }
}
