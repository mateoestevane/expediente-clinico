<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    protected $fillable = ['nombre', 'correo', 'contrasena', 'rol', 'activo'];

    protected $hidden = ['contrasena', 'remember_token'];

    public function getAuthPasswordName(): string
    {
        return 'contrasena';
    }

    protected function casts(): array
    {
        return ['contrasena' => 'hashed', 'activo' => 'boolean'];
    }
}
