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
        Schema::create('thermise', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('start_steril');
            $table->time('start_production');
            $table->time('stop_production');
            $table->foreignId('supplier_id')->constrained('supplier')->cascadeOnDelete();
            $table->enum('destination_tank', ['T031', 'T032']);
            $table->decimal('volume');
            $table->integer('used_in_batch');
            $table->integer('check_ke');
            $table->decimal('inlet_temp');
            $table->decimal('thermising_temp');
            $table->decimal('stabilization');
            $table->decimal('outlet_temp');
            $table->decimal('stream_temp');
            $table->integer('transfer_flow');
            $table->integer('v222');
            $table->integer('v218');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('thermise');
    }
};
