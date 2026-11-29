<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destinasi;
use App\Models\Kategori;

class DestinasiController extends Controller
{
    public function index(Request $request){
        $query=Destinasi::aktif();

        if($request->filled('kategori')){
            $query->whereHas('kategori',function ($q) use ($request){
                $q->where('kategori.id_kategori',$request->kategori);
            });
        }

        if($request->filled('q')) $query->where('nama','like','%'.$request->q.'%');

        $destinasiList=$query->get();
        $kategoriList=Kategori::all();

        return view('destinasi.index',compact('destinasiList','kategoriList'));
    }

    public function show(Destinasi $destinasi){
        abort_unless($destinasi->aktif,404);

        $sebelumnya=url()->previous();
        if($sebelumnya !== url()->current() && !str_starts_with($sebelumnya,route('wishlist.index')))
            session(['detail_asal'=>$sebelumnya]);
        $asal=session('detail_asal',route('destinasi.index'));

        $sudahWishlist=\App\Models\User::find(session('id_user'))->wishlist->contains($destinasi->id_destinasi);

        return view('destinasi.show',compact('destinasi','asal','sudahWishlist'));
    }
}
