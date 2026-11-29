<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fasilitas', function (Blueprint $table) {
            $table->string('ikon', 30)->default('umum')->after('nama_fasilitas');
        });

        // Fasilitas lama diberi ikon yang sama dengan tampilan sebelumnya
        $kataKunci = ['toilet' => 'toilet', 'mushola' => 'mushola', 'parkir' => 'parkir', 'warung' => 'warung', 'foto' => 'foto', 'wifi' => 'wifi'];
        foreach ($kataKunci as $kata => $ikon) {
            DB::table('fasilitas')->whereRaw('LOWER(nama_fasilitas) LIKE ?', ['%' . $kata . '%'])->update(['ikon' => $ikon]);
        }
    }

    public function down(): void
    {
        Schema::table('fasilitas', function (Blueprint $table) {
            $table->dropColumn('ikon');
        });
    }
};
