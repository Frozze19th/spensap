<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Docs extends Model
{
    protected $table='docs';
    protected $primaryKey='id';
    protected $fillable=[
        'nama',
        'link',
    ];
}
