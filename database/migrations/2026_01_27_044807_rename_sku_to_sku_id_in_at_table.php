<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('at', function (Blueprint $table) {
            // rename sku -> sku_id
            $table->renameColumn('sku', 'sku_id');
        });
    }

    public function down(): void
    {
        Schema::table('at', function (Blueprint $table) {
            // rollback
            $table->renameColumn('sku_id', 'sku');
        });
    }
};
