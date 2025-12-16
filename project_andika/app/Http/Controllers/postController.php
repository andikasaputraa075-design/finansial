<?php

namespace App\Http\Controllers;

use App\Models\posts;
use Illuminate\Http\Request;

class postController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() // menampilkan semua data.......................
    {
        $datapost = Posts::all(); // nama model

        return view('post.index', compact('datapost'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() //menambahkan data...........................
    {
        return view('post.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) //menambahkan data.........................
    {
$request->validate(
    [
        'title'  => 'required|string|max:255',
        'content' => 'required|string|max:255',
    ],
    [
        'title.required'  => 'title tidak boleh kosong',
        'content.required'  => 'content tidak boleh kosong',
        
    ]
    );

        $posts            = new posts; // nama model nya
        $posts->title     =$request->title;
        $posts->content   =$request->content;
        $posts->save();

        session()->flash('success', 'data berhasil di tambahkan');

        return redirect()->route('post.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)//menampilkan data yang di pilih....................
    {
        $datapost = posts::findOrFail($id);
        return view('post.show', compact('datapost'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)//merubah data.......................
    {
        $datapost = posts::FindOrFail($id);
        return view('post.edit', compact('datapost'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) //merubah data..................
    {
        $posts            = posts::FindOrFail($id); // nama model nya
        $posts->title     =$request->title;
        $posts->content   =$request->content;
        $posts->save();

        session()->flash('success', 'data berhasil di ubah');

        return redirect()->route('post.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) //menghapus data.........................
    {
        $post = posts::findorfail($id);
        $post->delete();
        return redirect()->route('post.index')->with('success', 'data berhasil di hapus');
    }
}
