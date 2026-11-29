<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;

class LoginController extends Controller
{
    public function form(){
        $sebelumnya=url()->previous();
        if(!str_starts_with($sebelumnya,route('login.form')) && !str_starts_with($sebelumnya,route('registrasi.form')))
            session(['auth_asal'=>$sebelumnya]);
        $asal=session('auth_asal',route('home'));

        return view('login',compact('asal'));
    }

    public function store(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $user=User::where('email',$request->email)->first();

        if(!$user||!Hash::check($request->password,$user->password))
            return back()->withErrors(['email'=>'Email atau password salah.'])->withInput();
        
        session(['id_user'=>$user->id_user]);

        if($user->isAdmin()) return redirect()->route('admin.dashboard')->with('pesan','Login berhasil.');

        return redirect()->route('home')->with('pesan','Login berhasil.');
    }

    public function logout(){
        session()->forget('id_user');
        Cookie::queue(Cookie::forget('kode_sesi'));
        return redirect()->route('home')->with('pesan','Logout berhasil.');
    }
}
