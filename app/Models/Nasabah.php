<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nasabah extends Model
{
    use HasFactory;

    protected $table = 'nasabahs';

    protected $fillable = [
        'nama',
        'no_rekening',
        'alamat',
        'no_hp',
        'jenis_tabungan',
    ];

    public function rekapTabungan()
    {
        return $this->hasMany(RekapTabungan::class);
    }

    public function tabungans()
    {
        return $this->hasMany(NasabahTabungan::class);
    }
}