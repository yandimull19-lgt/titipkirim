<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesans';

    protected $fillable = [
        'titipan_id',
        'user_id',
        'nama_pengirim',
        'peran_pengirim',
        'isi_pesan',
        'dibaca',
    ];

    public function titipan()
    {
        return $this->belongsTo(Titipan::class, 'titipan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}