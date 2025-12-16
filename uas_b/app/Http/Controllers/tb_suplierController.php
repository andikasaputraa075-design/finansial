<?php

namespace App\Http\Controllers;

use App\Models\tb_suplier;
use App\Models\tb_obat; // pastikan ini model obat
use Illuminate\Http\Request;

class tb_suplierController extends Controller
{
    public function index()
    {
        $datatb_suplier = tb_suplier::all();
        return view('tb_suplier.index', compact('datatb_suplier'));
    }

    public function create()
    {
        // Kirim data obat ke view supaya select bisa terisi
        $datatb_obat = tb_obat::all();
        return view('tb_suplier.create', compact('datatb_obat'));
    }

    public function store(Request $request)
    {
          $request->validate ([
            'kd_suplier'   => 'required|string|max:255',
            'nama_suplier' => 'required|string|max:255',
            'no_telepon'   => 'required|string|max:20',
            'nama_obat'    => 'required|string|max:255',
            'jumlah'       => 'required|integer|min:1',
            'alamat_suplier'=> 'required|string|max:255',
        ],
        [
            'kd_suplier.required'   => 'KD Supplier wajib diisi',
            'nama_suplier.required' => 'Nama Supplier wajib diisi',
            'no_telepon.required'   => 'No Telepon wajib diisi',
            'nama_obat'             => 'required|exists:nama_obat,id',   
            'jumlah.required'       => 'Jumlah wajib diisi',
            'alamat_suplier.required'=> 'Alamat Supplier wajib diisi',
        ]);

        $datatb_suplier = tb_suplier($id);
        $datatb_suplier->update([
            
            'kd_suplier'   => $request->kd_suplier,
            'nama_suplier' => $request->nama_suplier,
            'no_telepon'   => $request->no_telepon,
            'nama_obat'    => $request->nama_obat,
            'jumlah'       => $request->jumlah,
            'alamat_suplier'=> $request->alamat_suplier,
        ]);

        session()->flash('success', 'Data berhasil diupdate');
        return redirect()->route('tb_suplier.index');
    }

    public function show(string $id)
    {
        $datatb_suplier = tb_suplier::findOrFail($id);
        return view('tb_suplier.show', compact('datatb_suplier'));
    }

    public function edit(string $id)
    {
        $datatb_suplier = tb_suplier::findOrFail($id);
        $datatb_obat = tb_obat::all(); // kirim data obat untuk edit select
        return view('tb_suplier.edit', compact('datatb_suplier', 'datatb_obat'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kd_suplier'   => 'required|string|max:255',
            'nama_suplier' => 'required|string|max:255',
            'no_telepon'   => 'required|string|max:20',
            'nama_obat'    => 'required|exists:nama_obat,id',
            'jumlah'       => 'required|integer|min:1',
            'alamat_suplier'=> 'required|string|max:255',
        ], [
            'kd_suplier.required'   => 'KD Supplier wajib diisi',
            'nama_suplier.required' => 'Nama Supplier wajib diisi',
            'no_telepon.required'   => 'No Telepon wajib diisi',
            'datatb_obat.required'  => 'Obat wajib dipilih',
            'jumlah.required'       => 'Jumlah wajib diisi',
            'alamat_suplier.required'=> 'Alamat Supplier wajib diisi',
        ]);

        $datatb_suplier = tb_suplier::findOrFail($id);
        
        $datatb_suplier->update([

            'kd_suplier'   => $request->kd_suplier,
            'nama_suplier' => $request->nama_suplier,
            'no_telepon'   => $request->no_telepon,
            'nama_obat'    => $request->nama_obat,
            'jumlah'       => $request->jumlah,
            'alamat_suplier'=> $request->alamat_suplier,
        ]);

        session()->flash('success', 'Data berhasil diupdate');
        return redirect()->route('tb_suplier.index');
    }

    public function destroy(string $id)
    {
        $datatb_suplier = tb_suplier::findOrFail($id);
        $datatb_suplier->delete();

        return redirect()->route('tb_suplier.index')->with('success', 'Data berhasil dihapus');
    }
}
