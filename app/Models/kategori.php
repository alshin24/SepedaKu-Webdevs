<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class kategori extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'kategoris';
    protected $fillable = ['id_kategori', 'nama_kategori', 'ket_kategori'];
}
