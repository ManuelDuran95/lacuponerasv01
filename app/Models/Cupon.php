<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Cupon extends Model
{
    use HasFactory;

    // Fuerza el nombre de tabla en español
    protected $table = 'cupones';

    protected $fillable = [
        'empresa_id','titulo','slug','descripcion','precio_original','precio_descuento',
        'stock','fecha_inicio','fecha_fin','activo','terms'
    ];
    protected $casts = [
        'precio_original' => 'decimal:2',
        'precio_descuento' => 'decimal:2',
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
        'activo' => 'boolean',
    ];

    protected static function booted() {
        static::creating(function($m){
            $m->slug = $m->slug ?: Str::slug($m->titulo).'-'.Str::random(5);
        });
    }

    public function empresa() { return $this->belongsTo(Empresa::class); }
    public function categorias() { return $this->belongsToMany(Categoria::class, 'cupon_categoria'); }
    public function compras() { return $this->hasMany(Compra::class); }

    public function estaVigente(): bool {
        $now = now();
        return $this->activo && $this->fecha_inicio <= $now && $this->fecha_fin >= $now && $this->stock > 0;
    }
}
