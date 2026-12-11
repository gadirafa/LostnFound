<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangHilang extends Model
{
    protected $table = 'barang_hilang';

    protected $primaryKey = 'id_hilang';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_barang',
        'kategori',
        'deskripsi',
        'foto',
        'tanggal_hilang',
        'lokasi_hilang',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
