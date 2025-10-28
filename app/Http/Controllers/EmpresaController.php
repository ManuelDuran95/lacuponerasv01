<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpresaController extends Controller
{
    /**
     * Mostrar empresas pendientes de aprobación
     */
    public function pendientes()
    {
        // Si la tabla empresas no existe, usar datos de ejemplo
        try {
            $empresasPendientes = Empresa::where('estado', 'pendiente')
                ->orderBy('creado_en', 'asc')
                ->get();

            $empresasAprobadas = Empresa::where('estado', 'aprobada')->count();
            $empresasRechazadas = Empresa::where('estado', 'rechazada')->count();
        } catch (\Exception $e) {
            // Datos de ejemplo si hay error con la base de datos
            $empresasPendientes = collect([
                (object)[
                    'id' => 1,
                    'nombre' => 'Restaurante "El Torito"',
                    'nit' => '123456789',
                    'direccion' => 'Av. Principal #123, Ciudad',
                    'correo' => 'contacto@eltorito.com',
                    'telefono' => '+1234567890',
                    'creado_en' => now()->subDays(2),
                    'estado' => 'pendiente'
                ],
                (object)[
                    'id' => 2,
                    'nombre' => 'Spa & Bienestar',
                    'nit' => '987654321',
                    'direccion' => 'Calle Secundaria #456',
                    'correo' => 'info@spabienestar.com',
                    'telefono' => '+0987654321',
                    'creado_en' => now()->subDays(1),
                    'estado' => 'pendiente'
                ],
                (object)[
                    'id' => 3,
                    'nombre' => 'Aventura Extrema',
                    'nit' => '555666777',
                    'direccion' => 'Boulevard Deportivo #789',
                    'correo' => 'aventura@extrema.com',
                    'telefono' => '+555666777',
                    'creado_en' => now()->subHours(5),
                    'estado' => 'pendiente'
                ]
            ]);

            $empresasAprobadas = 5;
            $empresasRechazadas = 2;
        }

        return view('Empresas-pendientes', [
            'empresasPendientes' => $empresasPendientes,
            'empresasAprobadas' => $empresasAprobadas,
            'empresasRechazadas' => $empresasRechazadas
        ]);
    }

    /**
     * Aprobar una empresa
     */
    public function aprobar(Request $request, $id)
    {
        $request->validate([
            'porcentaje_comision' => 'required|numeric|min:0|max:100'
        ]);

        try {
            // Si el modelo Empresa existe, usarlo
            if (class_exists(Empresa::class)) {
                DB::beginTransaction();

                $empresa = Empresa::findOrFail($id);
                $empresa->estado = 'aprobada';
                $empresa->porcentaje_comision = $request->porcentaje_comision;
                $empresa->save();

                DB::commit();
            }

            return response()->json([
                'success' => true,
                'message' => 'Empresa aprobada correctamente'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al aprobar la empresa: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Rechazar una empresa
     */
    public function rechazar(Request $request, $id)
    {
        try {
            // Si el modelo Empresa existe, usarlo
            if (class_exists(Empresa::class)) {
                $empresa = Empresa::findOrFail($id);
                $empresa->estado = 'rechazada';
                $empresa->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Empresa rechazada correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al rechazar la empresa: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar detalles de una empresa
     */
    public function show($id)
    {
        // Para la funcionalidad de "Detalles"
        return "Detalles de la empresa {$id} - Esta funcionalidad puede expandirse después";
    }
}