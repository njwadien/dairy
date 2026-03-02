<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('paper', function (Blueprint $table) {
            $table->date('label_date')
                ->nullable()
                ->after('no_reel');
        });
    }

    public function down(): void
    {
        Schema::table('paper', function (Blueprint $table) {
            $table->dropColumn('label_date');
        });
    }
};
