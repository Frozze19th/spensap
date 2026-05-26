<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }else{
            return view('login');
        }
    }

    public function loginproc(Request $request)
    {
        $data = [
            'username' => $request->input('username'),
            'password' => $request->input('password'),
        ];

        if (Auth::Attempt($data)) {
            return redirect()->route('home');
        }else{
            Session::flash('error', 'Username atau Password Salah');
            return redirect()->route('login');
        }
    }

    public function logoutproc()
    {
        Auth::logout();
        return redirect()->route('home');
    }
}
