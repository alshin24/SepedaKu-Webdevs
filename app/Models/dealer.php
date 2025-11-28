<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class dealer extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'dealers';
    protected $fillable = ['id_dealer, nama_dealer', 'alamat', 'no_telp'];
}
