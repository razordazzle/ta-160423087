<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('kriteria', function (Blueprint $table) {
            $table->float('bobot_default')->nullable();
        });

        foreach(DB::table('bobot_default')->get() as $baris){
            DB::table('kriteria')->where('id_kriteria',$baris->id_kriteria)->update(['bobot_default'=>$baris->nilai_bobot]);
        }

        Schema::table('kriteria',function(Blueprint $table){
            $table->float('bobot_default')->nullable(false)->change();
        });

        Schema::dropIfExists('bobot_default');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kriteria', function (Blueprint $table) {
            Schema::create('bobot_default',function(Blueprint $table){
                $table->unsignedBigInteger('id_kriteria')->primary();
                $table->float('nilai_bobot');
                $table->foreign('id_kriteria')->references('id_kriteria')->on('kriteria');
            });

            foreach(DB::table('kriteria')->get(['id_kriteria','bobot_default']) as $baris){
                DB::table('bobot_default')->insert(['id_kriteria'=>$baris->id_kriteria,'nilai_bobot'=>$baris->bobot_default]);
            }

            Schema::table('kriteria',function(Blueprint $table){
                $table->dropColumn('bobot_default');
            });
        });
    }
};
