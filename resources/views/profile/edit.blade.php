@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Mi perfil</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 max-w-lg">
      @csrf
      @method('PATCH')

      <div>
        <label class="block text-sm font-medium text-slate-700">Nombre</label>
        <input name="name" value="{{ old('name', $user->name) }}" required
               class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
      </div>

      <div>
        <label class="block text-sm font-medium text-slate-700">Correo</label>
        <input name="email" type="email" value="{{ old('email', $user->email) }}" required
               class="mt-1 block w-full rounded-md border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
      </div>

      <button class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
        Guardar
      </button>
    </form>
  </div>

  <div class="rounded-xl border border-rose-200 bg-rose-50 p-6 shadow-sm">
    <h2 class="text-lg font-semibold mb-2 text-rose-800">Eliminar cuenta</h2>
    <p class="text-sm text-rose-900">Esta acción no se puede deshacer.</p>

    <form method="POST" action="{{ route('profile.destroy') }}" class="mt-3 space-y-3">
      @csrf
      @method('DELETE')
      <input name="password" type="password" placeholder="Confirma tu contraseña" required
             class="block w-full rounded-md border-rose-300 shadow-sm focus:border-rose-500 focus:ring-rose-500">
      <button class="inline-flex items-center rounded-lg bg-rose-600 px-4 py-2 text-white hover:bg-rose-700">
        Eliminar cuenta
      </button>
    </form>
  </div>
</div>
@endsection
