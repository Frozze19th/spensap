<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    //Memperilhatkan halaman galeri
    public function showgal(){
        $galeri=DB::table('galery')->orderby('id', 'desc')->get();
        return view('galeri', ['galeri'=>$galeri]);
    }
    //Proses penambahan link galeri
    public function tambahgal(Request $gals) {
        //Validasi
        $gals->validate([
            'judul'=>'required',
            'link'=>'required'
        ], [
            'judul.required'=>'Judul harus diisi',
            'link.required'=>'Link harus diisi',
        ]);
        // insert DB
        DB::table('galery')->insert([
            'judul'=>$gals->judul,
            'link'=>$gals->link,
        ]);
        return redirect()->action([GaleriController::class,'showgal'])->with('message','Data berhasil ditambahkan');
    }
    //Menampilkan halaman update galeri
    public function editgal($id)
    {
	$galeri=DB::table('galery')->where('id',$id)->get();
    return view('gallery/updategal',['galeri' => $galeri]);
    }

    //UPDATE galeri
    public function updategal(Request $gals)
    {
    //Validasi data
        $gals->validate([
            'judul'=>'required',
            'link'=>'required'
        ], [
            'judul.required'=>'Judul harus diisi',
            'link.required'=>'Link harus diisi',
        ]);
    //Update DB
	    DB::table('galery')->where('id',$gals->id)->update([
            'judul'=>$gals->judul,
            'link'=>$gals->link
	    ]);
        return redirect()->action([GaleriController::class,'showgal'])->with('message','Data berhasil ditambahkan');
    }   

    //Hapus galeri
    public function hapusgal($id)
    {
        //menghapus record dari DB
	    DB::table('galery')->where('id',$id)->delete();
        return redirect()->action([GaleriController::class,'showgal'])->with('message','Data berhasil ditambahkan');
    }
}
