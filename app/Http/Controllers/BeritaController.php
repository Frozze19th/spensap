<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use phpDocumentor\Reflection\Types\Null_;

class BeritaController extends Controller
{
    public function showberita(){
        $beritas = DB::table('berita')->orderby('id', 'desc')->paginate(6);
        return view('berita/daftarberita', ['beritas'=>$beritas]);
    }

    public function detailberita($id){
        $berita=DB::table('berita')->where('id',$id)->get();
	return view('berita/detailberita',['berita' => $berita]);
    }

    //Halaman untuk mengisi berita
    public function tambahberita(Request $beritas) {
        //Validasi
        $beritas->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'gambar' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'isi' => 'required',
            'file1'=>'required_with_all:file2,file3|file|mimes:pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi',
            'file2'=>'required_with:file3|file|mimes:pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi',
            'file3'=>'file|mimes:pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi'
        ], [
            'judul.required'=>'Judul harus diisi',
            'kategori.required'=>'Kategori harus diisi',
            'gambar.mimes'=>'Format file gambar harus jpeg,png,jpg,gif,svg.',
            'isi.required'=>'Lho kok berita tidak ada isinya?',
            'file1.mimes'=>'File harus berformat: pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi.',
            'file2.mimes'=>'File harus berformat: pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi.',
            'file3.mimes'=>'File harus berformat: pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi.',
        ]);

        if(isset($beritas->gambar)){
        //Menamai dan membuat file gambar
        $gambar=time().'G.'.$beritas->gambar->extension();
        $beritas->gambar->move(public_path('berita/gambar'),$gambar);
        }
        else{
            $gambar=Null;
        }
        if(isset($beritas->file1)){
        //Menamai dan membuat fie 1
        $file1=time().'F1.'.$beritas->file1->extension();
        $beritas->file1->move(public_path('berita/file'),$file1);
        }
        else{
            $file1=Null;
        }
        if(isset($beritas->file2)){
        //Menamai dan membuat fie 2
        $file2=time().'F2.'.$beritas->file2->extension();
        $beritas->file2->move(public_path('berita/file'),$file2);
        }
        else{
            $file2=Null;
        }
        if(isset($beritas->file3)){
        //Menamai dan membuat fie 3
        $file3=time().'F3.'.$beritas->file3->extension();
        $beritas->file3->move(public_path('berita/file'),$file3);
        }
        else{
            $file3=Null;
        }
        // insert DB
        DB::table('berita')->insert([
            'judul'=>$beritas->judul,
            'kategori'=>$beritas->kategori,
            'gambar'=>$gambar,
            'isi'=>$beritas->isi,
            'file1'=>$file1,
            'file2'=>$file2,
            'file3'=>$file3
        ]);
        return redirect()->action([BeritaController::class,'showberita'])->with('message','Berita berhasil disimpan');
    }

    //Buka halaman update Berita yang dipilih
    public function ubahberita($id)
    {
	$berita = DB::table('berita')->where('id',$id)->get();
	return view('berita/updateberita',['berita' => $berita]);
    }

    //UPDATE Berita
    public function updateberita(Request $beritas)
    {
    //Validasi data
        $beritas->validate([
            'judul' => 'required',
            'kategori' => 'required',
            'gambar' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'isi' => 'required',
            'file1'=>'required_with_all:file2,file3|file|mimes:pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi',
            'file2'=>'required_with:file3|file|mimes:pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi',
            'file3'=>'file|mimes:pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi'
        ], [
            'judul.required'=>'Judul harus diisi',
            'kategori.required'=>'Kategori harus diisi',
            'gambar.mimes'=>'Format file gambar harus jpeg,png,jpg,gif,svg.',
            'isi.required'=>'Lho kok berita tidak ada isinya?',
            'file1.mimes'=>'File harus berformat: pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi.',
            'file2.mimes'=>'File harus berformat: pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi.',
            'file3.mimes'=>'File harus berformat: pdf,jpeg,png,jpg,gif,svg,mp4,mp3,mpeg,avi.',
        ]);
    //Update DB
	    DB::table('berita')->where('id',$beritas->id)->update([
            'judul'=>$beritas->judul,
            'kategori'=>$beritas->kategori,
            'isi'=>$beritas->isi,
	    ]);
    //Update dan delete gambar
        if(isset($beritas->gambar)){
            $file = Berita::findorFail($beritas->id);
            $path = (public_path('berita/gambar/'.$file->gambar));
            unlink($path);
            $imageName=time().'G.'.$beritas->gambar->extension();
            $beritas->gambar->move(public_path('berita/gambar'),$imageName);

            DB::table('berita')->where('id',$beritas->id)->update([
                'gambar'=>$imageName
            ]);
        }
    //Update dan delete file1
        if(isset($beritas->file1)){
            $file = Berita::findorFail($beritas->id);
            $path = (public_path('berita/file/'.$file->file1));
            unlink($path);
            $File1=time().'F1.'.$beritas->file1->extension();
            $beritas->file1->move(public_path('berita/file'),$File1);

            DB::table('berita')->where('id',$beritas->id)->update([
                'file1'=>$File1
            ]);
        }
        //Update dan delete file2
        if(isset($beritas->file2)){
            $file = Berita::findorFail($beritas->id);
            $path = (public_path('berita/file/'.$file->file2));
            unlink($path);
            $File2=time().'F2.'.$beritas->file2->extension();
            $beritas->file2->move(public_path('berita/file'),$File2);

            DB::table('berita')->where('id',$beritas->id)->update([
                'file2'=>$File2
            ]);
        }
        //Update dan delete file3
        if(isset($beritas->file3)){
            $file = Berita::findorFail($beritas->id);
            $path = (public_path('berita/file/'.$file->file3));
            unlink($path);
            $File3=time().'F3.'.$beritas->file3->extension();
            $beritas->file3->move(public_path('berita/file'),$File3);

            DB::table('berita')->where('id',$beritas->id)->update([
                'file3'=>$File3
            ]);
        }
        $berita=DB::table('berita')->where('id',$beritas->id)->get();
	    return view('berita/detailberita',['berita' => $berita])->with('message','Berita berhasil diubah');   
    }   
    //Jika tombol hapus dipencet
    public function hapusberita($id)
    {
    $file = Berita::findorFail($id);
    //memamnggil gambar
    if(isset($file->gambar)){
    $path = (public_path('berita/gambar/'.$file->gambar));
    //menghapus file
    unlink($path);
    }
    //Menghapus file1
    if(isset($file->file1)){
    $path = (public_path('berita/file/'.$file->file1));
    //menghapus file
    unlink($path);
    }
    //Menghapus file2
    if(isset($file->file2)){
    $path = (public_path('berita/file/'.$file->file2));
    //menghapus file
    unlink($path);
    }
    //Menghapus file3
    if(isset($file->file3)){
    $path = (public_path('berita/file/'.$file->file3));
    //menghapus file
    unlink($path);
    }
    //menghapus record dari DB
	DB::table('berita')->where('id',$id)->delete();
	return redirect()->route('beritadaft')->with('message','Berita berhasil dihapus');
    }
}
