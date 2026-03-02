<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aimed', function (Blueprint $table) {
            $table->integer('jumlah_rilis')->nullable()->change();
            $table->integer('jumlah_reject')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('aimed', function (Blueprint $table) {
            $table->integer('jumlah_rilis')->nullable(false)->change();
            $table->integer('jumlah_reject')->nullable(false)->change();
        });
    }
};
