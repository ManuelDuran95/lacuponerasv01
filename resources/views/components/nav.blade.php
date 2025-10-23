<nav class="bg-white border-b">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
    <a href="{{ route('home') }}" class="font-bold text-lg">La Cuponera SV</a>
    <div class="flex items-center gap-4">
      <a href="{{ route('cupones.index') }}" class="text-slate-700 hover:text-black">Cupones</a>

      @auth
        @if(auth()->user()->isEmpresa() || auth()->user()->isAdmin())
          <a href="{{ route('empresa.cupones.index') }}" class="text-slate-700 hover:text-black">Panel Empresa</a>
        @endif
        @if(auth()->user()->isAdmin())
          <a href="{{ route('admin.categorias.index') }}" class="text-slate-700 hover:text-black">Admin</a>
        @endif
        <a href="{{ route('dashboard') }}" class="text-slate-700 hover:text-black">Dashboard</a>
        <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
          <button class="px-3 py-1 rounded bg-slate-900 text-white">Salir</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="px-3 py-1 rounded bg-slate-900 text-white">Ingresar</a>
        <a href="{{ route('register') }}" class="px-3 py-1 rounded border">Registrarse</a>
      @endauth
    </div>
  </div>
</nav>
