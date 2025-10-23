<?php

namespace App\Http\Controllers;

use App\Models\Cupon;
use Illuminate\Http\Request;

class PublicCuponController extends Controller
{
    public function index(Request $req) {
        $q = $req->input('q');
        $categoria = $req->input('categoria');

        $cupones = Cupon::query()
            ->with('empresa','categorias')
            ->where('activo', true)
            ->where(function($x) use($q){
                if ($q) $x->where('titulo','like',"%$q%");
            })
            ->when($categoria, fn($x)=>$x->whereHas('categorias', fn($q2)=>$q2->where('slug',$categoria)))
            ->where('fecha_inicio','<=',now())
            ->where('fecha_fin','>=',now())
            ->orderBy('precio_descuento')
            ->paginate(12);

        return view('public.cupones.index', compact('cupones','q','categoria'));
    }

    public function show(Cupon $cupon) {
        abort_unless($cupon->estaVigente(), 404);
        return view('public.cupones.show', compact('cupon'));
    }
}
