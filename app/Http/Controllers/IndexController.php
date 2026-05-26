<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(){
        $berita=DB::table('berita')->orderBy('id','desc')->limit(3)->get();
        $galeri=DB::table('galery')->orderby('id','desc')->limit(1)->get();
        return view('index', ['berita'=>$berita,'galeri'=>$galeri]);
    }
}
