<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aimed', function (Blueprint $table) {

            $table->id();

            // RELASI SKU
            $table->foreignId('sku_id')
                ->constrained('skus')
                ->cascadeOnDelete();

            // DATA PRODUKSI
            $table->date('tanggal');
            $table->tinyInteger('shift');
            $table->string('line', 1);
            $table->string('batch')->nullable();

            // QTY (INTEGER — TANPA DECIMAL)
            $table->integer('jumlah_aimed')->default(0);
            $table->integer('jumlah_rilis')->default(0);
            $table->integer('jumlah_reject')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aimed');
    }
};
