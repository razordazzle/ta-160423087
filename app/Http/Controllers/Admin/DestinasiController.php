<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destinasi;
use App\Models\Fasilitas;
use App\Models\Kategori;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DestinasiController extends Controller
{
    public function index(Request $request):View{
        $query=Destinasi::with('kategori')->orderBy('nama');
        if($request->filled('q')) $query->where('nama','like','%'.$request->q.'%');
        $destinasiList=$query->get();
        $jumlahSampah=Destinasi::onlyTrashed()->count();

        return view('admin.destinasi.index',compact('destinasiList','jumlahSampah'));
    }

    public function create():View{
        return $this->form(new Destinasi());
    }

    public function store(Request $request):RedirectResponse{
        $data=$this->validasi($request);
        $data['gambar']=$this->simpanGambar($request);

        $destinasi=Destinasi::create($data);
        $this->simpanRelasi($destinasi,$request);

        return redirect()->route('admin.destinasi.index')->with('pesan','Destinasi berhasil ditambahkan.');
    }

    public function edit(Destinasi $destinasi):View{
        return $this->form($destinasi);
    }

    public function update(Request $request,Destinasi $destinasi):RedirectResponse{
        $data=$this->validasi($request,$destinasi);

        if($request->hasFile('gambar')){
            $this->hapusGambar($destinasi->gambar);
            $data['gambar']=$this->simpanGambar($request);
        }

        $destinasi->update($data);
        $this->simpanRelasi($destinasi,$request);

        return redirect()->route('admin.destinasi.index')->with('pesan','Destinasi berhasil diperbarui.');
    }

    public function destroy(Destinasi $destinasi):RedirectResponse{
        $destinasi->delete();

        return redirect()->route('admin.destinasi.index')->with('pesan','Destinasi dipindahkan ke Sampah dan tidak lagi ditampilkan kepada pengguna.');
    }

    public function sampah():View{
        $destinasiList=Destinasi::onlyTrashed()->with('kategori')->orderByDesc('deleted_at')->get();

        return view('admin.destinasi.sampah',compact('destinasiList'));
    }

    public function pulihkan(Destinasi $destinasi):RedirectResponse{
        $destinasi->restore();

        return back()->with('pesan','Destinasi berhasil dipulihkan dan kembali ditampilkan kepada pengguna.');
    }

    private function form(Destinasi $destinasi):View{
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
            'fasilitas.*'=>['integer',Rule::exists('fasilitas','id_fasilitas')->withoutTrashed()],
        ],[
            'latitude.between'=>'Latitude harus berada di wilayah Bali (-8,9 sampai -8,05).',
            'longitude.between'=>'Longitude harus berada di wilayah Bali (114,4 sampai 115,75).',
            'kategori.required'=>'Pilih minimal satu kategori.',
            'nama.unique'=>'Nama destinasi sudah digunakan. Periksa juga halaman Sampah apabila destinasi tersebut pernah dihapus.',
        ]);

        unset($data['gambar'],$data['kategori'],$data['fasilitas']);
        return $data;
    }

    // Fasilitas yang berada di Sampah tidak tampil pada form, sehingga relasinya dipertahankan agar kembali muncul saat dipulihkan
    private function simpanRelasi(Destinasi $destinasi,Request $request):void{
        $idFasilitasDiSampah=$destinasi->wasRecentlyCreated ? [] : $destinasi->fasilitas()->onlyTrashed()->pluck('fasilitas.id_fasilitas')->all();

        $destinasi->kategori()->sync($request->array('kategori'));
        $destinasi->fasilitas()->sync([...$request->array('fasilitas'),...$idFasilitasDiSampah]);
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
