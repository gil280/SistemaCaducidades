<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->string('nombre', 100)->unique();
            $table->text('descripcion')->nullable();
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->foreignId('categoria_id')
                ->constrained('categorias')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('nombre', 150);
            $table->string('codigo_barras', 50)->unique();
            $table->decimal('precio', 10, 2);
        });

        Schema::table('caducidades', function (Blueprint $table) {
            $table->foreignId('producto_id')
                ->constrained('productos')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->date('fecha_caducidad');
            $table->unsignedInteger('cantidad');
        });
    }

    public function down(): void
    {
        Schema::table('caducidades', function (Blueprint $table) {
            $table->dropForeign(['producto_id']);
            $table->dropColumn([
                'producto_id',
                'fecha_caducidad',
                'cantidad',
            ]);
        });

        Schema::table('productos', function (Blueprint $table) {
            $table->dropForeign(['categoria_id']);
            $table->dropColumn([
                'categoria_id',
                'nombre',
                'codigo_barras',
                'precio',
            ]);
        });

        Schema::table('categorias', function (Blueprint $table) {
            $table->dropUnique(['nombre']);
            $table->dropColumn(['nombre', 'descripcion']);
        });
    }
};