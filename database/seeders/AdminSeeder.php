<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void {
        $email=env('ADMIN_EMAIL','admin@singgah.id');
        $password=env('ADMIN_PASSWORD');

        if(!$password){
            $this->command?->warn('ADMIN_PASSWORD belum diisi pada .env, akun admin tidak dibuat.');
            return;
        }

        User::updateOrCreate(
            ['email'=>$email],
            ['kode_sesi'=>(string)Str::uuid(),'password'=>Hash::make($password),'peran'=>'admin']
        );
    }
}
