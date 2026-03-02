<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void

    {
        Schema::create('standar', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parameter_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->char('line', 1); // A–F

            $table->enum('standard_type', ['range', 'fixed']);

            $table->decimal('min_value', 8, 2)->nullable();
            $table->decimal('max_value', 8, 2)->nullable();
            $table->string('fixed_value')->nullable();

            $table->timestamps();

            $table->unique(['parameter_id', 'line']);
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standar');
    }
};
