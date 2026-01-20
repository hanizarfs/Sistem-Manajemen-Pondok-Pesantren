<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CapaianSantri extends Model
{
    use HasFactory;
    protected $table = 'capaian_santri';
    
    protected $fillable = [
        'santri_id', 'tanggal', 'capaian', 'deskripsi'
    ];

    protected $casts = [
        'tanggal' => 'date', // Konversi tanggal menjadi objek Date
    ];

    // Relation to Santri
    public function santri()
    {
        return $this->belongsTo(Santri::class, 'santri_id');
    }
}
