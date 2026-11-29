<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data=['Toilet'=>'toilet','Mushola'=>'mushola','Parkir'=>'parkir','Warung Makan'=>'warung','Area Foto'=>'foto','WiFi'=>'wifi'];
        foreach($data as $nama=>$ikon){
            Fasilitas::create(['nama_fasilitas'=>$nama,'ikon'=>$ikon]);
        }
    }
}
