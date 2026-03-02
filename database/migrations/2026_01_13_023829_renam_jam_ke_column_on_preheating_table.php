<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('preheating', function (Blueprint $table) {
            $table->renameColumn('jam ke', 'jam_ke');
        });
    }

    public function down(): void
    {
        Schema::table('preheating', function (Blueprint $table) {
            $table->renameColumn('jam_ke', 'jam ke');
        });
    }
};
