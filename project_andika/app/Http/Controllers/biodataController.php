<?php

namespace App\Http\Controllers;
use App\Models\biodata;
use Illuminate\Http\Request;


class biodataController extends Controller
{
   public function lihatbio(){
     $biodata = biodata::all();
    return view('halaman_biodata', compact('biodata'));
   }
}
