<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FasilitasController extends Controller
{
    public function index(){
        $fasilitasList=Fasilitas::withCount('destinasi')->orderBy('nama_fasilitas')->get();
        return view('admin.fasilitas',compact('fasilitasList'));
    }

    public function store(Request $request){
        $data=$request->validate([
            'nama_fasilitas'=>'required|string|max:100|unique:fasilitas,nama_fasilitas',
            'ikon'=>['required',Rule::in(array_keys(Fasilitas::IKON))],
        ]);
        Fasilitas::create($data);
        return back()->with('pesan','Fasilitas berhasil ditambahkan.');
    }

    public function update(Request $request,Fasilitas $fasilitas){
        $data=$request->validate([
            'nama_fasilitas'=>['required','string','max:100',Rule::unique('fasilitas','nama_fasilitas')->ignore($fasilitas->id_fasilitas,'id_fasilitas')],
            'ikon'=>['required',Rule::in(array_keys(Fasilitas::IKON))],
        ]);
        $fasilitas->update($data);
        return back()->with('pesan','Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas){
        if($fasilitas->pencarian()->exists())
            return back()->withErrors(['hapus'=>'Fasilitas sudah dipilih pada riwayat pencarian pengguna sehingga tidak dapat dihapus.']);

        $fasilitas->destinasi()->detach();
        $fasilitas->delete();
        return back()->with('pesan','Fasilitas berhasil dihapus.');
    }
}
