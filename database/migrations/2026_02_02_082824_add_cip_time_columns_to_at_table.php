<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('at', function (Blueprint $table) {
            $table->time('start_at')->nullable()->after('id');
            $table->time('finish_at')->nullable()->after('start_at');

            $table->time('start_cip')->nullable()->after('finish_at');
            $table->time('finish_cip')->nullable()->after('start_cip');
        });
    }

    public function down(): void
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
};
