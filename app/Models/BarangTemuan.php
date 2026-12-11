<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangTemuan extends Model
{
    protected $table = 'barang_temuan';

    protected $primaryKey = 'id_temuan';

    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nama_barang',
        'kategori',
        'deskripsi',
        'foto',
        'tanggal_temuan',
        'lokasi_temuan',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}
