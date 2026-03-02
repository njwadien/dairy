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
        Schema::create('fg', function (Blueprint $table) {
            $table->id();

            // HEADER
            $table->date('tanggal_produksi');
            $table->string('shift');
            $table->string('no_dokumen')->nullable();

            // GRID
            $table->string('line');      // A–F
            $table->integer('no_urut');  // 1–14
            $table->integer('no_palet')->nullable();

            $table->time('jam_awal_palet')->nullable();
            $table->time('jam_akhir_palet')->nullable();
            $table->integer('qty')->nullable();
            $table->string('kode_batch')->nullable();
            $table->string('tempat_penyimpanan')->nullable();

            // STATUS
            $table->enum('status', ['draft','fixed'])->default('draft');

            // SIGNATURE
            $table->longText('operator_produksi_signature')->nullable();
            $table->longText('petugas_gudang_signature')->nullable();
            $table->longText('shift_leader_signature')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fg');
    }
};
