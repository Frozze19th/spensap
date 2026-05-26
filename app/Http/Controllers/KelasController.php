<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class KelasController extends Controller
{   
    //Memperlihatkan daftar kelas
    public function showkelas(){
        //Memperlihatkan daftar kelas 9
        $ix=DB::table('kelas')->where('kelas','LIKE','%ix%')->orWhere('kelas','LIKE','%9%')->orWhere('kelas','LIKE','%sembilan%')->orderBy('kelas','asc')->get();
        //Memperlihatkan daftar kelas 8
        $viii=DB::table('kelas')->where('kelas','LIKE','viii %')->orWhere('kelas','LIKE','%8%')->orWhere('kelas','LIKE','%delapan%')->orderBy('kelas','asc')->get();
        //Memperlihatkan dafrar kelas 7
        $vii=DB::table('kelas')->where('kelas','LIKE','%vii %')->orWhere('kelas','LIKE','%7%')->orWhere('kelas','LIKE','%tujuh%')->orderBy('kelas','asc')->get();
        return view('siswa/daftarsiswa', ['ix'=>$ix,'viii'=>$viii,'vii'=>$vii]);
    }
    //Memperlihatkan dropdown daftar guru
    public function tambahkelas(){
        $guru=DB::table('staff')->where('status','NOT LIKE','%tenaga%')->orWhere('status','NOT LIKE','%penjaga%')->orWhere('status','NOT LIKE','%petugas%')->orderBy('nama', 'asc')->get();
        return view('siswa/tambahkelas',['guru'=>$guru]);
    }
    //Proses memasukkandata kelas
    public function tambahkelasproc(Request $kelass) {
        //Validasi
        $kelass->validate([
            'kelas'=>'required',
            'id_guru'=>'required|exists:staff,id_staff',
            'jumlah'=>'required|integer',
            'pdf'=>'required|file|mimes:pdf'
        ], [
            'kelas.required'=>'Nama Kelas harus diisi',
            'id_guru.required'=>'Walikelas harus diisi',
            'id_guru.exists'=>'Walikelas tidak terdaftar pada sistem',
            'jumlah.integer'=>'Jumlah siswa harus berupa angka',
            'pdf.mimes'=>'pdf harus berformat: .pdf',
            'pdf.required'=>'pdf daftar siswa harus ada'
        ]);
        //memasukkan file pdf
        if(isset($kelass->pdf)){
            //Menamai dan membuat file
            $file=time().'F.'.$kelass->pdf->extension();
            $kelass->pdf->move(public_path('siswa'),$file);
        }
        else{
            $file=Null;
        }
        // insert DB
        DB::table('kelas')->insert([
            'pdf'=>$file,
            'kelas'=>$kelass->kelas,
            'id_guru'=>$kelass->id_guru,
            'jumlah'=>$kelass->jumlah,
        ]);
        return redirect()->action([KelasController::class,'showkelas'])->with('message','Data kelas berhasil ditambahkan');
    }
    //Menampilkan halaman update Kelas
    public function editkelas($id)
    {
	$kelas=DB::table('kelas')->where('id',$id)->get();
    $guru=DB::table('staff')->where('status','NOT LIKE','%tenaga%')->orWhere('status','NOT LIKE','%penjaga%')->orWhere('status','NOT LIKE','%petugas%')->orderBy('nama', 'asc')->get();
	return view('siswa/updatekelas',['kelas' => $kelas,'guru'=>$guru]);
    }

    //UPDATE Kelas
    public function updatekelas(Request $kelass)
    {
    //Validasi data
        $kelass->validate([
            'kelas'=>'required',
            'id_guru'=>'required|exists:staff,id_staff',
            'jumlah'=>'required|integer',
            'pdf'=>'file|mimes:pdf'
        ], [
            'kelas.required'=>'Nama Kelas harus diisi',
            'id_guru.required'=>'Walikelas harus diisi',
            'id_guru.exists'=>'Walikelas tidak terdaftar pada sistem',
            'jumlah.integer'=>'Jumlah siswa harus berupa angka',
            'pdf.mimes'=>'pdf harus berformat: .pdf'
        ]);
    //Update File
        //Jika file ada/diubah
        if(isset($kelass->pdf)){
            $file = kelas::findorFail($kelass->id);
            $path = (public_path('siswa/'.$file->pdf));
            unlink($path);
            $fileName=time().'F.'.$kelass->pdf->extension();
            $kelass->pdf->move(public_path('siswa'),$fileName);

            DB::table('kelas')->where('id',$kelass->id)->update([
                'pdf'=>$fileName
            ]);
        }
        //Update DB
	    DB::table('kelas')->where('id',$kelass->id)->update([
            'kelas'=>$kelass->kelas,
            'id_guru'=>$kelass->id_guru,
            'jumlah'=>$kelass->jumlah
	    ]);
        return redirect()->action([KelasController::class,'showkelas'])->with('message','Data kelas berhasil diubah');
    }   

    //Hapus Kelas 
    public function hapuskelas($id)
    {
        $file = kelas::findorFail($id);
        //memanggil pdf
        if(isset($file->pdf)){
            $path = (public_path('siswa/'.$file->pdf));
            //menghapus file
            unlink($path);
            }
        //menghapus record dari DB
	    DB::table('kelas')->where('id',$id)->delete();
        return redirect()->action([KelasController::class,'showkelas'])->with('message','Data kelas berhasil dihapus');
    }
}
