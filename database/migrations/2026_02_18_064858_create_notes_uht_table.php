<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes_uht', function (Blueprint $table) {
            $table->id();

            $table->date('tanggal');
            $table->integer('shift')->nullable();

            $table->foreignId('sku_id')->constrained()->cascadeOnDelete();
            $table->foreignId('operator_id')->constrained()->cascadeOnDelete();

            $table->string('line')->nullable();  
            $table->string('problem');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes_uht');
    }
};
