<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // ga ngapa-ngapain, ini cuma fix struktur migration
    }

    public function down(): void
    {
        Schema::dropIfExists('at');
    }
};
