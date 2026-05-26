<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class StaffController extends Controller
{
    //Memperlihatkan daftar staff
    public function showstaff(){
        //Memanggil data kepsek
        $kepala = DB::table('staff')->where('status','Kepala Sekolah')->orderby('nama', 'desc')->get();
        //Memanggil data wakasek
        $wakil=DB::table('staff')->where('status','LIKE','%Wakasek%')->orWhere('status','LIKE','%wakil%')->orWhere('status','LIKE','%waka%')->orderby('nama', 'desc')->get();
        //memanggil data guru
        $guru=DB::table('staff')->where('status','LIKE','%guru%')->orWhere('status','LIKE','%urursan%')->orWhere('status','LIKE','%wali%')->orderby('nama', 'desc')->get();
        //memanggil data staff
        $staff=DB::table('staff')->where('status','LIKE','%tenaga%')->orWhere('status','LIKE','%penjaga%')->orWhere('status','LIKE','%petugas%')->orderBy('nama', 'desc')->get();
        return view('staff/daftarstaff', ['kepala'=>$kepala,'wakil'=>$wakil,'guru'=>$guru,'staff'=>$staff]);
    }
    //Memperlihatkan detail staff yang dipilih
    public function detailstaff($id){
        $staff=DB::table('staff')->where('id_staff',$id)->get();
	    return view('staff/detailstaff',['staff' => $staff]);
    }
    //Halaman untuk mengisi staff
    public function tambahstaff(Request $staffs) {
        //Validasi
        $staffs->validate([
            'gambar'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nama' =>'required',
            'nip'=>'unique:staff,nip',
            'nuptk'=>'unique:staff,nuptk',
            'kelamin'=>'required|in:laki-laki,perempuan',
            'tempat'=>'required',
            'ttl'=>'required|date',
            'jabatan'=>'required',
            'status'=>'required',
            'alamat'=>'required',
        ], [
            'gambar.mimes'=>'Fotmat Foto salah',
            'nama.required'=>'Nama harus diisi',
            'nip.unique'=>'NIP sudah ada',
            'nuptk.unique'=>'NUPTK sudah ada',
            'kelamin.required'=>'Jenis kelamin harus ada',
            'kelamin.in'=>'Jenis kelamin harus Laki-laki atau Perempuan',
            'tempat.required'=>'Tempat kelahiran harus diisi',
            'ttl.required'=>'Tanggal lahir harus diisi',
            'ttl.date'=>'Tanggal harus berisi tanggal',
            'jabatan.required'=>'Jabatan harus diisi',
            'status.required'=>'Status harus diisi',
            'alamat.required'=>'Alamat harus diisi'
        ]);
        //memasukkan gambar
        if(isset($staffs->gambar)){
            //Menamai dan membuat file gambar
            $gambar=time().'G.'.$staffs->gambar->extension();
            $staffs->gambar->move(public_path('staff'),$gambar);
        }
        else{
            $gambar=Null;
        }
        // insert DB
        DB::table('staff')->insert([
            'gambar'=>$gambar,
            'nama'=>$staffs->nama,
            'nip'=>$staffs->nip,
            'nuptk'=>$staffs->nuptk,
            'kelamin'=>$staffs->kelamin,
            'tempat'=>$staffs->tempat,
            'ttl'=>$staffs->ttl,
            'jabatan'=>$staffs->jabatan,
            'status'=>$staffs->status,
            'alamat'=>$staffs->alamat
        ]);
        return redirect()->action([StaffController::class,'showstaff'])->with('message','Data staff berhasil ditambahkan');
    }

    //Buka halaman update staff yang dipilih
    public function ubahstaff($id)
    {
	$staff = DB::table('staff')->where('id_staff',$id)->get();
	return view('staff/updatestaff',['staff' => $staff]);
    }

    //UPDATE Staff
    public function updatestaff(Request $staff)
    {
    //Validasi data
        $staff->validate([
            'nama' => 'required',
            'nip'=>'unique:staff,nip,'.$staff->id_staff.',id_staff',
            'nuptk'=>'unique:staff,nuptk,'.$staff->id_staff.',id_staff',
            'kelamin' => 'required|in:laki-laki,perempuan',
            'tempat' => 'required',
            'ttl' => 'required|date',
            'jabatan' => 'required',
            'status' => 'required',
            'alamat' => 'required',
        ], [
            'nama.required'=>'Nama harus diisi',
            'nip.unique'=>'NIP sudah ada',
            'nuptk.unique'=>'NUPTK sudah ada',
            'kelamin.required'=>'Jenis kelamin harus ada',
            'kelamin.in'=>'Jenis kelamin harus Laki-laki atau Perempuan',
            'tempat.required'=>'Tempat kelahiran harus diisi',
            'ttl.required'=>'Tanggal lahir harus diisi',
            'ttl.date'=>'Tanggal harus berisi tanggal',
            'jabatan.required'=>'Jabatan harus diisi',
            'status.required'=>'Status harus diisi',
            'alamat.required'=>'Alamat harus diisi'
        ]);
    //Update DB
	    DB::table('staff')->where('id_staff',$staff->id_staff)->update([
            'nama'=>$staff->nama,
            'nip'=>$staff->nip,
            'nuptk'=>$staff->nuptk,
            'kelamin'=>$staff->kelamin,
            'tempat'=>$staff->tempat,
            'ttl'=>$staff->ttl,
            'jabatan'=>$staff->jabatan,
            'status'=>$staff->status,
            'alamat'=>$staff->alamat
	    ]);
         return redirect()->action([StaffController::class,'showstaff'])->with('message','Data staff berhasil diubah');
    } 
    //Update gambar staff
    public function updatestaffgmbr(Request $staffs)
    {
    //Validasi data
        $staffs->validate([
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ], [
            'gambar.required'=>'Mengganti gambar tidak boleh dengan gambar kosong.',
            'gambar.mimes'=>'Format file gambar harus jpeg,png,jpg,gif,svg.'
        ]);
        //update gambar jika ada gambarsebelumnya
        if(isset($staffs->gambar)){
            $file = staff::findorFail($staffs->id_staff);
            $path = (public_path('staff/'.$file->gambar));
            unlink($path);
            $gambar=time().'G.'.$staffs->gambar->extension();
            $staffs->gambar->move(public_path('staff'),$gambar);
        }
        //memasukkan gambar jika gambar tidak ada sebelumnya
        else{
            $gambar=time().'G.'.$staffs->gambar->extension();
            $staffs->gambar->move(public_path('staff'),$gambar);
        }
    //Update DB
	    DB::table('staff')->where('id_staff',$staffs->id_staff)->update([
            'gambar'=>$gambar
	    ]);
    //Kembali ke daftar staff
         return redirect()->action([StaffController::class,'showstaff'])->with('message','Foto staff berhasil diubah');
    }

    //Jika tombol hapus dipencet
    public function hapusstaff($id)
    {
    $file = staff::findorFail($id);
    //memanggil gambar
    if(isset($file->gambar)){
    $path = (public_path('staff/'.$file->gambar));
    //menghapus file
    unlink($path);
    }
    //menghapus record dari DB
	DB::table('staff')->where('id_staff',$id)->delete();
    return redirect()->action([StaffController::class,'showstaff'])->with('message','Data staff berhasil dihapus');
    }
}
