<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    public const KATEGORI = ['teori', 'praktikum'];
    public const KONDISI = ['diajukan', 'disetujui', 'bentrok'];

    protected $table = 'jadwal';

    protected $fillable = [
        'ruang_id',
        'kode',
        'nama',
        'kategori',
        'dosen',
        'waktu',
        'jumlah',
        'kondisi',
    ];

    public function ruang(): BelongsTo
    {
        return $this->belongsTo(Ruang::class, 'ruang_id');
    }
}
