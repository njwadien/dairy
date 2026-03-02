<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('standar', function (Blueprint $table) {

            // 1. Drop foreign key dulu
            $table->dropForeign(['parameter_id']);

            // 2. Drop unique index lama
            $table->dropUnique('standar_parameter_id_line_unique');

            // 3. Ubah line jadi nullable
            $table->char('line', 1)->nullable()->change();

            // 4. Buat index biasa untuk FK
            $table->index('parameter_id');

            // 5. Buat unique baru (NULL diperbolehkan)
            $table->unique(['parameter_id', 'line']);
        });

        // 6. Tambahkan FK lagi
        Schema::table('standar', function (Blueprint $table) {
            $table->foreign('parameter_id')
                ->references('id')
                ->on('parameters')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('standar', function (Blueprint $table) {

            $table->dropForeign(['parameter_id']);
            $table->dropUnique(['parameter_id', 'line']);
            $table->dropIndex(['parameter_id']);

            $table->char('line', 1)->nullable(false)->change();

            $table->unique(['parameter_id', 'line']);
        });

        Schema::table('standar', function (Blueprint $table) {
            $table->foreign('parameter_id')
                ->references('id')
                ->on('parameters')
                ->cascadeOnDelete();
        });
    }
};
