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
        Schema::create('pelanggaran_santri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained()->onDelete('cascade');
            $table->foreignId('tahun_pelajaran_id')->constrained()->onDelete('cascade');
            $table->string('nama_pelanggaran');
            $table->text('hukuman');
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai')->nullable();
            $table->string('program')->nullable();
            $table->string('kelas')->nullable();
            $table->enum('status', ['berjalan', 'selesai'])->default('berjalan');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pelanggaran_santri');
    }

};
