<?php

namespace App\Http\Controllers\Empresa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCuponRequest;
use App\Http\Requests\UpdateCuponRequest;
use App\Models\Categoria;
use App\Models\Cupon;
use App\Models\Empresa;
use Illuminate\Http\Request;
class CuponController extends Controller
{
    public function __construct() { $this->middleware(['auth','role:EMPRESA,ADMIN']); }

    public function index() {
        $empresa = auth()->user()->isAdmin()
            ? null
            : auth()->user()->empresaPropietaria;

        $cupones = Cupon::with('categorias')
            ->when($empresa, fn($q)=>$q->where('empresa_id',$empresa->id))
            ->latest()->paginate(15);

        return view('empresa.cupones.index', compact('cupones'));
    }

    public function create() {
        $this->authorize('create', Cupon::class);
        $categorias = Categoria::orderBy('nombre')->get();
        return view('empresa.cupones.create', compact('categorias'));
    }

    public function store(StoreCuponRequest $request) {
        $this->authorize('create', Cupon::class);

        $empresa = auth()->user()->isAdmin()
            ? Empresa::first() // suposición simple para admins
            : auth()->user()->empresaPropietaria;

        $cupon = Cupon::create(array_merge(
            $request->validated(),
            ['empresa_id' => $empresa->id]
        ));
        $cupon->categorias()->sync($request->input('categorias',[]));

        return redirect()->route('empresa.cupones.index')->with('ok','Cupón creado');
    }

    public function edit(Cupon $cupone) {
        $this->authorize('update', $cupone);
        $categorias = Categoria::orderBy('nombre')->get();
        return view('empresa.cupones.edit', ['cupon'=>$cupone,'categorias'=>$categorias]);
    }

    public function update(UpdateCuponRequest $request, Cupon $cupone) {
        $this->authorize('update', $cupone);
        $cupone->update($request->validated());
        $cupone->categorias()->sync($request->input('categorias',[]));
        return back()->with('ok','Cupón actualizado');
    }

    public function destroy(Cupon $cupone) {
        $this->authorize('delete', $cupone);
        $cupone->delete();
        return back()->with('ok','Cupón eliminado');
    }
}

