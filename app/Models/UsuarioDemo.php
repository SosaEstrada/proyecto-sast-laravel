<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioDemo extends Model
{
    protected $table = 'usuarios_demo';

    protected $fillable = [
        'name',
        'password'
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed', // Opcional si quieres hash automático
        ];
    }
}