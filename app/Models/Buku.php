<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Buku extends Model
{
    protected $fillable = [
        'kode_buku',
        'judul',
        'gambar',
        'status',
        'peminjam_id',
        'kategori_id',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function peminjam()
    {
        return $this->belongsTo(User::class, 'peminjam_id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
