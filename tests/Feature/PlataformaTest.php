<?php

namespace Tests\Feature;

use App\Models\AdministradorPlataforma;
use App\Models\Bitacora;
use App\Models\Cita;
use App\Models\Clinica;
use App\Models\Consulta;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlataformaTest extends TestCase
{
    use RefreshDatabase;

    private function clinicaConPersonal(string $nombre): array
    {
        $clinica = Clinica::factory()->create(['nombre' => $nombre]);
        $roles = [];
        foreach (array_keys(User::ROLES) as $rol) {
            $roles[$rol] = User::factory()->create(['clinica_id' => $clinica->id, 'rol' => $rol]);
        }

        return [$clinica, $roles];
    }

    public function test_una_clinica_se_registra_con_su_administrador(): void
    {
        $this->post(route('registro.guardar'), [
            'clinica_nombre' => 'Clínica San Rafael', 'nombre' => 'Laura Méndez', 'correo' => 'laura@sanrafael.test',
            'contrasena' => 'Segura12345', 'contrasena_confirmation' => 'Segura12345', 'acepto' => '1',
        ])->assertRedirect(route('inicio.administrador'));

        $clinica = Clinica::where('nombre', 'Clínica San Rafael')->firstOrFail();
        $this->assertSame('gratuito', $clinica->plan);
        $this->assertSame('clinica-san-rafael', $clinica->slug);
        $administrador = User::where('correo', 'laura@sanrafael.test')->firstOrFail();
        $this->assertSame('administrador', $administrador->rol);
        $this->assertSame($clinica->id, $administrador->clinica_id);
        $this->assertAuthenticatedAs($administrador);
        $this->get(route('inicio.administrador'))->assertOk()->assertSee('Primeros pasos')->assertSee('Clínica San Rafael');
    }

    public function test_el_registro_exige_aceptar_terminos_y_correo_unico(): void
    {
        User::factory()->create(['correo' => 'ocupado@test.mx']);
        $this->post(route('registro.guardar'), [
            'clinica_nombre' => 'X', 'nombre' => 'Y', 'correo' => 'ocupado@test.mx',
            'contrasena' => 'Segura12345', 'contrasena_confirmation' => 'Segura12345',
        ])->assertSessionHasErrors(['correo', 'acepto']);
        $this->assertSame(1, Clinica::count());
    }

    public function test_cada_clinica_solo_ve_su_propia_informacion(): void
    {
        [$clinicaA, $a] = $this->clinicaConPersonal('Clínica A');
        [$clinicaB, $b] = $this->clinicaConPersonal('Clínica B');

        $this->actingAs($a['recepcion'])->post(route('pacientes.store'), ['nombre' => 'Paciente', 'apellido_paterno' => 'DeA', 'fecha_nacimiento' => '1990-01-01']);
        $this->actingAs($b['recepcion'])->post(route('pacientes.store'), ['nombre' => 'Paciente', 'apellido_paterno' => 'DeB', 'fecha_nacimiento' => '1990-01-01']);
        $pacienteA = Paciente::withoutGlobalScopes()->where('apellido_paterno', 'DeA')->firstOrFail();
        $pacienteB = Paciente::withoutGlobalScopes()->where('apellido_paterno', 'DeB')->firstOrFail();

        // Cada clínica numera sus expedientes desde 1.
        $this->assertSame('EXP-000001', $pacienteA->numero_expediente);
        $this->assertSame('EXP-000001', $pacienteB->numero_expediente);

        $this->actingAs($a['recepcion'])->get(route('pacientes.index'))->assertSee('DeA')->assertDontSee('DeB');
        $this->actingAs($a['recepcion'])->get(route('pacientes.show', $pacienteB))->assertNotFound();
        $this->actingAs($a['medico'])->get(route('pacientes.show', $pacienteB))->assertNotFound();
        $this->actingAs($a['administrador'])->get(route('usuarios.edit', $b['medico']))->assertNotFound();
        $this->actingAs($a['administrador'])->get(route('usuarios.index'))->assertDontSee($b['medico']->correo);

        // No se puede agendar con un paciente ni con un médico de otra clínica.
        $inicio = now()->addDay()->setTime(9, 0);
        $this->actingAs($a['recepcion'])->post(route('citas.store'), [
            'paciente_id' => $pacienteB->id, 'medico_id' => $b['medico']->id,
            'fecha_hora_inicio' => $inicio, 'fecha_hora_fin' => $inicio->copy()->addMinutes(30),
        ])->assertSessionHasErrors(['paciente_id', 'medico_id']);
        $this->assertSame(0, Cita::withoutGlobalScopes()->count());
    }

    public function test_el_plan_gratuito_limita_pacientes_y_medicos(): void
    {
        config(['planes.planes.gratuito.limites.pacientes' => 1, 'planes.planes.gratuito.limites.medicos' => 1]);
        [, $personal] = $this->clinicaConPersonal('Clínica Limitada');

        $datos = ['nombre' => 'Uno', 'apellido_paterno' => 'Prueba', 'fecha_nacimiento' => '1990-01-01'];
        $this->actingAs($personal['recepcion'])->post(route('pacientes.store'), $datos)->assertRedirect();
        $this->post(route('pacientes.store'), ['nombre' => 'Dos'] + $datos)->assertSessionHasErrors('nombre');
        $this->assertSame(1, Paciente::count());

        $this->actingAs($personal['administrador'])->post(route('usuarios.store'), [
            'nombre' => 'Otro médico', 'correo' => 'otro@test.mx', 'contrasena' => 'Clave12345', 'rol' => 'medico', 'activo' => 1,
        ])->assertSessionHasErrors('rol');
        $this->assertDatabaseMissing('usuarios', ['correo' => 'otro@test.mx']);

        // Una cuenta inactiva no consume cupo.
        $this->post(route('usuarios.store'), [
            'nombre' => 'Otro médico', 'correo' => 'otro@test.mx', 'contrasena' => 'Clave12345', 'rol' => 'medico', 'activo' => 0,
        ])->assertRedirect(route('usuarios.index'));
    }

    public function test_el_panel_de_la_plataforma_requiere_su_propia_cuenta(): void
    {
        [$clinica, $personal] = $this->clinicaConPersonal('Clínica Norte');
        $this->get(route('plataforma.panel'))->assertRedirect(route('plataforma.login'));
        $this->actingAs($personal['administrador'])->get(route('plataforma.panel'))->assertRedirect(route('plataforma.login'));

        $dueno = AdministradorPlataforma::create(['nombre' => 'Dueño', 'correo' => 'dueno@plataforma.test', 'contrasena' => 'Clave123456']);
        $this->post(route('plataforma.login.entrar'), ['correo' => 'dueno@plataforma.test', 'contrasena' => 'Clave123456'])
            ->assertRedirect(route('plataforma.panel'));
        $this->assertAuthenticatedAs($dueno, 'plataforma');

        $this->get(route('plataforma.panel'))->assertOk()->assertSee('Clínica Norte');
        $this->get(route('plataforma.clinicas.show', $clinica))->assertOk()->assertSee($personal['medico']->correo);
    }

    public function test_el_panel_de_la_plataforma_no_muestra_datos_de_pacientes(): void
    {
        [$clinica, $personal] = $this->clinicaConPersonal('Clínica Privada');
        Paciente::create(['clinica_id' => $clinica->id, 'nombre' => 'Ximena', 'apellido_paterno' => 'Confidencial', 'fecha_nacimiento' => '1980-01-01']);
        $dueno = AdministradorPlataforma::create(['nombre' => 'Dueño', 'correo' => 'dueno@plataforma.test', 'contrasena' => 'Clave123456']);

        $this->actingAs($dueno, 'plataforma')->get(route('plataforma.panel'))->assertOk()->assertDontSee('Confidencial');
        $this->get(route('plataforma.clinicas.show', $clinica))->assertOk()->assertDontSee('Confidencial');
        // La sesión de la plataforma no sirve para entrar al sistema de una clínica.
        $this->get(route('pacientes.index'))->assertRedirect(route('login'));
    }

    public function test_suspender_una_clinica_bloquea_a_su_personal(): void
    {
        [$clinica, $personal] = $this->clinicaConPersonal('Clínica Suspendida');
        $dueno = AdministradorPlataforma::create(['nombre' => 'Dueño', 'correo' => 'dueno@plataforma.test', 'contrasena' => 'Clave123456']);

        $this->actingAs($dueno, 'plataforma')->patch(route('plataforma.clinicas.update', $clinica), ['plan' => 'profesional', 'activa' => 0])->assertRedirect();
        $this->assertDatabaseHas('clinicas', ['id' => $clinica->id, 'plan' => 'profesional', 'activa' => 0]);

        $this->actingAs($personal['recepcion'])->get(route('pacientes.index'))->assertRedirect(route('login'));
        $this->post(route('login.entrar'), ['correo' => $personal['medico']->correo, 'contrasena' => 'Password123!'])
            ->assertSessionHasErrors('correo');
        $this->assertGuest('web');
    }

    public function test_la_receta_y_la_bitacora_registran_los_accesos(): void
    {
        [$clinica, $personal] = $this->clinicaConPersonal('Clínica Receta');
        $clinica->update(['direccion' => 'Av. Principal 10']);
        $personal['medico']->update(['cedula_profesional' => '7654321']);
        $paciente = Paciente::create(['clinica_id' => $clinica->id, 'nombre' => 'Mario', 'apellido_paterno' => 'Ruiz', 'fecha_nacimiento' => '1975-06-01']);
        $cita = Cita::create([
            'clinica_id' => $clinica->id, 'paciente_id' => $paciente->id, 'medico_id' => $personal['medico']->id,
            'creado_por_id' => $personal['recepcion']->id, 'fecha_hora_inicio' => now(), 'fecha_hora_fin' => now()->addMinutes(30), 'estado' => 'en_atencion',
        ]);
        $this->actingAs($personal['medico'])->post(route('consultas.store', $cita), [
            'motivo_consulta' => 'Dolor', 'diagnostico' => 'Faringitis', 'tratamiento' => 'Paracetamol 500 mg cada 8 h',
            'peso' => '80', 'talla' => '1.75',
        ])->assertRedirect();
        $consulta = Consulta::firstOrFail();

        $this->get(route('consultas.show', $consulta))->assertOk()->assertSee('26.1');
        $this->get(route('consultas.receta', $consulta))->assertOk()
            ->assertSee('Clínica Receta')->assertSee('Av. Principal 10')->assertSee('7654321')->assertSee('Paracetamol 500 mg cada 8 h');
        $this->get(route('pacientes.show', $paciente))->assertOk();

        $acciones = Bitacora::pluck('accion')->all();
        $this->assertContains('registrar_consulta', $acciones);
        $this->assertContains('imprimir_receta', $acciones);
        $this->assertContains('ver_expediente', $acciones);
        $this->actingAs($personal['administrador'])->get(route('bitacora.index'))->assertOk()->assertSee('Imprimió receta');
        $this->actingAs($personal['recepcion'])->get(route('bitacora.index'))->assertForbidden();
    }

    public function test_recepcion_marca_no_asistio_y_filtra_la_agenda(): void
    {
        [$clinica, $personal] = $this->clinicaConPersonal('Clínica Agenda');
        $paciente = Paciente::create(['clinica_id' => $clinica->id, 'nombre' => 'Ana', 'apellido_paterno' => 'Paz', 'fecha_nacimiento' => '1990-01-01']);
        $base = ['clinica_id' => $clinica->id, 'paciente_id' => $paciente->id, 'medico_id' => $personal['medico']->id, 'creado_por_id' => $personal['recepcion']->id, 'estado' => 'programada'];
        $pasada = Cita::create($base + ['fecha_hora_inicio' => now()->subHours(2), 'fecha_hora_fin' => now()->subHour(), 'motivo_breve' => 'Cita pasada']);
        $futura = Cita::create($base + ['fecha_hora_inicio' => now()->addDays(3), 'fecha_hora_fin' => now()->addDays(3)->addHour(), 'motivo_breve' => 'Cita futura']);

        $this->actingAs($personal['recepcion'])->patch(route('citas.no_asistio', $futura))->assertStatus(422);
        $this->patch(route('citas.no_asistio', $pasada))->assertRedirect();
        $this->assertDatabaseHas('citas', ['id' => $pasada->id, 'estado' => 'no_asistio']);

        $this->get(route('citas.index', ['estado' => 'no_asistio']))->assertSee('Cita pasada')->assertDontSee('Cita futura');
        $this->get(route('citas.index', ['fecha' => $futura->fecha_hora_inicio->toDateString()]))->assertSee('Cita futura')->assertDontSee('Cita pasada');
    }

    public function test_la_cuenta_de_la_plataforma_se_crea_desde_variables_de_entorno(): void
    {
        config(['plataforma.admin.correo' => 'dueno@plataforma.test', 'plataforma.admin.contrasena' => 'MuySegura12345']);
        $this->artisan('plataforma:crear-admin', ['--desde-entorno' => true])->assertSuccessful();
        $this->post(route('plataforma.login.entrar'), ['correo' => 'dueno@plataforma.test', 'contrasena' => 'MuySegura12345'])
            ->assertRedirect(route('plataforma.panel'));

        config(['plataforma.admin.contrasena' => 'corta']);
        $this->artisan('plataforma:crear-admin', ['--desde-entorno' => true])->assertFailed();
    }

    public function test_la_busqueda_de_pacientes_no_distingue_mayusculas(): void
    {
        [$clinica, $personal] = $this->clinicaConPersonal('Clínica Búsqueda');
        Paciente::create(['clinica_id' => $clinica->id, 'nombre' => 'Ana', 'apellido_paterno' => 'Robles', 'fecha_nacimiento' => '1990-01-01']);
        $this->actingAs($personal['recepcion'])->get(route('pacientes.index', ['buscar' => 'robles']))->assertSee('Robles');
    }
}
