<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class sepeda extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'sepedas';
    protected $fillable = ['id_sepeda', 'tipe_sepeda', 'harga', 'gambar', 'berat', 'ukuran', 'keterangan', 'id_kategori'];
}
