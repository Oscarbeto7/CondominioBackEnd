<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // <-- Súper importante para el Login
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <-- El motor de Sanctum que acabamos de instalar

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios';
    public $timestamps = false; // Tu tabla no usa created_at/updated_at

    protected $fillable = [
        'id_persona',
        'email',
        'pass',
        'rol',
        'email_verified_at',
        'codigo_recuperacion',
        'codigo_expira_at'    
    ];

    protected $hidden = [
        'pass', // Ocultamos la contraseña para que nunca viaje visible en el JSON
    ];

    // Laravel espera que la contraseña se llame 'password'. 
    // Como tu columna se llama 'pass', le indicamos cómo encontrarla:
    public function getAuthPassword()
    {
        return $this->pass;
    }
    
    // Función rápida para saber si un usuario es administrador
    public function isAdmin()
    {
        return $this->rol === 'admin';
    }
}
