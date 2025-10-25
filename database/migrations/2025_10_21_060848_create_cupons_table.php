<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::create('cupones', function (Blueprint $table) {
        $table->id();
        $table->foreignId('empresa_id')->constrained('empresas')->cascadeOnDelete();
        $table->string('titulo');
        $table->string('slug')->unique();
        $table->text('descripcion')->nullable();
        $table->decimal('precio_original',10,2);
        $table->decimal('precio_descuento',10,2)->index();
        $table->unsignedInteger('stock')->default(0)->index();
        $table->dateTime('fecha_inicio')->index();
        $table->dateTime('fecha_fin')->index();
        $table->boolean('activo')->default(true)->index();
        $table->text('terms')->nullable();
        $table->timestamps();

        $table->index(['empresa_id','activo']);
    });
}
public function down(): void {
    Schema::dropIfExists('cupones');
}

};
