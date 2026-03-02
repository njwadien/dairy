<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('parameterfilling', function (Blueprint $table) {


            $table->foreignId('sku_id')
                ->nullable()
                ->after('sku')
                ->constrained('skus')
                ->nullOnDelete();

            $table->foreignId('operator_id')
                ->nullable()
                ->after('operator')
                ->constrained('operators')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('parameterfilling', function (Blueprint $table) {


            $table->dropForeign(['sku_id']);
            $table->dropForeign(['operator_id']);


            $table->dropColumn(['sku_id', 'operator_id']);
        });
    }
};
