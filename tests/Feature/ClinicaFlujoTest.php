<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClinicaFlujoTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_inicio_requiere_sesion_y_dirige_al_rol(): void
    {
        $this->get(route('inicio'))->assertRedirect(route('login'));
        $usuario = User::factory()->create(['rol' => 'administrador']);
        $this->post(route('login.entrar'), ['correo' => $usuario->correo, 'contrasena' => 'Password123!'])
            ->assertRedirect(route('inicio'));
        $this->assertAuthenticatedAs($usuario);
        $this->get('/')->assertRedirect(route('inicio'));
        $this->get(route('inicio'))->assertRedirect(route('inicio.administrador'));
        $this->get(route('inicio.administrador'))->assertOk()->assertSee('Resumen de la clínica');
    }

    public function test_recepcion_registra_paciente_y_cita_y_medico_finaliza_consulta(): void
    {
        $recepcion = User::factory()->create(['rol' => 'recepcion']);
        $medico = User::factory()->create(['rol' => 'medico']);
        $this->actingAs($recepcion)->post(route('pacientes.store'), [
            'nombre' => 'Ana', 'apellido_paterno' => 'López', 'fecha_nacimiento' => '1990-05-10',
            'telefono' => '5551234567',
        ])->assertRedirect();

        $paciente = Paciente::firstOrFail();
        $this->assertSame('EXP-000001', $paciente->numero_expediente);
        $inicio = now()->addDay()->setTime(10, 0);
        $this->post(route('citas.store'), [
            'paciente_id' => $paciente->id, 'medico_id' => $medico->id,
            'fecha_hora_inicio' => $inicio->format('Y-m-d H:i:s'),
            'fecha_hora_fin' => $inicio->copy()->addMinutes(30)->format('Y-m-d H:i:s'),
            'motivo_breve' => 'Revisión',
        ])->assertRedirect(route('citas.index'));

        $cita = Cita::firstOrFail();
        $this->post(route('citas.store'), [
            'paciente_id' => $paciente->id, 'medico_id' => $medico->id,
            'fecha_hora_inicio' => $inicio->format('Y-m-d H:i:s'),
            'fecha_hora_fin' => $inicio->copy()->addMinutes(30)->format('Y-m-d H:i:s'),
        ])->assertSessionHasErrors('fecha_hora_inicio');

        $this->actingAs($medico)->patch(route('citas.iniciar', $cita))
            ->assertRedirect(route('consultas.create', $cita));
        $this->assertDatabaseHas('citas', ['id' => $cita->id, 'estado' => 'en_atencion']);
        $this->get(route('consultas.create', $cita))->assertOk();
        $this->post(route('consultas.store', $cita), [
            'motivo_consulta' => 'Revisión', 'diagnostico' => 'Nota de prueba',
            'temperatura' => '36.5',
        ])->assertRedirect();

        $this->assertDatabaseHas('citas', ['id' => $cita->id, 'estado' => 'finalizada']);
        $this->assertDatabaseHas('consultas', ['paciente_id' => $paciente->id, 'diagnostico' => 'Nota de prueba']);
        $this->assertDatabaseHas('signos_vitales', ['temperatura' => 36.5]);
        $this->actingAs($recepcion)->get(route('pacientes.show', $paciente))
            ->assertOk()->assertDontSee('Nota de prueba');
    }

    public function test_no_se_agenda_una_cita_encimada_con_el_formato_del_navegador(): void
    {
        $recepcion = User::factory()->create(['rol' => 'recepcion']);
        $medico = User::factory()->create(['rol' => 'medico']);
        $paciente = Paciente::create(['clinica_id' => $recepcion->clinica_id, 'nombre' => 'Rosa', 'apellido_paterno' => 'Díaz', 'fecha_nacimiento' => '1992-07-15']);
        $inicio = now()->addDay()->setTime(10, 0);
        $datosCita = ['paciente_id' => $paciente->id, 'medico_id' => $medico->id];

        $this->actingAs($recepcion)->post(route('citas.store'), $datosCita + [
            'fecha_hora_inicio' => $inicio->format('Y-m-d\TH:i'),
            'fecha_hora_fin' => $inicio->copy()->addMinutes(30)->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('citas.index'));

        $this->post(route('citas.store'), $datosCita + [
            'fecha_hora_inicio' => $inicio->copy()->addMinutes(15)->format('Y-m-d\TH:i'),
            'fecha_hora_fin' => $inicio->copy()->addMinutes(45)->format('Y-m-d\TH:i'),
        ])->assertSessionHasErrors('fecha_hora_inicio');

        $this->post(route('citas.store'), $datosCita + [
            'fecha_hora_inicio' => $inicio->copy()->addMinutes(30)->format('Y-m-d\TH:i'),
            'fecha_hora_fin' => $inicio->copy()->addMinutes(60)->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('citas.index'));

        $this->assertSame(2, Cita::count());
    }

    public function test_los_roles_impiden_acceder_a_secciones_ajenas(): void
    {
        $recepcion = User::factory()->create(['rol' => 'recepcion']);
        $medico = User::factory()->create(['rol' => 'medico']);
        $this->actingAs($recepcion)->get(route('usuarios.index'))->assertForbidden();
        $this->actingAs($recepcion)->get(route('inicio.medico'))->assertForbidden();
        $this->actingAs($medico)->get(route('pacientes.create'))->assertForbidden();
        $this->actingAs($medico)->get(route('inicio.medico'))->assertOk();
    }

    public function test_un_medico_no_puede_iniciar_la_cita_de_otro_medico(): void
    {
        $recepcion = User::factory()->create(['rol' => 'recepcion']);
        $medicoAsignado = User::factory()->create(['rol' => 'medico']);
        $otroMedico = User::factory()->create(['rol' => 'medico']);
        $paciente = Paciente::create(['clinica_id' => $recepcion->clinica_id, 'nombre' => 'Luis', 'apellido_paterno' => 'Pérez', 'fecha_nacimiento' => '1985-03-20']);
        $cita = Cita::create([
            'clinica_id' => $recepcion->clinica_id, 'paciente_id' => $paciente->id, 'medico_id' => $medicoAsignado->id, 'creado_por_id' => $recepcion->id,
            'fecha_hora_inicio' => now()->addDay(), 'fecha_hora_fin' => now()->addDay()->addMinutes(30),
            'estado' => 'programada',
        ]);

        $this->actingAs($otroMedico)->patch(route('citas.iniciar', $cita))->assertForbidden();
        $this->assertDatabaseHas('citas', ['id' => $cita->id, 'estado' => 'programada']);

        $this->actingAs($medicoAsignado)->patch(route('citas.iniciar', $cita))
            ->assertRedirect(route('consultas.create', $cita));
        $this->assertDatabaseHas('citas', ['id' => $cita->id, 'estado' => 'en_atencion']);
    }

    public function test_administrador_puede_crear_usuario_y_una_cuenta_inactiva_no_ingresa(): void
    {
        $administrador = User::factory()->create(['rol' => 'administrador']);
        $this->actingAs($administrador)->post(route('usuarios.store'), [
            'nombre' => 'Médico nuevo', 'correo' => 'nuevo@clinica.test',
            'contrasena' => 'NuevaClave123!', 'rol' => 'medico', 'activo' => 0,
        ])->assertRedirect(route('usuarios.index'));

        $this->assertDatabaseHas('usuarios', ['correo' => 'nuevo@clinica.test', 'rol' => 'medico', 'activo' => 0]);
        $this->post(route('salir'))->assertRedirect(route('login'));
        $this->post(route('login.entrar'), ['correo' => 'nuevo@clinica.test', 'contrasena' => 'NuevaClave123!'])
            ->assertSessionHasErrors('correo');
        $this->assertGuest();
    }
}
