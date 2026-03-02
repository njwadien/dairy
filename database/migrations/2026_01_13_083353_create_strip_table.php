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
        Schema::create('strip', function (Blueprint $table) {
            $table->id();
            $table->string('kode_gabung')->unique();
            $table->string('kode_gabung2');
            $table->timestamp('timestamp')->useCurrent();
            $table->foreignId('operator_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('shift', 1);
            $table->foreignId('sku_id')->constrained()->cascadeOnDelete();
            $table->string('line', 1);
            $table->string('nama_strip');
            $table->integer('splicing_ke');
            $table->time('jam_splicing')->nullable();
            $table->string('no_order');
            $table->string(column: 'no_reel');
            $table->integer('counter_pack');
            $table->enum('keterangan', ['New', 'Ex']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('strip');
    }
};
