<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password','role'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at' => 'datetime'];

    public function isAdmin(): bool   { return $this->role === 'ADMIN'; }
    public function isEmpresa(): bool { return $this->role === 'EMPRESA'; }
    public function isUsuario(): bool { return $this->role === 'USUARIO'; }

    public function empresaPropietaria() {
        return $this->hasOne(Empresa::class, 'owner_id');
    }

    public function compras() {
        return $this->hasMany(Compra::class);
    }
}
