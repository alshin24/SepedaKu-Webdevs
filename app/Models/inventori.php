<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class inventori extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'inventori';
    protected $fillable = ['id_inventori', 'id_sepeda', 'id_dealer', 'stok'];
}
