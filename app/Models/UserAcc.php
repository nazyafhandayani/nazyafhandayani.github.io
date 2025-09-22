<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UserAcc extends Authenticatable
{
    use Notifiable;
    protected $table = 'user_accs';
    protected $fillable = ['id', 'username', 'password', 'nama', 'level'];
    protected $hidden = ['password'];

    //level akun
    public function isAdmin()
    {
        return $this->level === 'admin';
    }

    public function isUser()
    {
        return $this->level === 'user';
    }
}
