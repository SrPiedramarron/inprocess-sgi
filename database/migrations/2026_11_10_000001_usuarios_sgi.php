<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('rol')->default('colaborador'); // lista separada por comas
            $t->string('areas')->nullable();            // áreas a las que pertenece (avisos de cambios)
            $t->boolean('activo')->default(true);
            $t->dateTime('ultimo_acceso')->nullable();
            $t->boolean('cambiar_clave')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['rol', 'areas', 'activo', 'ultimo_acceso', 'cambiar_clave']));
    }
};
