<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('perizinansantri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santris')->onDelete('cascade');
            $table->foreignId('tahun_pelajaran_id')->constrained('tahun_pelajarans')->onDelete('cascade');
            $table->string('keperluan');
            $table->timestamp('waktu_mulai')->nullable();  // Make nullable
            $table->timestamp('waktu_selesai')->nullable();  // Make nullable
            $table->enum('status', ['sesuai', 'terlambat']);
            $table->string('program')->nullable();
            $table->string('kelas')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('perizinansantri');
    }



    /**
     * Reverse the migrations.
     */
};
