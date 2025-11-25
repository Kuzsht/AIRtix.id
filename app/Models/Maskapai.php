<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maskapai extends Model
{
    protected $table = 'maskapai';
    protected $primaryKey = 'id_maskapai';
    public $timestamps = false;

    protected $fillable = [
        'nama_maskapai',
        'harga_satukursi',
    ];

    public function tiket()
    {
        return $this->hasMany(Tiket::class, 'id_maskapai', 'id_maskapai');
    }
}