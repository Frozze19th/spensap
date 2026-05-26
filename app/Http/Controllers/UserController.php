<?php

namespace App\Http\Controllers;

use App\Models\user;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function adduserproses(Request $user)
    {
        //Validasi
        $user->validate([
            'nama' => 'required',
            'username'=>'required|unique:user,username|max:50',
            'password' => 'required|max:12',
            'password1' => 'required|same:password|max:12',
        ],[
            'nama.required'=>'Nama user harus diisi',
            'username.required'=>'Username harus diisi',
            'username.unique'=>'Username tidak boleh sama dengan username yang sudah ada',
            'username.max'=>'Username tidak boleh lebih dari :max',
            'password.required'=>'Password tidak boleh kosong',
            'password.max'=>'Password tidak boleh lebih dari :max',
            'password1.required'=>'Password harus diulangi',
            'password1.max'=>'Password tidak boleh lebih dari :max',
            'password1.same'=>'Passowrd yang diulangi salah'
        ]);
        // insert DB
        DB::table('user')->insert([
            'id'=>$user->id,
            'nama'=>$user->nama,
            'username'=>$user->username,
            'password'=>bcrypt($user->password),
        ]);
        return redirect()->route('home')->with('message','User berhasil ditambahkan');
    }
    
}
