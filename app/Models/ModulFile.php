<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class ModulFile extends Model
{
    protected $fillable = [
        'user_id',
        'nama_modul',
        'file',
        'status',
        'komentar'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}