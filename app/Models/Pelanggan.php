<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'pelanggan';

    // Primary key
    protected $primaryKey = 'id';

    // Field yang bisa diisi
    protected $fillable = [
        'nama',
        'email',
        'telepon',
        'alamat',
        'status',
    ];

    // Scope untuk pelanggan aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    // Scope untuk pelanggan nonaktif
    public function scopeNonaktif($query)
    {
        return $query->where('status', 'nonaktif');
    }

    // Format tanggal created_at
    public function getTanggalDaftarAttribute()
    {
        return $this->created_at->format('d-m-Y');
    }

    // Relasi dengan transaksi (contoh)
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
