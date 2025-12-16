<?php
// use App\Http\Controllers\postController;

// use App\Http\Controllers\biodataController;

// use App\Http\Controllers\walikelasController;

// use App\Http\Controllers\KelasController;

// use App\Http\Controllers\SuplierController;

// use App\Http\Controllers\barangController;

// use App\Http\Controllers\produkController;

// use App\Http\Controllers\pembeliController;

// use App\Http\Controllers\kasirController;

// use App\Http\Controllers\transaksiController;

// use App\Http\Controllers\anggotaController;

// use App\Http\Controllers\petugasController;

// use App\Http\Controllers\bukuController;

// use App\Http\Controllers\peminjamanController;
use App\Http\Controllers\tb_customerController;

use App\Http\Controllers\tb_obatController;

use App\Http\Controllers\tb_petugasController;

use App\Http\Controllers\tb_suplierController;

use App\Http\Controllers\tb_transaksiController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// route::get('about', function(){
//     return 'ini halaman about';
     
// });
//  Route::get('profil', function () {
//     return view('halaman_profile');
// });

// route::get('andika', function(){
//     return 'ini andika';
// });

// route::get('biodata', function(){
//     return 'biodata <br>'
//            .'nama : andika saputra<br>'
//            .'kelas : XI rpl 2 <br>'
//            .'tanggal lahir : 05 juli 2008 <br>'
//            .'tempat lahir : bandung <br>'
//            .'jenis kelamin : laki laki <br>'
//            .'agama : islam <br>'
//            .'alamat : sukamenak <br>'
//            .'telepon : 0892364725';
// });
// route::get('biodata2/{nama_lengkap}/{tanggal_lahir}/{tempat}', function ($nama_lengkap, $tanggal_lahir, $tempat){
//    return "<center><h3>biodata</h3><br>"
//    ."nama lengkap : $nama_lengkap <br>"
//    ."tanggal lahir : $tanggal_lahir <br>"   
//    ."tempat : $tempat";
// });
// route::get('persegipanjang/{panjang}/{lebar}', function($panjang, $lebar){
//     $sisi = $panjang * $lebar;
//     return "<h3><center>persegi panjang </h3><br>".
//            "<center>panjang : $panjang <br>"
//            . "lebar : $lebar <br>"
//            ."luasnya : $sisi ";
// });
// route::get('lingkaran/{jarijari}', function( $jarijari){
//     $hasillingkaran = 4.12 * $jarijari * $jarijari;
//     return "<h3><center>lingkaran </h3><br>".
//            "<center>jari jari : $jarijari <br>"
//            . "jari jari : $jarijari <br>"
//            ."luasnya : $hasillingkaran ";
// });
// route::get('persegi/{sisi3}/{sisi4}', function($sisi3, $sisi4){
//     $hasilpersegi = $sisi3 * $sisi4;
//     return "<h3><center>persegi </h3><br>".
//            "<center>sisi1 : $sisi3 <br>"
//            . "sisi2 : $sisi4 <br>"
//            ."luasnya : $hasilpersegi ";
// });
// route::get('segitiga/{alas}/{tinggi}', function($alas, $tinggi){
//     $hasilsegitiga = $alas * $tinggi;
//     return "<h3><center>segitiga </h3><br>"
//            ."<center>alas : $alas <br>"
//            . "tinggi : $tinggi <br>"
//            ."luasnya : $hasilsegitiga ";
// });

// route::get('siswa', function () {
//    $datasiswa = ["andika", "aden", "raka", "ahmad", "azhar"];

//    return view('siswa', compact('datasiswa'));
   
// });

// route::get('provinsi', function () {
//    $namaprovinsi = ["jawa barat", "bengkulu", "jakarta", "padang", "aceh", "maluku", "sumatra", "kalimantan", "papua", "saranjana"];

//    return view('provinsi', compact('namaprovinsi'));
   
// });
// route::resource('post', PostsController::class);

// route::resource('biodata', BiodataController::class);

// route::resource('walikelas', walikelasController::class);

// route::resource('kelas', kelasController::class);

// route::resource('suplier', SuplierController::class);

// route::resource('barang', barangController::class);

// route::resource('kasir', kasirController::class);

// route::resource('pembeli', pembeliController::class);

// route::resource('produk', produkController::class);

// route::resource('transaksi', transaksiController::class);

// route::resource('buku', bukuController::class);

// route::resource('anggota', anggotaController::class);

// route::resource('petugas', petugasController::class);

// route::resource('peminjaman', peminjamanController::class);

route::resource('tb_customer', tb_customerController::class);

route::resource('tb_obat', tb_obatController::class);

route::resource('tb_petugas', tb_petugasController::class);

route::resource('tb_suplier', tb_suplierController::class);

route::resource('tb_transaksi', tb_transaksiController::class);

// posts....................................................................

// route::get('/bio-data', [biodataController::class, 'lihatbio']);

// ({
// menampilkan semua data
//  $datapost = posts::all();

// mencari data dengan id............

// $datapost = posts::find(2);

// berdasarkan tittle/field...........

// $datapost = posts::where('title','like','membangun visi misi sukses%')->get();




// merubah record..........

// $datapost = posts::find(4);
// $datapost->title="cara 1 milliar susbcriber";
// $datapost->content="andika youtuber";
// $datapost->save();

// menghapus data..........
// $datapost = posts::find(2);
// $datapost->delete();



//menambahkan data
// $datapost           = new posts;
// $datapost->title    ="cara jadi raja iblis";
// $datapost->content  ="cara jadi iblis raja cuyy";
// $datapost->save();

// $datapost           = new posts;
// $datapost->title    ="tutorial masuk surga";
// $datapost->content  ="cara masuk surga";
// $datapost->save();

// return $datapost;

// berdasarkan parameter
// route::get('posts/{title}', function ($title) {
    // return posts::where('title', 'like', '%' . $title .  '%')->get();
    // return posts::where('title', '!=', $title)->get();
// });











// biodata.........................................................................

// });
// route::get('biodatas', function() {

//     //  $biodata = biodata::where('jenis_kelamin','like','%Laki Laki%')->get();


    
  
// });

// route::get('biodatas/laki-laki', function () {
        
//     return biodata::lakilaki()->get();
 
//     //  return $biodata;
// });
// route::get('biodatas/perempuan', function () {
        
//     return biodata::perempuan()->get();
 
//     //  return $biodata;
// });

// route::get('biodatas/{nama_lengkap}', function ($nama_lengkap) {
//     return biodata::nama_lengkap($nama_lengkap)->get();
// });

// // route Sandika........................................................................

// Route::resource('sandika', \App\Http\Controllers\Sandikaa::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
route::resource('post', postController::class); 