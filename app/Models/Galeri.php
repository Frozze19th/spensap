<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table='galery';
    protected $primaryKey='id';
    protected $fillable=[
        'judul',
        'link',
    ];
}
