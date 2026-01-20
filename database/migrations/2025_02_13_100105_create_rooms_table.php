<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration.
     */
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id(); // ID unik untuk setiap room

            // Foreign key untuk kamar_id yang merujuk ke tabel kamars
            $table->foreignId('kamar_id')
                  ->constrained('kamars', 'id') // Merujuk ke kolom 'id' di tabel kamars
                  ->onDelete('set null'); // Jika kamar dihapus, set null pada kamar_id

            // Foreign key untuk santri_id yang merujuk ke tabel santris
            $table->foreignUuid('santri_id') // Menggunakan UUID untuk santri_id
                  ->nullable() // Bisa null jika tidak ada santri yang terkait
                  ->constrained('santris', 'id') // Merujuk ke kolom 'id' di tabel santris
                  ->onDelete('set null'); // Jika santri dihapus, set null pada santri_id

            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};
