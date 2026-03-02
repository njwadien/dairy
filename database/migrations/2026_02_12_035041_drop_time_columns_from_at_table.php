<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('at', function (Blueprint $table) {
            $table->dropColumn([
                'start_at',
                'finish_at',
                'start_cip',
                'finish_cip',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('at', function (Blueprint $table) {
            $table->time('start_at')->nullable();
            $table->time('finish_at')->nullable();
            $table->time('start_cip')->nullable();
            $table->time('finish_cip')->nullable();
        });
    }
};
