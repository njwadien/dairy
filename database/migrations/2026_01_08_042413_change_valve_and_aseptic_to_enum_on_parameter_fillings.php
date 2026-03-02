<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('parameter_fillings', function (Blueprint $table) {


            DB::statement("
                ALTER TABLE parameter_fillings 
                MODIFY cek_kebocoran_valve ENUM('OK','NOT OK') NULL
            ");

            DB::statement("
                ALTER TABLE parameter_fillings 
                MODIFY cek_area_aseptic_chamber ENUM('OK','NOT OK') NULL
            ");
        });
    }

    public function down(): void
    {
        Schema::table('parameter_fillings', function (Blueprint $table) {

            
            DB::statement("
                ALTER TABLE parameter_fillings 
                MODIFY cek_kebocoran_valve BOOLEAN NULL
            ");

            DB::statement("
                ALTER TABLE parameter_fillings 
                MODIFY cek_area_aseptic_chamber BOOLEAN NULL
            ");
        });
    }
};
