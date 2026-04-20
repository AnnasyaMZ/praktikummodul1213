<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteController extends Controller
{
    public function login()
    {
        if (Auth::check()) return redirect('/product');
        return view('login');
    }

    public function auth(Request $req)
    {
        if (Auth::attempt(['email' => $req->em, 'password' => $req->pwd])) {
            // Jika ada nilai lain selain email dan password yang ingin
            // disimpan di session, gunakan session disini
            return redirect('/product');
        }

        return redirect('/login')->with('msg', 'Email / password salah');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}