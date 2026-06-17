<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Presensi extends Model
{
    protected $table = 'presensi';
    protected $primaryKey = 'id_presensi';
    protected $fillable = [
        'id_pegawai', 'tanggal', 'status_hadir',
        'jam_masuk', 'jam_keluar',
        'jam_masuk_normal', 'jam_keluar_normal',
        'terlambat_menit', 'lembur_menit',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jam_masuk' => 'datetime:H:i:s',
            'jam_keluar' => 'datetime:H:i:s',
            'jam_masuk_normal' => 'datetime:H:i:s',
            'jam_keluar_normal' => 'datetime:H:i:s',
        ];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'id_pegawai');
    }

    public static function hitungTerlambat($jamMasuk, $jamNormal): int
    {
        if (!$jamMasuk || !$jamNormal) return 0;
        $masuk = strtotime($jamMasuk); // timestap format
        $normal = strtotime($jamNormal);
        return $masuk > $normal ? (int) (($masuk - $normal) / 60) : 0;
    }

    public static function hitungLembur($jamKeluar, $jamNormal): int
    {
        if (!$jamKeluar || !$jamNormal) return 0;
        $keluar = strtotime($jamKeluar);
        $normal = strtotime($jamNormal);
        return $keluar > $normal ? (int) (($keluar - $normal) / 60) : 0;
    }
}
