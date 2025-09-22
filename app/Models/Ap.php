<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ap extends Model
{
    protected $table = 'aps';
    protected $fillable = ['id', 'name', 'lokasi'];
}
