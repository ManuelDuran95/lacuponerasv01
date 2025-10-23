<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void {
    Schema::create('empresas', function (Blueprint $table) {
        $table->id();
        $table->string('nombre');
        $table->string('slug')->unique();
        $table->text('descripcion')->nullable();
        $table->string('telefono', 30)->nullable()->index();
        $table->string('sitio_web')->nullable();
        $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
        $table->timestamps();

        $table->index(['owner_id']);
    });
}
public function down(): void {
    Schema::dropIfExists('empresas');
}

};
