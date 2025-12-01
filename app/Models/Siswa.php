<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    use HasFactory;

    // Sesuaikan dengan nama tabel sebenarnya
    protected $table = 'siswas';

    protected $fillable = [
        'nis',
        'nama',
        'kelas_id',
    ];

    public $timestamps = false;
    
    /**
     * Relasi ke model Kelas
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}
