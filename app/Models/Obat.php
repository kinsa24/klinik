<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'dosis',
        'frekuensi',
        'catatan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function konsumsi()
    {
        return $this->hasMany(KonsumsiObat::class, 'obat_id');
    }

    public function konsumsiHariIni()
    {
        return $this->hasOne(KonsumsiObat::class, 'obat_id')
            ->whereDate('tanggal', Carbon::today());
    }

    public function sudahDiminumHariIni(): bool
    {
        $konsumsi = $this->konsumsiHariIni()->first();
        return $konsumsi ? $konsumsi->sudah_diminum : false;
    }
}
