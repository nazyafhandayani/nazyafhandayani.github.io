<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Telemetry extends Model
{
    protected $table = 'result';   // tabel bawaan LibreSpeed
    protected $primaryKey = 'id';
    public $timestamps = false; 
}
