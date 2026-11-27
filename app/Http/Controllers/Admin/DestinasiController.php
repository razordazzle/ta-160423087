<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use App\Models\Fasilitas;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DestinasiController extends Controller
{
    public function index(Request $request){
        $query=Destinasi::with('kategori')->orderBy('nama');
        if($request->filled('q')) $query->where('nama','like','%'.$request->q.'%');
        $destinasiList=$query->get();

        return view('admin.destinasi.index',compact('destinasiList'));
    }

    public function create(){
        $destinasi=new Destinasi(['aktif'=>true]);
        return $this->form($destinasi);
    }

    public function store(Request $request){
        $data=$this->validasi($request);
        $data['gambar']=$this->simpanGambar($request);

        $destinasi=Destinasi::create($data);
        $destinasi->kategori()->sync($request->input('kategori',[]));
        $destinasi->fasilitas()->sync($request->input('fasilitas',[]));

        return redirect()->route('admin.destinasi.index')->with('pesan','Destinasi berhasil ditambahkan.');
    }

    public function edit(Destinasi $destinasi){
        return $this->form($destinasi);
    }

    public function update(Request $request,Destinasi $destinasi){
        $data=$this->validasi($request,$destinasi);

        if($request->hasFile('gambar')){
            $this->hapusGambar($destinasi->gambar);
            $data['gambar']=$this->simpanGambar($request);
        }

        $destinasi->update($data);
        $destinasi->kategori()->sync($request->input('kategori',[]));
        $destinasi->fasilitas()->sync($request->input('fasilitas',[]));

        return redirect()->route('admin.destinasi.index')->with('pesan','Destinasi berhasil diperbarui.');
    }

    public function status(Destinasi $destinasi){
        $destinasi->update(['aktif'=>!$destinasi->aktif]);

        if(!$destinasi->aktif){
            $destinasi->wishlistPengguna()->detach();
            return back()->with('pesan','Destinasi dinonaktifkan dan tidak lagi ditampilkan kepada pengguna.');
        }

        return back()->with('pesan','Destinasi diaktifkan kembali.');
    }

    public function destroy(Destinasi $destinasi){
        if($destinasi->hasilRekomendasi()->exists())
            return back()->withErrors(['hapus'=>'Destinasi sudah tercatat pada riwayat rekomendasi pengguna sehingga tidak dapat dihapus. Nonaktifkan destinasi ini sebagai gantinya.']);

        $gambar=$destinasi->gambar;

        DB::transaction(function() use ($destinasi){
            $destinasi->kategori()->detach();
            $destinasi->fasilitas()->detach();
            $destinasi->wishlistPengguna()->detach();
            $destinasi->delete();
        });

        $this->hapusGambar($gambar);

        return redirect()->route('admin.destinasi.index')->with('pesan','Destinasi berhasil dihapus.');
    }

    private function form(Destinasi $destinasi){
        $kategoriList=Kategori::orderBy('nama_kategori')->get();
        $fasilitasList=Fasilitas::orderBy('nama_fasilitas')->get();
        $kategoriTerpilih=old('kategori',$destinasi->exists ? $destinasi->kategori->pluck('id_kategori')->all() : []);
        $fasilitasTerpilih=old('fasilitas',$destinasi->exists ? $destinasi->fasilitas->pluck('id_fasilitas')->all() : []);

        return view('admin.destinasi.form',compact('destinasi','kategoriList','fasilitasList','kategoriTerpilih','fasilitasTerpilih'));
    }

    private function validasi(Request $request,?Destinasi $destinasi=null):array{
        $data=$request->validate([
            'nama'=>['required','string','max:255',Rule::unique('destinasi','nama')->ignore($destinasi?->id_destinasi,'id_destinasi')],
            'harga_tiket'=>'required|integer|min:0',
            'latitude'=>'required|numeric|between:-8.9,-8.05',
            'longitude'=>'required|numeric|between:114.4,115.75',
            'rating'=>'required|numeric|between:0,5',
            'popularitas'=>'required|integer|min:0',
            'deskripsi'=>'required|string',
            'gambar'=>($destinasi ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:2048',
            'kategori'=>'required|array|min:1',
            'kategori.*'=>'integer|exists:kategori,id_kategori',
            'fasilitas'=>'nullable|array',
            'fasilitas.*'=>'integer|exists:fasilitas,id_fasilitas',
        ],[
            'latitude.between'=>'Latitude harus berada di wilayah Bali (-8,9 sampai -8,05).',
            'longitude.between'=>'Longitude harus berada di wilayah Bali (114,4 sampai 115,75).',
            'kategori.required'=>'Pilih minimal satu kategori.',
            'nama.unique'=>'Destinasi dengan nama tersebut sudah ada.',
        ]);

        unset($data['gambar'],$data['kategori'],$data['fasilitas']);
        return $data;
    }

    private function simpanGambar(Request $request):?string{
        if(!$request->hasFile('gambar')) return null;

        $path=$request->file('gambar')->store('destinasi','public');
        return basename($path);
    }

    private function hapusGambar(?string $gambar):void{
        if($gambar) Storage::disk('public')->delete('destinasi/'.$gambar);
    }
}
