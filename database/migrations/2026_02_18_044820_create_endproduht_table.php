<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('endproduht', function (Blueprint $table) {

            $table->id();

            $table->date('tanggal');
            $table->integer('shift');

            $table->foreignId('sku_id')->constrained()->cascadeOnDelete();
            $table->foreignId('operator_id')->constrained()->cascadeOnDelete();

            // ===== CIP =====
            $table->time('start_cip')->nullable();
            $table->time('finish_cip')->nullable();

            // ===== CLEANING CHECK =====
            $table->boolean('ta_flex')->default(false);
            $table->boolean('tpop')->default(false);
            $table->boolean('homogenizer')->default(false);
            $table->boolean('balance_tank')->default(false);
            $table->boolean('floor')->default(false);
            $table->boolean('modul')->default(false); // ← INI YANG TADI KURANG

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('endproduht');
    }
};
