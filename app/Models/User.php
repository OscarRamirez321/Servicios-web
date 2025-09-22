<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Le decimos a Laravel cómo se llama nuestra tabla y la clave primaria
    protected $table = 'usuarios';
    protected $primaryKey = 'usuario_id';

    // Definimos los campos que se pueden llenar masivamente
    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'password',
        'tipo',
    ];

    // Ocultamos el password en las respuestas JSON por seguridad
    protected $hidden = [
        'password',
    ];

    // Laravel se encargará automáticamente de encriptar el password
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}