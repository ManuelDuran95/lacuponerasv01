<x-app-layout>
  <x-nav />

  <div class="max-w-7xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-semibold mb-6">Mis Compras</h1>

    @if($compras->isEmpty())
      <p class="text-gray-600">No has realizado compras aún.</p>
    @else
      <div class="overflow-x-auto border rounded-lg shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 bg-white">
          <thead class="bg-slate-900 text-white">
            <tr>
              <th class="px-4 py-2 text-left text-sm font-medium">Código</th>
              <th class="px-4 py-2 text-left text-sm font-medium">Cupón</th>
              <th class="px-4 py-2 text-left text-sm font-medium">Total</th>
              <th class="px-4 py-2 text-left text-sm font-medium">Estado</th>
              <th class="px-4 py-2 text-left text-sm font-medium">Fecha</th>
              <th class="px-4 py-2 text-left text-sm font-medium">Acción</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach($compras as $compra)
              <tr class="hover:bg-gray-50">
                <td class="px-4 py-2">{{ $compra->codigo }}</td>
                <td class="px-4 py-2">{{ $compra->cupon->titulo ?? 'N/A' }}</td>
                <td class="px-4 py-2">${{ number_format($compra->total, 2) }}</td>
                <td class="px-4 py-2">
                  <span class="px-2 py-1 rounded text-xs font-medium
                    @if($compra->status === 'PENDIENTE') bg-yellow-200 text-yellow-900
                    @elseif($compra->status === 'COMPLETADA') bg-green-200 text-green-900
                    @else bg-gray-200 text-gray-800 @endif">
                    {{ ucfirst(strtolower($compra->status)) }}
                  </span>
                </td>
                <td class="px-4 py-2">{{ $compra->created_at->format('d/m/Y') }}</td>
                <td class="px-4 py-2">
                  <a href="{{ route('compras.show', $compra) }}"
                     class="inline-block px-3 py-1 rounded bg-slate-900 text-white text-sm hover:bg-slate-700">
                    Ver
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-4">
        {{ $compras->links() }}
      </div>
    @endif
  </div>
</x-app-layout>

