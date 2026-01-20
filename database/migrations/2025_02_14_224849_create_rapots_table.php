<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRapotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rapots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santris')->onDelete('cascade');
            $table->string('kelas_santri')->nullable();
            $table->string('nisn_santri')->nullable();
            $table->string('nism_santri')->nullable();
            $table->foreignId('nilai_tahsin_id')->nullable()->constrained('nilai_tahsin')->onDelete('set null');
            $table->string('kegiatan')->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('mata_pelajaran_id')->nullable()->constrained('nilai_mata_pelajarans')->onDelete('set null');
            $table->decimal('nilai_mata_pelajaran', 5, 2)->nullable();
            $table->text('catatan_orang_tua_wali')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rapots');
    }
}
