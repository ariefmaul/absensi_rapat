<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'table_siswa';

    protected $fillable = [
        'nama_siswa',
        'kelas',
        'nisn',
    ];
    public function absen()
    {
        return $this->hasMany(Absen::class, 'nisn', 'nisn');
    }
}
