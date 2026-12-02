<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinasi',function(Blueprint $table){
            $table->softDeletes();
        });

        // destinasi yang sebelumnya nonaktif dipindahkan ke sampah
        DB::table('destinasi')->where('aktif',false)->update(['deleted_at'=>now()]);

        Schema::table('destinasi',function(Blueprint $table){
            $table->dropColumn('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('destinasi',function(Blueprint $table){
            $table->boolean('aktif')->default(true);
        });

        DB::table('destinasi')->whereNotNull('deleted_at')->update(['aktif'=>false]);

        Schema::table('destinasi',function(Blueprint $table){
            $table->dropSoftDeletes();
        });
    }
};
