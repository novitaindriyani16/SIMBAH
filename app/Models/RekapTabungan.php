<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapTabungan extends Model
{
    use HasFactory;

    protected $table = 'rekap_tabungan';

    protected $fillable = [
        'nasabah_id',
        'ao_id',
        'tanggal',
        'jenis_tabungan',
        'nominal',
        'keterangan',
    ];

    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }

    public function ao()
    {
        return $this->belongsTo(User::class, 'ao_id');
    }
}