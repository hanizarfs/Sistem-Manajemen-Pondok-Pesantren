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
        Schema::create('surat_masuk', function (Blueprint $table) {
            $table->id(); // ID Surat Masuk
            $table->string('nomor_surat'); // Nomor Surat
            $table->date('tanggal_surat'); // Tanggal Surat
            $table->date('tanggal_masuk'); // Tanggal Surat Masuk
            $table->string('pengirim'); // Pengirim Surat
            $table->string('perihal'); // Perihal Surat
            $table->string('file_surat')->nullable(); // Untuk menyimpan nama file upload surat
            $table->timestamps(); // Created at, Updated at
        });
    }

    public function down()
    {
        Schema::dropIfExists('surat_masuk');
    }
};
