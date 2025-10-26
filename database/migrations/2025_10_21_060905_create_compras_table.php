<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
    Schema::create('compras', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('cupon_id')->constrained('cupones')->cascadeOnDelete();
        $table->decimal('total',10,2);
        $table->enum('status',['PENDING','PAID'])->default('PAID')->index();
        $table->string('codigo')->unique(); // código entregado al cliente
        $table->timestamps();

        $table->index(['user_id','cupon_id','status']);
    });
}
public function down(): void {
    Schema::dropIfExists('compras');
}

};
