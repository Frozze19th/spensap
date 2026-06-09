<?php

use App\Http\Controllers\BeritaController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\UserController;
use App\Models\User;
use App\Models\Berita;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [IndexController::class,'index'])->name('home');
//Login
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/loginproc', [LoginController::class, 'loginproc'])->name('loginproses');
Route::get('/logoutproc', [LoginController::class, 'logoutproc'])->name('logoutproses')->middleware('auth');
//User
Route::get('/adduser', function (){
    return view('user/buatuser');
    })->name('tambahuser')->middleware('isAdmin');
Route::post('/adduserproses',[UserController::class,'adduserproses'])->name('tambahuserproc')->middleware('isAdmin');
//Profile
    //Staff
    Route::get('/gurudanstaff',[StaffController::class,'showstaff'])->name('staff');
    Route::get('/staff/{id}',[StaffController::class,'detailstaff'])->name('detailstaff');
    Route::get('/tambahstaff', function (){
        return view('staff/tambahstaff');
    })->name('tambahstaff')->middleware('isAdmin');
    Route::post('/simpanstaff',[StaffController::class,'tambahstaff'])->name('simpanstaff')->middleware('isAdmin');
    Route::get('/editstaff/{id_staff}',[StaffController::class,'ubahstaff'])->name('editstaff')->middleware('isAdmin');
    Route::post('/editstaffproc/{id_staff}',[StaffController::class,'updatestaff'])->name('editstaffproc')->middleware('isAdmin');
    Route::post('/editstaffgmbr/{id_staff}',[StaffController::class,'updatestaffgmbr'])->name('ubahstaffgmbr')->middleware('isAdmin');
    Route::get('/deletestaff/{id}',[StaffController::class,'hapusstaff'])->name('hapusstaff')->middleware('isAdmin');
    //visimisi
    Route::get('/visidanmisi', function () {
        return view('profile/visimisi');
    })->name('vismis');
    //Profilesekolah
    Route::get('/profilesekolah', function () {
        return view('profile/psekolah');
    })->name('sekolah');
    //StrukturOrganisasiSekolah
    Route::get('/struktursekolah', [DocsController::class,'showorgansekolah'])->name('strukturs');
    //MarsSekolah
    Route::get('/marsspensap', function () {
        return view('profile/mars');
    })->name('mars');
//Berita
    //Input atau Membuat berita
    Route::get('/tulisberita', function () {
        return view('berita/buatberita');
    })->name('buatberita')->middleware('isAdmin');
    Route::post('/simpanberita',[BeritaController::class,'tambahberita'])->name('tambahberita')->middleware('isAdmin');
    //Melihat detail berita yang dipilih
    Route::get('/detailberita/{id}',[BeritaController::class,'detailberita'])->name('detailberita');
    //Daftar berita
    Route::get('/daftarberita',[BeritaController::class,'showberita'])->name('beritadaft');
    //Update berita yang dipilih
    Route::get('/editberita/{id}', [BeritaController::class,'ubahberita'])->name('beritaup')->middleware('isAdmin');
    Route::post('/updateberita',[BeritaController::class,'updateberita'])->name('upberita')->middleware('isAdmin');
    //Hapus berita yang dipilih
    Route::get('/deleteberita/{id}',[BeritaController::class,'hapusberita'])->name('hapusberita')->middleware('isAdmin');
   
//Siswa
    //Tata Tertib
    Route::get('/tatatertib', function () {
        return view('siswa/tatatertib');
    })->name('tatib');
    //Tambah Kelas
    Route::get('/tambahkelas',[KelasController::class,'tambahkelas'])->name('tambahkelas')->middleware('isAdmin');
    Route::post('/simpankelas',[KelasController::class,'tambahkelasproc'])->name('simpankelas')->middleware('isAdmin');
    //Ubah atau edit kelas
    Route::get('/editkelas/{id}', [KelasController::class,'editkelas'])->name('kelasup')->middleware('isAdmin');
    Route::post('/updatekelas/{id}',[KelasController::class,'updatekelas'])->name('upkelas')->middleware('isAdmin');
    //Hapus data kelas
    Route::get('/deletekelas/{id}',[KelasController::class,'hapuskelas'])->name('hapuskelas')->middleware('isAdmin');
    //Daftar
    Route::get('/daftarsiswa',[KelasController::class,'showkelas'])->name('daftarsiswa');
     //Halaman Nilai/Rapor
    Route::get('/nilai', function () {
        return view('siswa/nilai');
    })->name('rapor');
    //SPMB
    Route::get('/siswabaru', function () {
        return view('siswa/spmb');
    })->name('siswabaru');
    //OSIS
    Route::get('/osis',[DocsController::class,'showorganosis'])->name('osis');
//Galeri
    //Menampilkan halaman galeri
    Route::get('/foto',[GaleriController::class,'showgal'])->name('galeri');
    //Tambah galeri
    Route::get('/tambahgal', function () {
        return view('gallery/tambahgal');
    })->name('tambahgal')->middleware('isAdmin');
    Route::post('/simpangal',[GaleriController::class,'tambahgal'])->name('simpangal')->middleware('isAdmin');
    //Mengubah data galeri
    Route::get('/editgaleri/{id}', [GaleriController::class,'editgal'])->name('galup')->middleware('isAdmin');
    Route::post('/updategaleri/{id}',[GaleriController::class,'updategal'])->name('upgal')->middleware('isAdmin');
    //Menghapus data galeri
    Route::get('/deletegaleri/{id}',[GaleriController::class,'hapusgal'])->name('hapusgal')->middleware('isAdmin');
//Tentang
    Route::get('/tentang',[DocsController::class,'showttg'])->name('tentang');
//Dokumen
    //Halaman tambah dokumen dan daftar dokumen yang ada
    Route::get('/tambahdocs', [DocsController::class, 'showdocs'])->name('docs');
    //Proses penambahan data dokumen
    Route::post('/simpandocs',[DocsController::class, 'tambahdokumen'])->name('simpandocs');
    //Proses Pengubahan dokumen
    Route::post('/updatedocs/{id}',[DocsController::class,'updatedocs'])->name('updocs');