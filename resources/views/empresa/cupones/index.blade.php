<x-layout><x-nav/>
<div class="max-w-6xl mx-auto px-4 py-6">
  <div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-bold">Mis cupones</h2>
    <a href="{{ route('empresa.cupones.create') }}" class="px-4 py-2 rounded bg-slate-900 text-white">Nuevo</a>
  </div>
  <table class="w-full text-left border">
    <thead class="bg-slate-50">
      <tr>
        <th class="p-2">Título</th><th class="p-2">Precio</th><th class="p-2">Stock</th><th class="p-2">Vigencia</th><th class="p-2"></th>
      </tr>
    </thead>
    <tbody>
      @foreach($cupones as $c)
      <tr class="border-t">
        <td class="p-2">{{ $c->titulo }}</td>
        <td class="p-2">${{ number_format($c->precio_descuento,2) }}</td>
        <td class="p-2">{{ $c->stock }}</td>
        <td class="p-2">{{ $c->fecha_inicio->toDateString() }} → {{ $c->fecha_fin->toDateString() }}</td>
        <td class="p-2">
          <a class="text-blue-600" href="{{ route('empresa.cupones.edit',$c) }}">Editar</a>
          <form class="inline" method="POST" action="{{ route('empresa.cupones.destroy',$c) }}">@csrf @method('DELETE')
            <button class="text-red-600 ml-2">Eliminar</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <div class="mt-4">{{ $cupones->links() }}</div>

  <h3 class="text-lg font-semibold mt-8 mb-2">Canjear código</h3>
  <form method="POST" action="{{ route('empresa.canjes.store') }}" class="flex gap-2">@csrf
    <input name="codigo" class="border rounded px-3 py-2" placeholder="Código de compra">
    <button class="px-4 py-2 bg-emerald-600 text-white rounded">Canjear</button>
  </form>
</div>
</x-layout>
