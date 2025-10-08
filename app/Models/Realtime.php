<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Realtime extends Model
{
    protected $table = 'realtimes';
    protected $fillable = ['id', 'ap_id', 'status_ap', 'latency', 'lastcheck'];

    //relasi ke tabel ap
    public function ap()
    {
        return $this->belongsTo(Ap::class, 'ap_id', 'id');
    }

    public function bandwith()
    {
        return $this->hasOne(Bandwith::class, 'ap_id')->latestOfMany();
    }
}
