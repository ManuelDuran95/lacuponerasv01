<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::create('cupon_categoria', function (Blueprint $table) {
        $table->foreignId('cupon_id')->constrained('cupones')->cascadeOnDelete();
        $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
        $table->primary(['cupon_id','categoria_id']);
    });
}
public function down(): void {
    Schema::dropIfExists('cupon_categoria');
}

};
