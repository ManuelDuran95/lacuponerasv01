<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCanjeRequest;
use App\Models\Canje;
use App\Models\Compra;
use Illuminate\Http\Request;

class CanjeController extends Controller
{
    public function __construct() {
        $this->middleware(['auth','role:EMPRESA,ADMIN']);
    }

    public function store(StoreCanjeRequest $r) {
        $codigo = $r->codigo;
        $compra = Compra::with('cupon.empresa')->where('codigo',$codigo)->firstOrFail();

        // Solo el owner de la empresa de ese cupón (o admin)
        $user = auth()->user();
        abort_unless(
            $user->isAdmin() || optional($compra->cupon->empresa)->owner_id === $user->id,
            403
        );

        abort_if(Canje::where('compra_id',$compra->id)->exists(), 422, 'Ya canjeado');

        $canje = Canje::create([
            'compra_id' => $compra->id,
            'cupon_id' => $compra->cupon_id,
            'codigo' => $compra->codigo,
            'redeemed_at' => now(),
            'redeemed_by' => $user->id,
        ]);

        return back()->with('ok','Canje registrado para código '.$canje->codigo);
    }
}
