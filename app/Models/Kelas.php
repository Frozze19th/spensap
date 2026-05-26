<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table='kelas';
    protected $primaryKey='id';
    protected $fillable=[
        'kelas',
        'pdf',
        'jumlah',
        'id_staff'
    ];
    public function staff()
    {
        return $this->belongsTo(Staff::class,'id_staff','id_staff');
    }
}
