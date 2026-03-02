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
        Schema::create('standar_parameter_thermise', function (Blueprint $table) {
            $table->id();
            $table->string('key');
            $table->string('label');
            $table->string('unit');
            $table->string('standar_type');
            $table->decimal('min_value');
            $table->decimal('max_value');
            $table->date('berlaku');
            $table->string('acuan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standar_parameter_thermise');
    }
};
