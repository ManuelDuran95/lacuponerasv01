<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void {
    Schema::create('canjes', function (Blueprint $table) {
        $table->id();
        $table->foreignId('compra_id')->constrained('compras')->cascadeOnDelete();
        $table->foreignId('cupon_id')->constrained('cupones')->cascadeOnDelete();
        $table->string('codigo')->unique();
        $table->timestamp('redeemed_at')->nullable()->index();
        $table->foreignId('redeemed_by')->nullable()->constrained('users')->nullOnDelete(); // owner EMPRESA
        $table->timestamps();

        $table->unique('compra_id'); // un canje por compra
        $table->index(['cupon_id']);
    });
}
public function down(): void {
    Schema::dropIfExists('canjes');
}

};
