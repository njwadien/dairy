<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('form_finish_goods', function (Blueprint $table) {
            $table->id();

            // IDENTITAS FORM
            $table->string('no_dokumen')->nullable();
            $table->string('shift', 5);
            $table->date('tanggal_produksi');
            $table->date('tanggal_serah_terima')->nullable();

            // APPROVAL FORM (LUAR TABEL)
            $table->enum('operator_produksi_approval', ['ok', 'not_ok'])->nullable();
            $table->foreignId('operator_produksi_id')->nullable();
            $table->timestamp('operator_produksi_approved_at')->nullable();

            $table->enum('petugas_gudang_approval', ['ok', 'not_ok'])->nullable();
            $table->foreignId('petugas_gudang_id')->nullable();
            $table->timestamp('petugas_gudang_approved_at')->nullable();

            $table->enum('shift_leader_approval', ['ok', 'not_ok'])->nullable();
            $table->foreignId('shift_leader_id')->nullable();
            $table->timestamp('shift_leader_approved_at')->nullable();

            // SIGNATURE PAD (OPSIONAL, NYUSUL)
            $table->string('operator_produksi_signature')->nullable();
            $table->string('petugas_gudang_signature')->nullable();
            $table->string('shift_leader_signature')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_finish_goods');
    }
};
