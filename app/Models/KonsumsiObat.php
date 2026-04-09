<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KonsumsiObat extends Model
{
    use HasFactory;

    protected $table = 'konsumsi_obat';

    protected $fillable = [
        'obat_id',
        'tanggal',
        'waktu_minum',
        'sudah_diminum',
        'catatan',
    ];

    protected $casts = [
        'tanggal'       => 'date',
        'sudah_diminum' => 'boolean',
    ];

    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}
