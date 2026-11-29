<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BobotDefault;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class BobotDefaultController extends Controller
{
    public function edit(){
        $kriteriaList=Kriteria::orderBy('id_kriteria')->get();
        $bobot=BobotDefault::pluck('nilai_bobot','id_kriteria');
        return view('admin.bobot',compact('kriteriaList','bobot'));
    }

    public function update(Request $request){
        $idKriteria=Kriteria::pluck('id_kriteria');

        $request->validate([
            'bobot'=>'required|array|size:'.$idKriteria->count(),
            'bobot.*'=>'required|numeric|gt:0|lt:1',
        ]);

        $bobotInput=collect($request->bobot)->only($idKriteria->all());
        if($bobotInput->count()!==$idKriteria->count())
            return back()->withErrors(['bobot'=>'Bobot setiap kriteria harus diisi.'])->withInput();

        $total=$bobotInput->sum();
        if(abs($total-1)>0.0001)
            return back()->withErrors(['bobot'=>'Jumlah seluruh bobot harus 1 (saat ini '.number_format($total,4,',','.').').'])->withInput();

        foreach($bobotInput as $id=>$nilai)
            BobotDefault::updateOrCreate(['id_kriteria'=>$id],['nilai_bobot'=>$nilai]);

        return back()->with('pesan','Bobot default berhasil diperbarui.');
    }
}
