<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Canje extends Model
{
    use HasFactory;

    protected $fillable = ['compra_id','cupon_id','codigo','redeemed_at','redeemed_by'];
    protected $casts = ['redeemed_at' => 'datetime'];

    public function compra() { return $this->belongsTo(Compra::class); }
    public function cupon() { return $this->belongsTo(Cupon::class); }
    public function redeemedBy() { return $this->belongsTo(User::class, 'redeemed_by'); }
}
