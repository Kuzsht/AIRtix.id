<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tiket extends Model
{
    protected $table = 'tiket';
    protected $primaryKey = 'id_tiket';
    public $timestamps = false;

    protected $fillable = [
        'asal_kota',
        'tujuan_kota',
        'id_maskapai',
    ];

    public function maskapai()
    {
        return $this->belongsTo(Maskapai::class, 'id_maskapai', 'id_maskapai');
    }

    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'id_tiket', 'id_tiket');
    }
}