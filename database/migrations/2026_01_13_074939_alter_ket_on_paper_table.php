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
        Schema::table('paper', function (Blueprint $table) {
            $table->enum('keterangan', ['New', 'Ex'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('paper', function (Blueprint $table) {
            // fallback kalau rollback
            $table->string('keterangan', 1)->change();
        });
    }
};
