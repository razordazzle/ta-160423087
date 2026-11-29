<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table='user';
    protected $primaryKey='id_user';
    public $timestamps=false;
    
    protected $fillable=['kode_sesi','email','password','peran','waktu_dibuat'];

    public function isAdmin():bool{
        return $this->peran==='admin';
    }

    public function wishlist(){
        return $this->belongsToMany(Destinasi::class,'wishlist','id_user','id_destinasi');
    }
}
