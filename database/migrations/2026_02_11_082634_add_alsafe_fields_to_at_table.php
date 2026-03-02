<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('at', function (Blueprint $table) {

            $table->string('alsafe_no')->nullable()->after('batch');
            $table->decimal('alsafe_pressure', 8, 2)->nullable()->after('alsafe_no');
            $table->integer('alsafe_filter_usage')->nullable()->after('alsafe_pressure');
            $table->decimal('product_blow', 10, 2)->nullable()->after('alsafe_filter_usage');
        });
    }

    public function down(): void
    {
        Schema::table('at', function (Blueprint $table) {
            $table->dropColumn([
                'alsafe_no',
                'alsafe_pressure',
                'alsafe_filter_usage',
                'product_blow'
            ]);
        });
    }
};
