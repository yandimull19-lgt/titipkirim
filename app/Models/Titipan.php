<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Titipan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function perjalanan()
    {
        return $this->belongsTo(Perjalanan::class, 'perjalanan_id');
    }

    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }

    protected static function booted()
    {
        static::creating(function ($titipan) {
            $berat = floatval($titipan->berat ?? 1) ?: 1;
            if (empty($titipan->biaya) || $titipan->biaya <= 0) {
                $titipan->biaya = (int) round($berat * 10000);
            }
        });
    }
}
