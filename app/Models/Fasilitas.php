<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fasilitas extends Model
{
    protected $table='fasilitas';
    protected $primaryKey='id_fasilitas';
    public $timestamps=false;
    
    protected $fillable=['nama_fasilitas','ikon'];

    public const IKON=[
        'umum'=>'Umum',
        'toilet'=>'Toilet',
        'mushola'=>'Mushola',
        'parkir'=>'Parkir',
        'warung'=>'Warung',
        'restoran'=>'Restoran',
        'foto'=>'Area foto',
        'wifi'=>'WiFi',
        'toko'=>'Toko suvenir',
        'p3k'=>'P3K',
        'aksesibilitas'=>'Aksesibilitas',
        'loker'=>'Loker',
    ];

    // Kata kunci untuk menyarankan ikon saat admin mengetik nama fasilitas baru
    public const KATA_KUNCI_IKON=[
        'toilet'=>['toilet','wc','kamar kecil','kamar mandi','restroom'],
        'mushola'=>['mushola','musala','musholla','tempat ibadah','tempat sholat','masjid'],
        'parkir'=>['parkir','parking'],
        'warung'=>['warung','kafe','cafe','kedai','kantin','minuman'],
        'restoran'=>['restoran','restaurant','rumah makan','tempat makan'],
        'foto'=>['foto','selfie','spot','photo'],
        'wifi'=>['wifi','wi-fi','internet'],
        'toko'=>['toko','suvenir','souvenir','oleh-oleh','oleh oleh','belanja'],
        'p3k'=>['p3k','kesehatan','klinik','pertolongan','medis'],
        'aksesibilitas'=>['aksesibilitas','kursi roda','disabilitas','difabel','ramp'],
        'loker'=>['loker','penitipan','locker'],
    ];

    public function destinasi(){
        return $this->belongsToMany(Destinasi::class,'destinasi_fasilitas','id_fasilitas','id_destinasi');
    }

    public function pencarian(){
        return $this->belongsToMany(Pencarian::class,'pencarian_fasilitas','id_fasilitas','id_pencarian');
    }
}
