<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historicals', function (Blueprint $table) {

            $table->id();
            $table->string('kode_gabung2')->nullable()->index();
            $table->date('tanggal');
            $table->string('week', 5)->nullable();
            $table->string('lbn')->nullable();
            $table->foreignId('sku_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->string('paper')->nullable();
            $table->string('shift', 1)->nullable();
            $table->string('line', 1)->nullable();
            $table->string('batch')->nullable();
            $table->string('batch_formula')->nullable();
            $table->foreignId('team_leader_id')
                ->nullable()
                ->constrained('team_leader')
                ->nullOnDelete();
            $table->time('start')->nullable();
            $table->time('finish')->nullable();
            $table->time('time')->nullable();
            $table->integer('minute')->nullable();
            $table->string('mesin')->nullable();
            $table->string('loss_group')->nullable();
            $table->string('area')->nullable();
            $table->string('event')->nullable();
            $table->string('komponen')->nullable();
            $table->text('alarm_problem')->nullable();
            $table->text('action')->nullable();
            $table->foreignId('operator_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
            $table->decimal('waste_isi', 10, 2)->nullable();
            $table->decimal('waste_kosong', 10, 2)->nullable();
            $table->string('bulan', 10)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historicals');
    }
};
