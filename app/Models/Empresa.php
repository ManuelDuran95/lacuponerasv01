<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
     use HasFactory;
    protected $fillable = ['nombre','slug','descripcion','telefono','sitio_web','owner_id'];

    public function owner() { return $this->belongsTo(User::class, 'owner_id'); }
    public function cupones() { return $this->hasMany(Cupon::class); }
}
