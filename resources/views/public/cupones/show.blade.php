<x-app-layout>
  <x-nav/>
  <div class="max-w-3xl mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold">{{ $cupon->titulo }}</h1>
    <p class="text-slate-600 mt-2">{{ $cupon->descripcion }}</p>

    <div class="mt-4 flex items-end gap-3">
      <span class="text-slate-400 line-through">${{ number_format($cupon->precio_original,2) }}</span>
      <span class="text-3xl font-bold">${{ number_format($cupon->precio_descuento,2) }}</span>
      <span class="text-sm text-slate-500">Stock: {{ $cupon->stock }}</span>
    </div>

    <!-- Comprar (Usuario o Empresa) -->
    @auth
      @if(auth()->user()->isUsuario() || auth()->user()->isEmpresa())
      <form method="POST" action="{{ route('compras.store') }}">
        @csrf
        <input type="hidden" name="cupon_id" value="{{ $cupon->id }}">
        <button class="px-5 py-2 rounded bg-emerald-600 text-white">Comprar</button>
      </form>
      @endif
    @else
      <p class="mt-6 text-sm">Inicia sesión para comprar.</p>
    @endauth

    <!-- Cupones Admin Editar y Crear-->
    @auth
    @if(auth()->user()->isAdmin())
      <form method="POST" action="{{ route('compras.store') }}" class="mt-6">
        @csrf
        <input type="hidden" name="cupon_id" value="{{ $cupon->id }}">
        <button class="px-5 py-2 rounded bg-emerald-600 text-white">Crear</button>
        <button class="px-5 py-2 rounded bg-emerald-600 text-white">Editar</button>
      </form>
      @endif
    @else
      <p class="mt-6 text-sm">Inicia sesión para comprar.</p>
    @endauth

    <div class="mt-6 text-sm text-slate-500">
      <strong>Términos:</strong> {{ $cupon->terms }}
    </div>
  </div>
</x-app-layout>
