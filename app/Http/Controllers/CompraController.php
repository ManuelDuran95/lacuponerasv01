<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompraRequest;
use App\Models\Compra;
use App\Models\Cupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class CompraController extends Controller
{
    public function __construct()
    {
        // La limitación por throttle va en las rutas; aquí basta con auth + role
$this->middleware(['auth', 'role:USUARIO,EMPRESA,ADMIN']);
    }

    /**
     * Lista las compras del usuario autenticado.
     */
    public function index()
    {
        $compras = Compra::with('cupon')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);

        return view('public.compras.index', compact('compras'));
    }

    /**
     * Crea una compra para el cupón indicado, disminuyendo stock de forma atómica.
     */
    public function store(StoreCompraRequest $r)
    {
        $cupon = Cupon::findOrFail($r->cupon_id);
        abort_unless($cupon->estaVigente(), 422, 'El cupón no está vigente.');

        // Transacción breve; el decremento ya es atómico con la condición de stock
        $compra = DB::transaction(function () use ($cupon) {
            // Disminuir stock solo si hay (> 0)
            $updated = Cupon::where('id', $cupon->id)
                ->where('stock', '>', 0)
                ->decrement('stock');

            abort_unless($updated === 1, 422, 'Sin stock');

            return Compra::create([
                'user_id'  => auth()->id(),
                'cupon_id' => $cupon->id,
                'total'    => $cupon->precio_descuento,
                'status'   => 'PAID',
                'codigo'   => strtoupper(Str::random(10)),
            ]);
        });

        return redirect()
            ->route('compras.show', $compra)
            ->with('ok', 'Compra realizada. Código: ' . $compra->codigo);
    }

    /**
     * Muestra el detalle de una compra.
     */
    public function show(Compra $compra)
    {
        $this->ensureCanSee($compra);
        return view('public.compras.show', compact('compra'));
    }

    /**
     * El usuario dueño o un ADMIN pueden ver la compra.
     */
    private function ensureCanSee(Compra $compra): void
    {
        $user = auth()->user();
        abort_unless(
            $compra->user_id === $user->id || $user->isAdmin(),
            403
        );
    }
}
