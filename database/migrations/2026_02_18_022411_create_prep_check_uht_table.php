<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prep_check_uht', function (Blueprint $table) {
            $table->id();

            $table->date('tanggal');
            $table->integer('shift');

            $table->foreignId('sku_id')->constrained()->cascadeOnDelete();
            $table->foreignId('operator_id')->constrained()->cascadeOnDelete();

            $table->foreignId('uht_id')
                ->nullable()
                ->constrained('uht')
                ->nullOnDelete();

            // checklist UHT
            $table->boolean('water_supply')->default(false);
            $table->boolean('air_supply')->default(false);
            $table->boolean('steam_supply')->default(false);
            $table->boolean('cooling_water_supply')->default(false);
            $table->boolean('cooling_tower_water_supply')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prep_check_uht');
    }
};

