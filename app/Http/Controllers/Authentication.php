<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class Authentication extends Controller
{
    public function index(){
        return view('auth.login');
    }

    public function login(Request $request){
        $credential = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if(Auth::attempt($credential)){
            $request->session()->regenerate();
            return redirect('/dashboard')->with('success', 'Login berhasil');
        }else{
            return back()->with('error', 'Email dan password salah');
        }
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->flash('succes', 'sampai jumpa kembali');
        return redirect('/');
    }
}
