<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parameter_fillings', function (Blueprint $table) {
            $table->string('tank_no')->nullable()->after('jam_check');
        });
    }

    public function down(): void
    {
        Schema::table('parameter_fillings', function (Blueprint $table) {
            $table->dropColumn('tank_no');
        });
    }
};
