<x-app-layout>
  <x-nav />

  <div class="max-w-4xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-semibold mb-6">Detalle de Compra</h1>

    <div class="border rounded-lg p-6 bg-white shadow-sm space-y-3">
      <p><strong>Código:</strong> {{ $compra->codigo }}</p>
      <p><strong>Estado:</strong>
        <span class="px-2 py-1 rounded text-xs font-medium
          @if($compra->status === 'PENDIENTE') bg-yellow-200 text-yellow-900
          @elseif($compra->status === 'COMPLETADA') bg-green-200 text-green-900
          @else bg-gray-200 text-gray-800 @endif">
          {{ ucfirst(strtolower($compra->status)) }}
        </span>
      </p>
      <p><strong>Fecha de compra:</strong> {{ $compra->created_at->format('d/m/Y H:i') }}</p>
      <p><strong>Total pagado:</strong> ${{ number_format($compra->total, 2) }}</p>

      <hr class="my-4 border-gray-300">

      <h2 class="text-xl font-semibold">Cupón adquirido</h2>
      <div class="p-4 bg-gray-50 rounded border">
        <p><strong>Título:</strong> {{ $compra->cupon->titulo ?? 'No disponible' }}</p>
        <p><strong>Descripción:</strong> {{ $compra->cupon->descripcion ?? 'No registrada' }}</p>
        <p><strong>Válido hasta:</strong> {{ $compra->cupon->fecha_fin ?? 'No especificado' }}</p>
      </div>
    </div>

    <div class="mt-6">
      <a href="{{ route('compras.index') }}"
         class="inline-block px-4 py-2 rounded bg-slate-900 text-white hover:bg-slate-700">
        ← Volver a mis compras
      </a>
    </div>
  </div>
</x-app-layout>
