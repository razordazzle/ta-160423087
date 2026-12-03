<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FasilitasController extends Controller
{
    public function index():View{
        $fasilitasList=Fasilitas::withCount('destinasi')->orderBy('nama_fasilitas')->get();
        $jumlahSampah=Fasilitas::onlyTrashed()->count();

        return view('admin.fasilitas.index',compact('fasilitasList','jumlahSampah'));
    }

    public function store(Request $request):RedirectResponse{
        Fasilitas::create($this->validasi($request));

        return back()->with('pesan','Fasilitas berhasil ditambahkan.');
    }

    public function update(Request $request,Fasilitas $fasilitas):RedirectResponse{
        $fasilitas->update($this->validasi($request,$fasilitas));

        return back()->with('pesan','Fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilitas):RedirectResponse{
        $fasilitas->delete();

        return back()->with('pesan','Fasilitas dipindahkan ke Sampah dan tidak lagi ditampilkan kepada pengguna.');
    }

    public function sampah():View{
        $fasilitasList=Fasilitas::onlyTrashed()->withCount('destinasi')->orderByDesc('deleted_at')->get();

        return view('admin.fasilitas.sampah',compact('fasilitasList'));
    }

    public function pulihkan(Fasilitas $fasilitas):RedirectResponse{
        $fasilitas->restore();

        return back()->with('pesan','Fasilitas berhasil dipulihkan dan kembali ditampilkan kepada pengguna.');
    }

    /** @return array{nama_fasilitas:string,ikon:string} */
    private function validasi(Request $request,?Fasilitas $fasilitas=null):array{
        return $request->validate([
            'nama_fasilitas'=>['required','string','max:100',Rule::unique('fasilitas','nama_fasilitas')->ignore($fasilitas?->id_fasilitas,'id_fasilitas')],
            'ikon'=>['required',Rule::in(array_keys(Fasilitas::IKON))],
        ],[
            'nama_fasilitas.unique'=>'Nama fasilitas sudah digunakan. Periksa juga halaman Sampah apabila fasilitas tersebut pernah dihapus.',
        ]);
    }
}
