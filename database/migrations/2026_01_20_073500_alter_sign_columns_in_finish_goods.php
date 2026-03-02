<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('finish_goods', function (Blueprint $table) {
            $table->longText('operator_produksi_signature')->nullable()->change();
            $table->longText('petugas_gudang_signature')->nullable()->change();
            $table->longText('shift_leader_signature')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('finish_goods', function (Blueprint $table) {
            $table->string('operator_produksi_signature')->nullable()->change();
            $table->string('petugas_gudang_signature')->nullable()->change();
            $table->string('shift_leader_signature')->nullable()->change();
        });
    }
};
