<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('at', function (Blueprint $table) {
            $table->renameColumn('TT101', 'tt101');
            $table->renameColumn('TT140', 'tt140');
            $table->renameColumn('TT150', 'tt150');
            $table->renameColumn('TT160', 'tt160');
            $table->renameColumn('LT110', 'lt110');
            $table->renameColumn('PT130', 'pt130');
            $table->renameColumn('M124',  'm124');
        });
    }

    public function down(): void
    {
        Schema::table('at', function (Blueprint $table) {
            $table->renameColumn('tt101', 'TT101');
            $table->renameColumn('tt140', 'TT140');
            $table->renameColumn('tt150', 'TT150');
            $table->renameColumn('tt160', 'TT160');
            $table->renameColumn('lt110', 'LT110');
            $table->renameColumn('pt130', 'PT130');
            $table->renameColumn('m124',  'M124');
        });
    }
};
