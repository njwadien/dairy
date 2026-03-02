<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prep_checks', function (Blueprint $table) {
            $table->id();

            $table->date('tanggal');
            $table->integer('shift');

            $table->foreignId('sku_id')->constrained()->cascadeOnDelete();
            $table->foreignId('operator_id')->constrained()->cascadeOnDelete();
            $table->foreignId('at_id')->nullable()->constrained('at')->nullOnDelete();

            // LEFT SIDE
            $table->boolean('leaks')->default(false);
            $table->boolean('machine')->default(false);
            $table->boolean('pipes')->default(false);
            $table->boolean('tank')->default(false);
            $table->boolean('tank_outlet_union')->default(false);
            $table->boolean('tank_safety_valve')->default(false);
            $table->boolean('steam_safety_valve')->default(false);

            // RIGHT SIDE
            $table->boolean('working_area')->default(false);
            $table->boolean('tpop')->default(false);
            $table->boolean('cip_return_valve')->default(false);
            $table->boolean('operation_air')->default(false);
            $table->boolean('steam_pressure')->default(false);
            $table->boolean('water_supply')->default(false);
            $table->boolean('cooling_water')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prep_checks');
    }
};
