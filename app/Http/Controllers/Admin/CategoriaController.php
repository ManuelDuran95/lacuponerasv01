<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function __construct() { $this->middleware(['auth','role:ADMIN']); }

    public function index() {
        $items = Categoria::paginate(20);
        return view('admin.categorias.index', compact('items'));
    }
    public function create() { return view('admin.categorias.create'); }
    public function store(Request $r) {
        $data = $r->validate(['nombre'=>'required|max:120','slug'=>'required|unique:categorias,slug']);
        Categoria::create($data);
        return redirect()->route('admin.categorias.index')->with('ok','Creado');
    }
    public function edit(Categoria $categoria){ return view('admin.categorias.edit', compact('categoria')); }
    public function update(Request $r, Categoria $categoria){
        $data = $r->validate(['nombre'=>'required|max:120','slug'=>"required|unique:categorias,slug,{$categoria->id}"]);
        $categoria->update($data);
        return back()->with('ok','Actualizado');
    }
    public function destroy(Categoria $categoria){ $categoria->delete(); return back()->with('ok','Eliminado'); }
}
