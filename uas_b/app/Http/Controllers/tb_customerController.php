<?php

namespace App\Http\Controllers;

use App\Models\tb_customer;
use Illuminate\Http\Request;

class tb_customerController extends Controller
{
    public function index()
    {
        $datatb_customer = tb_customer::all();
        return view('tb_customer.index', compact('datatb_customer'));
    }

    public function create()
    {
        return view('tb_customer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kd_customer' => 'required|string|unique:tb_customers,kd_customer',
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
        ]);

        tb_customer::create($request->all());

        return redirect()->route('tb_customer.index')
            ->with('success', 'Customer berhasil ditambahkan');
    }

    public function show($id)
    {
        $datatb_customer = tb_customer::findOrFail($id);
        return view('tb_customer.show', compact('datatb_customer'));
    }

    public function edit($id)
    {
        $datatb_customer = tb_customer::findOrFail($id);
        return view('tb_customer.edit', compact('datatb_customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kd_customer' => 'required|string|unique:tb_customers,kd_customer,' . $id,
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string',
        ]);

        $datatb_customer = tb_customer::findOrFail($id);
        $datatb_customer->update($request->all());

        return redirect()->route('tb_customer.index')
            ->with('success', 'Customer berhasil diupdate');
    }

    public function destroy($id)
    {
        $datatb_customer = tb_customer::findOrFail($id);
        $datatb_customer->delete();

        return redirect()->route('tb_customer.index')
            ->with('success', 'Customer berhasil dihapus');
    }
}
