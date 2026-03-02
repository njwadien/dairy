<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paper', function (Blueprint $table) {
            $table->renameColumn('jam_splice', 'jam_splicing');
        });
    }

    public function down(): void
    {
        Schema::table('paper', function (Blueprint $table) {
            $table->renameColumn('jam_splicing', 'jam_splice');
        });
    }
};
