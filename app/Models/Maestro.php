<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maestro extends Model
{
    protected $table = 'maestros';
    protected $primaryKey = 'PK_Maestro';

    protected $fillable = [
        'maestrosName',
        'status',
        'FK_Usuario'
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'FK_Usuario');
    }
}

