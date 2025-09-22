<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bandwith extends Model
{
    protected $table = 'bandwiths';
    protected $fillable = ['id', 'ap_id', 'download', 'upload'];

    //relasi ke tabel ap
    public function ap()
    {
        return $this->belongsTo(Ap::class);
    }
}
