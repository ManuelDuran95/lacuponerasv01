<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Empresa;
use App\Models\Categoria;
use App\Models\Cupon;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DemoSeeder extends Seeder
{
     public function run(): void {
        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@demo.test',
            'password' => bcrypt('password'),
            'role' => 'ADMIN',
        ]);

        $owner = User::factory()->create([
            'name' => 'Empresa Demo',
            'email' => 'empresa@demo.test',
            'password' => bcrypt('password'),
            'role' => 'EMPRESA',
        ]);

        $cliente = User::factory()->create([
            'name' => 'Usuario Demo',
            'email' => 'usuario@demo.test',
            'password' => bcrypt('password'),
            'role' => 'USUARIO',
        ]);

        $empresa = Empresa::create([
            'nombre' => 'La Cuponera SV (Demo)',
            'slug' => Str::slug('La Cuponera SV (Demo)'),
            'descripcion' => 'Empresa de cupones demo',
            'telefono' => '7777-7777',
            'sitio_web' => 'https://demo.test',
            'owner_id' => $owner->id,
        ]);

        $cat1 = Categoria::create(['nombre' => 'Comida', 'slug' => 'comida']);
        $cat2 = Categoria::create(['nombre' => 'Entretenimiento', 'slug' => 'entretenimiento']);

        $cupon = Cupon::create([
            'empresa_id' => $empresa->id,
            'titulo' => '2x1 Pizza',
            'slug' => '2x1-pizza',
            'descripcion' => 'Promo 2x1 en pizzas medianas.',
            'precio_original' => 20.00,
            'precio_descuento' => 10.00,
            'stock' => 50,
            'fecha_inicio' => Carbon::now()->subDay(),
            'fecha_fin' => Carbon::now()->addMonth(),
            'activo' => true,
            'terms' => 'Válido de L-V. No acumulable.',
        ]);
        $cupon->categorias()->sync([$cat1->id, $cat2->id]);
    }
}
