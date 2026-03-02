<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    public function up(): void
    {
        /*
        =============================
        STEP 1 — TAMBAH KOLOM BARU
        =============================
        */
        Schema::table('at', function (Blueprint $table) {
            $table->enum('m124_new', ['ON', 'OFF'])
                ->nullable()
                ->after('m124');
        });

        /*
        =============================
        STEP 2 — PINDAH DATA
        =============================
        */
        DB::statement("
            UPDATE at
            SET m124_new =
                CASE
                    WHEN m124 IS NULL THEN NULL
                    WHEN m124 = 0 THEN 'OFF'
                    ELSE 'ON'
                END
        ");

        /*
        =============================
        STEP 3 — HAPUS KOLOM LAMA
        =============================
        */
        Schema::table('at', function (Blueprint $table) {
            $table->dropColumn('m124');
        });

        /*
        =============================
        STEP 4 — RENAME KOLOM BARU
        =============================
        */
        Schema::table('at', function (Blueprint $table) {
            $table->renameColumn('m124_new', 'm124');
        });
    }

    public function down(): void
    {
        Schema::table('at', function (Blueprint $table) {
            $table->decimal('m124_temp', 8, 2)->nullable();
        });

        DB::statement("
            UPDATE at
            SET m124_temp =
                CASE
                    WHEN m124='OFF' THEN 0
                    WHEN m124='ON' THEN 1
                    ELSE NULL
                END
        ");

        Schema::table('at', function (Blueprint $table) {
            $table->dropColumn('m124');
            $table->renameColumn('m124_temp', 'm124');
        });
    }
};
