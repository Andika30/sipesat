<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    protected $primaryKey = 'laporan_id';

    protected $fillable = [
        'user_id',
        'deskripsi',
        'latitude',
        'longitude',
        'alamat',
        'status',
        'tgl_laporan',
        'foto',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
