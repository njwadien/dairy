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
        Schema::create('runhour', function (Blueprint $table) {
            $table->id();
            $table->string('kode_gabung')->unique();
            $table->string('kode_gabung2');
            $table->timestamp('timestamp')->useCurrent();
            $table->foreignId('operator_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('shift', 1);
            $table->foreignId('sku_id')->constrained()->cascadeOnDelete();
            $table->string('line', 1);
            $table->integer('hour_start');
            $table->integer('hour_stop');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('runhour');
    }
};
