<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class pengguna extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'penggunas';
    protected $fillable = ['id_pengguna', 'nama_pengguna', 'email', 'password', 'no_telp'];
}
