<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('nilai_mata_pelajarans', function (Blueprint $table) {
            $table->foreignId('tahun_pelajaran_id')->after('mata_pelajaran_id')->constrained('tahun_pelajarans')->onDelete('cascade');
            $table->string('semester')->after('tahun_pelajaran_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nilai_mata_pelajarans', function (Blueprint $table) {
            $table->dropForeign(['tahun_pelajaran_id']);
            $table->dropColumn(['tahun_pelajaran_id', 'semester']);
        });
    }
};
