<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('uht', function (Blueprint $table) {
            $table->id();

            $table->string('kode_gabung')->unique();
            $table->string('kode_gabung_1');

            $table->date('tanggal');
            $table->tinyInteger('shift');

            $table->foreignId('sku_id')->constrained('skus');
            $table->foreignId('operator_id')->constrained('operators');
            $table->foreignId('team_leader_id')->constrained('team_leaders');

            $table->integer('check_ke');
            $table->boolean('check_30_min')->default(true);

            $table->enum('pwca', ['product', 'water', 'caustic', 'acid', 'rinse','final rinse']);

            $table->string('batch')->nullable();

            $table->time('start')->nullable();
            $table->time('finish')->nullable();

            // ===== PARAMETER =====
            $table->decimal('ti02', 6, 2)->nullable();
            $table->decimal('ti03', 6, 2)->nullable();
            $table->decimal('tt10', 6, 2)->nullable();
            $table->decimal('press_homo', 6, 2)->nullable();
            $table->decimal('flow', 6, 2)->nullable();
            $table->decimal('tc44', 6, 2)->nullable();
            $table->decimal('hc', 6, 2)->nullable();
            $table->decimal('tsl42', 6, 2)->nullable();
            $table->decimal('f0', 6, 2)->nullable();
            $table->decimal('ti06', 6, 2)->nullable();
            $table->decimal('ti08', 6, 2)->nullable();
            $table->decimal('delta_t', 6, 2)->nullable();
            $table->decimal('ps44', 6, 2)->nullable();
            $table->decimal('ps66', 6, 2)->nullable();

            // ===== CIP =====
            $table->time('start_cip')->nullable();
            $table->time('finish_cip')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uht');
    }
};
