<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompraRequest;
use App\Models\Compra;
use App\Models\Cupon;
use Illuminate\Http\Request;

use Illuminate\Support\Str;

class CompraController extends Controller
{
    public function __construct() {
        $this->middleware(['auth','role:USUARIO,ADMIN']);
    }

    public function store(StoreCompraRequest $r) {
        $cupon = Cupon::findOrFail($r->cupon_id);
        abort_unless($cupon->estaVigente(), 422);

        // disminuir stock atómico
        $updated = Cupon::where('id',$cupon->id)->where('stock','>',0)->decrement('stock');
        abort_unless($updated === 1, 422, 'Sin stock');

        $compra = Compra::create([
            'user_id' => auth()->id(),
            'cupon_id' => $cupon->id,
            'total' => $cupon->precio_descuento,
            'status' => 'PAID',
            'codigo' => strtoupper(Str::random(10)),
        ]);

        return redirect()->route('compras.show', $compra)->with('ok','Compra realizada. Código: '.$compra->codigo);
    }

    public function show(Compra $compra) {
        abort_unless($compra->user_id === auth()->id() || auth()->user()->isAdmin(), 403);
        return view('compras.show', compact('compra'));
    }
}
