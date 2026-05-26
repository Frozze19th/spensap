<?php

namespace App\Http\Controllers;

use App\Models\Docs;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use phpDocumentor\Reflection\Types\Null_;


class DocsController extends Controller
{   
    //Memperlihatkan file ke halaman profile->struktur organisasi
    public function showorgansekolah(){
        $docs = DB::table('docs')->where('id','1')->get();
        return view('profile/strukturs', ['docs'=>$docs]);
    }
    //Memperlihatkan file ke halaman siswa->osis
    public function showorganosis(){
        $docs = DB::table('docs')->where('id','2')->get();
        return view('siswa/osis', ['docs'=>$docs]);
    }
    //Memperlihatkan halaman tentang
    public function showttg(){
        $docs = DB::table('docs')->where('id','3')->get();
        return view('ttg', ['docs'=>$docs]);
    }
    //Memperlihatkan halaman menu dokumen
    public function showdocs(){
        $docs = DB::table('docs')->orderby('nama', 'asc')->get();
        return view('docs/tambahdocs', ['docs'=>$docs]);
    }
    
    //Proses penambahan dokumen
    public function tambahdokumen(Request $docs) {
        //Validasi
        $docs->validate([
            'nama'=>'required',
            'link'=>'required|file|mimes:pdf'
        ], [
            'nama.required'=>'Nama dokumen harus diisi',
            'link.mimes'=>'dokumen harus berformat: .pdf',
            'link.required'=>'dokumen harus ada'
        ]);
        //memasukkan file
            //Menamai dan membuat file
            $file=time().'F.'.$docs->link->extension();
            $docs->link->move(public_path('docs'),$file);
        // insert DB
        DB::table('docs')->insert([
            'link'=>$file,
            'nama'=>$docs->nama
        ]);
        return redirect()->action([DocsController::class,'showdocs'])->with('message','Dokumen berhasil ditambahkan');
    }

    public function updatedocs(Request $docs)
    {
    //Validasi data
        $docs->validate([
            'link'=>'required'
        ], [
            'link.required'=>'Link harus diisi',
        ]);
        $file = Docs::findorFail($docs->id);
        $path = (public_path('docs/'.$file->link));
        unlink($path);
        $fileName=time().'F.'.$docs->link->extension();
        $docs->link->move(public_path('docs'),$fileName);

        DB::table('docs')->where('id',$docs->id)->update([
            'link'=>$fileName
        ]);
        return redirect()->action([DocsController::class,'showdocs'])->with('message','Dokumen berhasil diubah');
    }   
}
