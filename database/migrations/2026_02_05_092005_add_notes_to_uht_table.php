<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('uht', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('finish_cip');
        });
    }

    public function down(): void
    {
        Schema::table('uht', function (Blueprint $table) {
            $table->dropColumn('notes');
        });
    }
};
