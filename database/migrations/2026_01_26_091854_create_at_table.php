<?php

// database/migrations/xxxx_xx_xx_create_ats_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('at', function (Blueprint $table) {
            $table->id();

            $table->string('kode_gabung')->unique();
            $table->string('kode_gabung_2');

            $table->foreignId('operator_id')->constrained()->cascadeOnDelete();
            $table->foreignId('team_leader_id')->constrained('team_leader')->cascadeOnDelete();

            $table->date('tanggal');
            $table->unsignedTinyInteger('shift');

            $table->string('sku');

            $table->unsignedInteger('check_ke');
            $table->time('check_time'); // every 30 min

            $table->string('batch');

            $table->integer('TT101')->nullable();
            $table->integer('TT140')->nullable();
            $table->integer('TT150')->nullable();
            $table->integer('TT160')->nullable();
            $table->integer('LT110')->nullable();
            $table->integer('PT130')->nullable();
            $table->integer('M124')->nullable();
            $table->integer('afm_run')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ats');
    }
};
