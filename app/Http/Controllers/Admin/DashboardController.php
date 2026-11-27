<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use App\Models\Fasilitas;
use App\Models\Kategori;
use App\Models\Pencarian;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(){
        $ringkasan=[
            'destinasiAktif'=>Destinasi::aktif()->count(),
            'destinasiNonaktif'=>Destinasi::where('aktif',false)->count(),
            'kategori'=>Kategori::count(),
            'fasilitas'=>Fasilitas::count(),
            'penggunaTerdaftar'=>User::whereNotNull('email')->where('peran','pengguna')->count(),
            'pencarian'=>Pencarian::whereHas('hasilRekomendasi')->count(),
        ];

        return view('admin.dashboard',compact('ringkasan'));
    }
}
