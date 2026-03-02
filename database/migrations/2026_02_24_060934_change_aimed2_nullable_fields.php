<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aimed', function (Blueprint $table) {
            $table->integer('jumlah_aimed')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('aimed', function (Blueprint $table) {
            $table->integer('jumlah_aimed')->nullable(false)->change();
        });
    }
};
