<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentos', function (Blueprint $t) {
            $t->id();
            $t->string('area');
            $t->string('tipo');
            $t->boolean('es_matriz')->default(false);
            $t->string('codigo')->nullable();
            $t->string('titulo');
            $t->text('descripcion')->nullable();
            $t->boolean('vigente')->default(true);
            $t->timestamps();
            $t->index(['es_matriz', 'area']);
        });

        Schema::create('documento_versiones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('documento_id')->constrained()->cascadeOnDelete();
            $t->string('version');
            $t->date('fecha_vigencia');
            $t->text('cambios')->nullable();
            $t->string('archivo_ruta');
            $t->string('archivo_nombre');
            $t->string('archivo_hash', 64);
            $t->unsignedBigInteger('archivo_tamano')->default(0);
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('firmas', function (Blueprint $t) {
            $t->id();
            $t->string('tipo');
            $t->string('titulo');
            $t->text('descripcion')->nullable();
            $t->string('archivo_ruta')->nullable();
            $t->string('archivo_nombre')->nullable();
            $t->string('archivo_hash', 64)->nullable();
            $t->string('huella', 64); // SHA-256 del contenido: título + descripción + hash del archivo
            $t->string('estado')->default('pendiente'); // pendiente | completa
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('firma_firmantes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('firma_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->dateTime('firmado_en')->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('agente', 255)->nullable();
            $t->string('sello', 64)->nullable(); // SHA-256(huella|usuario|fecha)
            $t->timestamps();
            $t->unique(['firma_id', 'user_id']);
        });

        Schema::create('capacitaciones', function (Blueprint $t) {
            $t->id();
            $t->string('tema');
            $t->string('area');
            $t->date('fecha');
            $t->decimal('horas', 4, 1)->nullable();
            $t->string('instructor')->nullable();
            $t->text('descripcion')->nullable();
            $t->foreignId('firma_id')->nullable()->constrained('firmas')->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('objetivos', function (Blueprint $t) {
            $t->id();
            $t->string('area');
            $t->string('nombre');
            $t->text('descripcion')->nullable();
            $t->string('indicador')->nullable();
            $t->decimal('meta', 12, 2);
            $t->string('unidad', 20)->nullable();
            $t->string('sentido')->default('mayor'); // mayor: se cumple con valor >= meta; menor: valor <= meta
            $t->string('frecuencia');
            $t->unsignedSmallInteger('anio');
            $t->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $t->boolean('activo')->default(true);
            $t->timestamps();
        });

        Schema::create('objetivo_mediciones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('objetivo_id')->constrained()->cascadeOnDelete();
            $t->string('periodo', 12);
            $t->decimal('valor', 12, 2);
            $t->text('observacion')->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
            $t->unique(['objetivo_id', 'periodo']);
        });

        Schema::create('casos', function (Blueprint $t) {
            $t->id();
            $t->string('tipo'); // tnc | queja
            $t->string('codigo')->unique();
            $t->date('fecha');
            $t->string('area')->nullable();
            $t->string('titulo');
            $t->text('descripcion');
            $t->string('cliente')->nullable();
            $t->string('contacto')->nullable();
            $t->string('detectado_por')->nullable();
            $t->text('contencion')->nullable();
            $t->text('causa')->nullable();
            $t->text('accion')->nullable();
            $t->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $t->date('fecha_limite')->nullable();
            $t->string('estado')->default('abierto');
            $t->text('respuesta')->nullable();
            $t->date('fecha_cierre')->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
            $t->index(['tipo', 'estado']);
        });

        Schema::create('caso_seguimientos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('caso_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->text('texto');
            $t->string('estado')->nullable();
            $t->timestamps();
        });

        Schema::create('encuestas', function (Blueprint $t) {
            $t->id();
            $t->date('fecha');
            $t->string('cliente');
            $t->string('contacto')->nullable();
            $t->string('servicio')->nullable();
            $t->unsignedTinyInteger('calidad')->nullable();
            $t->unsignedTinyInteger('plazo')->nullable();
            $t->unsignedTinyInteger('atencion')->nullable();
            $t->unsignedTinyInteger('recomendaria')->nullable();
            $t->text('comentarios')->nullable();
            $t->string('origen')->default('manual'); // manual | web
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });

        // Archivos adjuntos de casos, capacitaciones y encuestas (privados, se sirven con sesión).
        Schema::create('adjuntos', function (Blueprint $t) {
            $t->id();
            $t->morphs('adjuntable');
            $t->string('nombre');
            $t->string('ruta');
            $t->unsignedBigInteger('tamano')->default(0);
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['adjuntos', 'encuestas', 'caso_seguimientos', 'casos', 'objetivo_mediciones', 'objetivos', 'capacitaciones', 'firma_firmantes', 'firmas', 'documento_versiones', 'documentos'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
