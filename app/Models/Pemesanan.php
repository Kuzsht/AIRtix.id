<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';
    public $timestamps = false;

    protected $fillable = [
        'kode_pemesanan',
        'tanggal_keberangkatan',
        'kursi_dipilih',
        'jumlah_penumpang',
        'harga_total',
        'checkin',
        'id_tiket',
        'id_user',
    ];

    protected $casts = [
        'tanggal_keberangkatan' => 'date',
        'harga_total' => 'decimal:2',
        'checkin' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function tiket()
    {
        return $this->belongsTo(Tiket::class, 'id_tiket', 'id_tiket');
    }
}