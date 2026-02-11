<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'lastName',
        'email',
        'password',
        'rol',
        'NumeroTelefonico',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function maestro()
    {
        return $this->hasOne(Maestro::class, 'FK_Usuario');
    }
}

