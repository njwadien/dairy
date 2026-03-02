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
        Schema::create('batch', function (Blueprint $table) {
            $table->id();
            $table->string('kode_gabung')->unique();
            $table->string('kode_gabung2');
            $table->timestamp('timestamp')->useCurrent();
            $table->date('tanggal');
            $table->string('shift', 1);
            $table->string('line', 1);
            $table->integer('check_ke');
            $table->foreignId('sku_id')->constrained()->cascadeOnDelete();
            $table->foreignId('operator_id')->constrained()->cascadeOnDelete();
            $table->string('batch');
            $table->string('batch_formula', 10);
            $table->time('start_batch')->nullable();
            $table->time('finish_batch')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch');
    }
};
