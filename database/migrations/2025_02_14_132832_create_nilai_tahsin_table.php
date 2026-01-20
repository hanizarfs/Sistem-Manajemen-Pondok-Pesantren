<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nilai_tahsin', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santris')->onDelete('cascade'); // Ambil data santri
            $table->date('tanggal'); // Tanggal penilaian
            $table->string('kegiatan'); // Nama kegiatan
            $table->text('keterangan')->nullable(); // Keterangan (opsional)
            $table->decimal('nilai', 5, 2); // Nilai dengan 2 desimal
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_tahsin');
    }
};
