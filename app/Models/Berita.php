<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Berita extends Model
{
    protected $table='berita';
    protected $primaryKey='id';
    protected $fillable=[
        'judul',
        'Kategori',
        'gambar',
        'isi',
        'file1',
        'file2',
        'file3'
    ];
    protected $casts=['dibuat'=>'datetime'];
}
