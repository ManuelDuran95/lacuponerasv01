<x-app-layout>
  <x-nav/>
  <div class="max-w-7xl mx-auto px-4 py-6">
    <form class="mb-6 flex gap-2">
      <input name="q" value="{{ $q }}" placeholder="Buscar..." class="border rounded px-3 py-2 w-full">
      <input name="categoria" value="{{ $categoria }}" placeholder="Categoría (slug)" class="border rounded px-3 py-2">
      <button class="px-4 py-2 bg-slate-900 text-white rounded">Filtrar</button>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
      @forelse($cupones as $c)
        <x-cupon-card :cupon="$c"/>
      @empty
        <p>No hay cupones disponibles.</p>
      @endforelse
    </div>

    <div class="mt-6">{{ $cupones->withQueryString()->links() }}</div>
  </div>
</x-app-layout>
