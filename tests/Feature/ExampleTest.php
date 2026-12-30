<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_ruta_raiz_redirige_a_login_sin_sesion(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/login');
    }

    public function test_pantalla_login_carga_correctamente(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_solicitante_no_puede_acceder_a_gestion_de_usuarios(): void
    {
        $response = $this->withSession([
            'usuario_id' => 999,
            'usuario_nombre' => 'Prueba Solicitante',
            'usuario_rol' => 'solicitante',
        ])->get('/usuarios');

        $response->assertStatus(403);
    }

    public function test_flujo_completo_de_creacion_y_resolucion_de_ticket(): void
    {
        $adminId = DB::table('usuarios')->insertGetId([
            'nombre' => 'Admin',
            'apellido' => 'Test',
            'distrito' => 'San Marcos',
            'correo_institucional' => 'admin.test@sansalvadorsur.gob.sv',
            'contrasena_hash' => Hash::make('Test1234*'),
            'rol' => 'administrador',
            'estado' => 'activo',
            'fecha_creacion' => now(),
            'fecha_de_actualizacion' => now(),
        ]);

        // 1. Crear ticket autenticado
                // 1. Crear ticket autenticado
        $resCrear = $this->withSession([
            'usuario_id' => $adminId,
            'usuario_nombre' => 'Admin Test',
            'usuario_rol' => 'administrador',
        ])->post(route('tickets.store'), [
            'categoria' => 'Hardware',
            'subcategoria' => 'Monitor',
            'prioridad' => 'alta',
            'asunto' => 'Prueba automatizada de soporte',
            'descripcion' => 'Verificando flujo funcional.',
            'distrito' => 'San Marcos',
            'edificio' => 'Edificio Central',
            'departamento_unidad' => 'TI',
            'ubicacion_exacta' => 'Escritorio 1',
        ]);

        $resCrear->assertRedirect('/');

        $ticket = DB::table('tickets')->where('asunto', 'Prueba automatizada de soporte')->first();
        $this->assertNotNull($ticket);

 // 2. Pasar ticket a en_proceso y verificar fecha_inicio_atencion
        $this->withSession([
            'usuario_id' => $adminId,
            'usuario_nombre' => 'Admin Test',
            'usuario_rol' => 'administrador',
        ])->post(route('tickets.estado', $ticket->id), [
            'estado' => 'en_proceso',
            'comentario' => 'Iniciando revisión técnica',
        ]);

        $ticketEnProceso = DB::table('tickets')->where('id', $ticket->id)->first();
        $this->assertEquals('en_proceso', $ticketEnProceso->estado);
        $this->assertNotNull($ticketEnProceso->fecha_inicio_atencion);
    }
}

