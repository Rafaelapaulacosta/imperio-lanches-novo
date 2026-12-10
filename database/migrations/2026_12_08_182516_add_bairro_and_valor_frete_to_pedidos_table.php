<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->foreignId('bairro_id')
                ->nullable()
                ->constrained('bairros');

            $table->decimal('valor_frete', 10, 2)
                ->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('pedidos', function (Blueprint $table) {
            $table->dropForeign(['bairro_id']);
            $table->dropColumn(['bairro_id', 'valor_frete']);
        });
    }
};