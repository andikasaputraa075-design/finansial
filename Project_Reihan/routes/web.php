<?php

use App\Models\Post;
use App\Models\Siswa;
use App\Models\Biodata;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('tes', function () {
    return "p";
});

Route::get('halaman1', function () {

    $siswa = ["(G)una","(O)l'Bara","(D)avin","Ilman","Dikri","Teguh","Radit","Reihan","Rakha","Jihad"];

    return view('tampil1', compact('siswa'));
});

Route::get('halaman2', function () {
    
    $hobi = ["Muncak","Baca Manga","Ngoding","Baca Komik","Maen Robelok","Muncak","Bongkar Pasang Elektronik","Balap","Main Catur","Main Perempuan"];

    return view('tampil2',compact('hobi'));
});

Route::get('halaman3', function () {

    $cita2 = ["Muncak Everest","Tentara","Hacker","Bikin Komik","Nikah Sama Nca Jamet Asli Situ Patuhanan","Muncak Everest","Kompleks","Balap","Menang Lawan Magnus Carlsen","Byone Sama Mikey"];

    return view('tampil3', compact('cita2'));
});

Route::get('post', function () {

   // return $post = Post::find(1);
   // return $biodata = Biodata::where('nama','like','%Bara%')->get();

   // merubah data
   //$post = Post::find(1);
   //$post->content = "Belajar lebih giat lagi";
   //$post->save();
   //return $post;

   //menampilkan data
   // $post = Post::all();

   //menghapus
   //$post = Post::find(1);
   //$post->delete();
   //return $post;

   //menambah
   $post = new Post;
   $post->title = "Cara menjadi teman yang baik";
   $post->content = "Menjadi teman yang baik adalah kewajiban";
   $post->save();
   return $post;


   // return view('halaman_post', compact('post'));
});

Route::get('siswa', function () {

   //return $siswa = Siswa::all();

    $siswa = Siswa::all();
    return view('halaman_siswa', compact('siswa'));

});

Route::get('biodata', function () {

   // $biodata = Biodata::all();
   // return view('halaman_biodata', compact('biodata'));

   $biodata = new Biodata;
   $biodata->nama_lengkap = "Ferry Ramdani";
   $biodata->jenis_kelamin = "Laki-laki";
   $biodata->tanggal_lahir = "2008-06-22";
   $biodata->tempat_lahir = "Bandung";
   $biodata->agama = "Islam";
   $biodata->alamat = "Cibaduyut";
   $biodata->telepon = "0813";
   $biodata->email = "feri@gmail.com";
   $biodata->save();
   return $biodata;
});
