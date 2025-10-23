<x-app-layout>
  <x-nav/>
  <div class="max-w-7xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold">Bienvenido a La Cuponera SV</h1>
    <p class="mt-2 text-slate-600">Encuentra ofertas y canjéalas fácilmente.</p>
    <a href="{{ route('cupones.index') }}" class="mt-4 inline-block px-5 py-2 bg-slate-900 text-white rounded">Ver cupones</a>
  </div>
</x-app-layout>
