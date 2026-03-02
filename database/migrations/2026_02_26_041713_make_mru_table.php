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
        Schema::create('mru', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('supplier')->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('temp_fm');
            $table->time('jam_mulai');
            $table->time('jam_beres');
            $table->decimal('temp_t011');
            $table->time('total_minute');
            $table->decimal('vol_liter');
            $table->decimal('vol_kilo');
            $table->enum('destination_tank', ['T01', 'T02']);
            $table->foreignId('operator_id')->constrained('operators')->cascadeOnDelete();
            $table->foreignId('tl_id')->constrained('team_leader')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mru');
    }
};
