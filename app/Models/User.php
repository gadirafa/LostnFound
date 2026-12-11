<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $timestamps = false;

    protected $fillable = [
        'nama',
        'email',
        'kontak',
        'password',
        'role'
    ];

    protected $hidden = [
        'password'
    ];

    public function barangHilang()
    {
        return $this->hasMany(BarangHilang::class, 'id_user', 'id_user');
    }

    public function barangTemuan()
    {
        return $this->hasMany(BarangTemuan::class, 'id_user', 'id_user');
    }
}
