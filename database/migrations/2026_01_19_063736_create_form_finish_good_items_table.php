<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('form_finish_good_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('form_finish_good_id')
                ->constrained()
                ->cascadeOnDelete();

            // IDENTITAS BARIS
            $table->string('line', 2);      // A–F
            $table->integer('no_urut');     // 1–14

            // DATA PALLET (DARI GFORM)
            $table->string('shift', 5);
            $table->time('jam_awal_palet')->nullable();
            $table->time('jam_akhir_palet')->nullable();
            $table->integer('no_palet')->nullable(); // auto
            $table->integer('qty')->nullable();
            $table->string('kode_batch', 50)->nullable();
            $table->date('tanggal_produksi')->nullable();
            $table->string('tempat_penyimpanan', 50)->nullable();

            // APPROVAL DALAM TABEL
            $table->enum('operator_approval', ['ok', 'not_ok'])->nullable();
            $table->foreignId('operator_id')->nullable();
            $table->timestamp('operator_approved_at')->nullable();

            $table->enum('fg_approval', ['ok', 'not_ok'])->nullable();
            $table->foreignId('fg_id')->nullable();
            $table->timestamp('fg_approved_at')->nullable();

            // STATUS BARIS
            $table->enum('status', ['draft', 'fixed'])->default('draft');

            $table->timestamps();

            $table->index(['tanggal_produksi', 'shift', 'line']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_finish_good_items');
    }
};
