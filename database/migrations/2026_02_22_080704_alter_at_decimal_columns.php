<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('at', function (Blueprint $table) {

            $table->decimal('tt101', 10, 2)->nullable()->change();
            $table->decimal('tt140', 10, 2)->nullable()->change();
            $table->decimal('tt150', 10, 2)->nullable()->change();
            $table->decimal('tt160', 10, 2)->nullable()->change();
            $table->decimal('lt110', 10, 2)->nullable()->change();
            $table->decimal('pt130', 10, 2)->nullable()->change();
            $table->decimal('m124', 10, 2)->nullable()->change();
            $table->decimal('afm_run', 10, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('at', function (Blueprint $table) {

            $table->integer('tt101')->nullable()->change();
            $table->integer('tt140')->nullable()->change();
            $table->integer('tt150')->nullable()->change();
            $table->integer('tt160')->nullable()->change();
            $table->integer('lt110')->nullable()->change();
            $table->integer('pt130')->nullable()->change();
            $table->integer('m124')->nullable()->change();
            $table->integer('afm_run')->nullable()->change();
        });
    }
};
