<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table='staff';
    protected $primaryKey='id_staff';
    protected $fillable=[
        'nama',
        'gambar',
        'nip',
        'nuptk',
        'kelamin',
        'tempat',
        'ttl',
        'jabatan', //Mapel dll
        'status', //kepsek dll
        'alamat'
    ];

    public function kelas()
    {
        return $this->hasOne(Kelas::class);
    }
}
