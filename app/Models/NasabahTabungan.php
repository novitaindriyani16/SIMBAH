<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NasabahTabungan extends Model
{
    protected $table = 'nasabah_tabungans';

    protected $fillable = [
        'nasabah_id',
        'no_rekening',
        'jenis_tabungan',
    ];

    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }
}