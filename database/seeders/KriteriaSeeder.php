<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data=[
            ['nama_kriteria'=>'harga','jenis'=>'cost','bobot_default'=>0.1965],
            ['nama_kriteria'=>'jarak','jenis'=>'cost','bobot_default'=>0.1991],
            ['nama_kriteria'=>'rating','jenis'=>'benefit','bobot_default'=>0.2123],
            ['nama_kriteria'=>'fasilitas','jenis'=>'benefit','bobot_default'=>0.2070],
            ['nama_kriteria'=>'popularitas','jenis'=>'benefit','bobot_default'=>0.1851],
        ];
        
        foreach($data as $item){Kriteria::create($item);}
    }
}
