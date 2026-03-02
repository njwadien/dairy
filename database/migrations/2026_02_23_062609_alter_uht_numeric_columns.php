<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('uht', function (Blueprint $table) {

            $table->decimal('flow', 10, 2)->nullable()->change();

            $table->decimal('ti02', 10, 2)->nullable()->change();
            $table->decimal('ti03', 10, 2)->nullable()->change();
            $table->decimal('tt10', 10, 2)->nullable()->change();
            $table->decimal('press_homo', 10, 2)->nullable()->change();
            $table->decimal('tc44', 10, 2)->nullable()->change();
            $table->decimal('hc', 10, 2)->nullable()->change();
            $table->decimal('tsl42', 10, 2)->nullable()->change();
            $table->decimal('f0', 10, 2)->nullable()->change();
            $table->decimal('ti06', 10, 2)->nullable()->change();
            $table->decimal('ti08', 10, 2)->nullable()->change();
            $table->decimal('delta_t', 10, 2)->nullable()->change();
            $table->decimal('ps44', 10, 2)->nullable()->change();
            $table->decimal('ps66', 10, 2)->nullable()->change();
        });
    }
    public function down(): void
    {
        //
    }
};
