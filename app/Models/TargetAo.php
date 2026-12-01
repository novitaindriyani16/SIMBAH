<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TargetAo extends Model
{
    use HasFactory;

    protected $table = 'target_ao';

    protected $fillable = [
        'ao_id',
        'bulan',
        'tahun',
        'target',
    ];

    public function ao()
    {
        return $this->belongsTo(User::class, 'ao_id');
    }
    
}