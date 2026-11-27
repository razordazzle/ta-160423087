<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index(){
        $kategoriList=Kategori::withCount('destinasi')->orderBy('nama_kategori')->get();
        return view('admin.kategori',compact('kategoriList'));
    }

    public function store(Request $request){
        $data=$request->validate(['nama_kategori'=>'required|string|max:100|unique:kategori,nama_kategori']);
        Kategori::create($data);
        return back()->with('pesan','Kategori berhasil ditambahkan.');
    }

    public function update(Request $request,Kategori $kategori){
        $data=$request->validate(['nama_kategori'=>['required','string','max:100',Rule::unique('kategori','nama_kategori')->ignore($kategori->id_kategori,'id_kategori')]]);
        $kategori->update($data);
        return back()->with('pesan','Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori){
        $kategori->destinasi()->detach();
        $kategori->delete();
        return back()->with('pesan','Kategori berhasil dihapus.');
    }
}
