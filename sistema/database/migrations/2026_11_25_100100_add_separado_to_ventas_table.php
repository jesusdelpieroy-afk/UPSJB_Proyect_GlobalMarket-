<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            // El encargado aparta los productos del pedido pagado antes de que el cliente llegue a la tienda
            $table->dateTime('separado_at')->nullable()->after('entregado_por');
            $table->foreignId('separado_por')->nullable()->after('separado_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('separado_por');
            $table->dropColumn('separado_at');
        });
    }
};
