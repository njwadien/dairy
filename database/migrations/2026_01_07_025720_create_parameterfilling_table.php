<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('parameterfilling', function (Blueprint $table) {
            $table->id();


            $table->string('kode_gabung')->index();
            $table->string('kode_gabung2')->index();
            $table->timestamp('timestamp');
            $table->string('operator');
            $table->date('tanggal');
            $table->string('shift', 5);
            $table->string('sku');
            $table->string('line');
            $table->integer('check_ke');
            $table->time('jam_check');
            $table->boolean('cek_kebocoran_valve')->nullable();
            $table->decimal('temperature_ls', 5, 2)->nullable();
            $table->decimal('temperature_sa', 5, 2)->nullable();
            $table->decimal('aseptic_chamber', 5, 2)->nullable();
            $table->decimal('air_knife', 5, 2)->nullable();
            $table->decimal('steam_barrier', 5, 2)->nullable();
            $table->decimal('peroxide_bath', 5, 2)->nullable();
            $table->decimal('peroxide_tank', 5, 2)->nullable();
            $table->decimal('temp_pack_top', 5, 2)->nullable();
            $table->decimal('temp_pack_bottom', 5, 2)->nullable();
            $table->decimal('air_superheater', 5, 2)->nullable();
            $table->decimal('conc_peroxide', 5, 2)->nullable();
            $table->decimal('cooling_jaw_r', 5, 2)->nullable();
            $table->decimal('cooling_jaw_l', 5, 2)->nullable();
            $table->decimal('ls_pressure', 5, 2)->nullable();
            $table->decimal('jaws_pressure', 5, 2)->nullable();
            $table->decimal('cutting_pressure', 5, 2)->nullable();
            $table->decimal('vol_pack_kiri', 5, 2)->nullable();
            $table->decimal('vol_pack_kanan', 5, 2)->nullable();
            $table->decimal('vol_rata_rata', 5, 2)->nullable();
            $table->boolean('cek_area_aseptic_chamber')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parameterfilling');
    }
};
