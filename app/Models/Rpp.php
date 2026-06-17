<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rpp extends Model
{
    protected $fillable = [
        'user_id',
        'nama_guru',
        'mata_pelajaran',
        'kelas',
        'tujuan_pembelajaran',
        'kegiatan_pembelajaran',
        'penilaian',
        'skor',
        'status'
    ];
}