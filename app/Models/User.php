<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario';
    protected $primaryKey = 'id_usuario';
    protected $fillable = ['nombre', 'apellido', 'email', 'password', 'rol_id', 'direccion', 'telefono'];
    protected $hidden = ['password'];
}
