<?php

namespace App\Http\Controllers;

use App\Models\tb_petugas;
use Illuminate\Http\Request;

class tb_petugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datatb_petugas = tb_petugas::all(); 
        return view('tb_petugas.index', compact('datatb_petugas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tb_petugas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kd_petugas' => 'required|string|max:255',
            'nama_petugas' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ], [
            'kd_petugas.required' => 'tindakan ini wajib di isi',
            'nama_petugas.required' => 'tindakan ini wajib di isi',
            'no_telepon.required' => 'tindakan ini wajib di isi',
            'jenis_kelamin.required' => 'tindakan ini wajib di isi',
            'alamat.required' => 'tindakan ini wajib di isi',
        ]);

        $datatb_petugas = new tb_petugas;
        $datatb_petugas->kd_petugas = $request->kd_petugas;
        $datatb_petugas->nama_petugas = $request->nama_petugas;
        $datatb_petugas->no_telepon = $request->no_telepon;
        $datatb_petugas->jenis_kelamin = $request->jenis_kelamin;
        $datatb_petugas->alamat = $request->alamat;
        $datatb_petugas->save();

        session()->flash('success', 'Data berhasil ditambahkan');
        return redirect()->route('tb_petugas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $datatb_petugas = tb_petugas::findOrFail($id);
        return view('tb_petugas.show', compact('datatb_petugas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $datatb_petugas = tb_petugas::findOrFail($id);
        return view('tb_petugas.edit', compact('datatb_petugas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'kd_petugas' => 'required|string|max:255',
            'nama_petugas' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ], [
            'kd_petugas.required' => 'tindakan ini wajib di isi',
            'nama_petugas.required' => 'tindakan ini wajib di isi',
            'no_telepon.required' => 'tindakan ini wajib di isi',
            'jenis_kelamin.required' => 'tindakan ini wajib di isi',
            'alamat.required' => 'tindakan ini wajib di isi',
        ]);

        $datatb_petugas = tb_petugas::findOrFail($id);
        $datatb_petugas->kd_petugas = $request->kd_petugas;
        $datatb_petugas->nama_petugas = $request->nama_petugas;
        $datatb_petugas->no_telepon = $request->no_telepon;
        $datatb_petugas->jenis_kelamin = $request->jenis_kelamin;
        $datatb_petugas->alamat = $request->alamat;
        $datatb_petugas->save();

        session()->flash('success', 'Data berhasil diperbarui');
        return redirect()->route('tb_petugas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $datatb_petugas = tb_petugas::findOrFail($id);
        $datatb_petugas->delete();
        return redirect()->route('tb_petugas.index')->with('success', 'Data berhasil dihapus');
    }
}
