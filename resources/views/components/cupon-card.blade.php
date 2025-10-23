@props(['cupon'])
<a href="{{ route('cupones.show',$cupon) }}" class="block rounded-lg border hover:shadow p-4">
  <h3 class="font-semibold text-lg">{{ $cupon->titulo }}</h3>
  <p class="text-sm text-slate-600 mt-1 line-clamp-2">{{ $cupon->descripcion }}</p>
  <div class="mt-3 flex items-end gap-2">
    <span class="text-slate-400 line-through">${{ number_format($cupon->precio_original,2) }}</span>
    <span class="text-xl font-bold">${{ number_format($cupon->precio_descuento,2) }}</span>
  </div>
  <div class="mt-2 text-xs text-slate-500">Stock: {{ $cupon->stock }}</div>
</a>
