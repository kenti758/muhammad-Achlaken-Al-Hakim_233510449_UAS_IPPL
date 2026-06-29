<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kost extends Model
{
    protected $fillable = [
        'owner_id',
        'nama',
        'alamat',
        'harga',
        'jenis',
        'jumlah_kamar',
        'kamar_tersedia',
        'fasilitas',
        'kontak',
        'no_wa',
        'status',
        'gambar'
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function bookings()
{
    return $this->hasMany(Booking::class);
}
}