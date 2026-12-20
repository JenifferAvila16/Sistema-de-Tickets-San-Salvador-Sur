<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabla de Usuarios (14 campos institucionales)
        if (!Schema::hasTable('usuarios')) {
            Schema::create('usuarios', function (Blueprint $table) {
                $table->id();
                $table->string('nombre', 100);
                $table->string('apellido', 100);
                $table->string('cargo', 120)->nullable();
                $table->string('departamento_unidad', 120)->nullable();
                $table->string('distrito', 100);
                $table->string('correo_institucional', 150)->unique();
                $table->string('telefono', 30)->nullable();
                $table->string('nombre_solicitante', 100)->unique()->nullable();
                $table->string('contrasena_hash', 255);
                $table->string('rol', 30)->default('solicitante');
                $table->string('estado', 20)->default('activo');
                $table->timestamp('fecha_creacion')->useCurrent();
                $table->timestamp('fecha_de_actualizacion')->useCurrent();
            });

            DB::statement("ALTER TABLE usuarios ADD CONSTRAINT usuarios_rol_check CHECK (rol IN ('administrador', 'tecnico', 'solicitante'))");
        }

        // 2. Tabla de Tickets (con los 13 datos técnicos, asignación y trazabilidad de fechas)
        if (!Schema::hasTable('tickets')) {
            Schema::create('tickets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
                $table->foreignId('tecnico_id')->nullable()->constrained('usuarios')->onDelete('set null');
                $table->string('categoria', 100);
                $table->string('subcategoria', 100)->nullable();
                $table->string('prioridad', 30);
                $table->string('asunto', 200);
                $table->text('descripcion_detallada');
                $table->string('ubicacion', 255);
                $table->string('edificio', 120)->nullable();
                $table->string('departamento_unidad', 120)->nullable();
                $table->string('equipo_afectado', 120)->nullable();
                $table->string('tipo_equipo', 100)->nullable();
                $table->string('numero_inventario', 80)->nullable();
                $table->string('telefono_contacto', 30)->nullable();
                $table->string('estado', 30)->default('abierto');
                $table->timestamp('fecha_creacion')->useCurrent();
                $table->timestamp('fecha_asignacion')->nullable();
                $table->timestamp('fecha_inicio_atencion')->nullable();
                $table->timestamp('fecha_resolucion')->nullable();
                $table->timestamp('fecha_actualizacion')->useCurrent();
            });

            DB::statement("ALTER TABLE tickets DROP CONSTRAINT IF EXISTS generacion_tickets_estado_check");
            DB::statement("ALTER TABLE tickets ADD CONSTRAINT tickets_estado_check CHECK    (estado IN ('abierto', 'asignado', 'en_proceso', 'en_espera', 'pendiente', 'resuelto', 'cerrado', 'cancelado'))");
        }

        // 3. Tabla de Historial Cronológico
        if (!Schema::hasTable('tickets_historial')) {
            Schema::create('tickets_historial', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('tickets')->onDelete('cascade');
                $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
                $table->string('estado_anterior', 30);
                $table->string('estado_nuevo', 30);
                $table->text('comentario')->nullable();
                $table->timestamp('fecha_cambio')->useCurrent();
            });
        }

                // 4. Tabla de Archivos Adjuntos
        if (!Schema::hasTable('tickets_adjuntos')) {
            Schema::create('tickets_adjuntos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ticket_id')->constrained('tickets')->onDelete('cascade');
                $table->string('nombre_archivo', 255);
                $table->string('ruta_almacenamiento', 500);
                $table->string('tipo_mime', 100)->nullable();
                $table->bigInteger('tamano_bytes')->nullable();
                $table->timestamp('fecha_subida')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets_adjuntos');
        Schema::dropIfExists('tickets_historial');
        Schema::dropIfExists('tickets');
        Schema::dropIfExists('usuarios');
    }
};

