<?php

namespace Tests\Feature;

use App\Models\Caso;
use App\Models\Documento;
use App\Models\Firma;
use App\Models\Objetivo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SgiTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $rol, array $areas = []): User
    {
        static $n = 0;
        $u = new User(['name' => "U$rol".++$n, 'email' => "u$n@x.pe", 'password' => 'Clave12345']);
        $u->forceFill(['rol' => $rol, 'areas' => implode(',', $areas)])->save();

        return $u;
    }

    public function test_documento_publicar_y_nueva_version_avisa_al_area(): void
    {
        Storage::fake('local');
        $g = $this->usuario('calidad');
        $lab = $this->usuario('colaborador', ['laboratorio']);
        $otro = $this->usuario('colaborador', ['comercial']);

        $this->actingAs($g)->post('/documentos', ['area' => 'laboratorio', 'tipo' => 'procedimiento', 'codigo' => 'PRO-01', 'titulo' => 'Calibración', 'version' => '1', 'fecha_vigencia' => '2026-11-10', 'archivo' => UploadedFile::fake()->create('p.pdf', 50, 'application/pdf'), 'notificar' => 1])->assertRedirect();
        $d = Documento::first();
        $this->actingAs($g)->post("/documentos/{$d->id}/version", ['version' => '2', 'fecha_vigencia' => '2026-11-11', 'cambios' => 'Se corrigió el punto 4', 'archivo' => UploadedFile::fake()->create('p2.pdf', 50, 'application/pdf'), 'notificar' => 1])->assertSessionHasNoErrors();

        $this->assertSame(2, $d->versiones()->count());
        $this->actingAs($lab)->get("/documentos/{$d->id}")->assertOk()->assertSee('Se corrigió el punto 4');
        $this->actingAs($lab)->get('/documentos?area=laboratorio')->assertOk()->assertSee('Calibración');
        $this->actingAs($lab)->get('/documentos/version/'.$d->actual->id.'/descargar')->assertOk();
        $this->actingAs($lab)->get('/documentos/nuevo')->assertForbidden();
        // 2 publicaciones × (gestor + usuario del área); el de comercial no recibe
        $this->assertCount(4, app('mailer')->getSymfonyTransport()->messages());
        $this->assertTrue($otro->activo);
    }

    public function test_matriz_y_listados(): void
    {
        Storage::fake('local');
        $g = $this->usuario('calidad');
        $this->actingAs($g)->post('/documentos', ['es_matriz' => 1, 'area' => 'general', 'titulo' => 'Matriz de riesgos', 'version' => '1', 'fecha_vigencia' => '2026-11-10', 'archivo' => UploadedFile::fake()->create('m.xlsx', 20), 'notificar' => 0])->assertRedirect();
        $this->actingAs($g)->get('/matrices')->assertOk()->assertSee('Matriz de riesgos');
        $this->actingAs($g)->get('/documentos')->assertOk()->assertDontSee('Matriz de riesgos');
    }

    public function test_firma_virtual_con_contrasena(): void
    {
        $g = $this->usuario('calidad');
        $a = $this->usuario('colaborador');
        $this->actingAs($g)->post('/firmas', ['tipo' => 'compromiso', 'titulo' => 'Compromiso', 'firmantes' => [$a->id]])->assertRedirect();
        $f = Firma::first();

        $this->actingAs($a)->post("/firmas/{$f->id}/firmar", ['password' => 'mala', 'acepto' => 1])->assertSessionHasErrors('password');
        $this->actingAs($a)->post("/firmas/{$f->id}/firmar", ['password' => 'Clave12345', 'acepto' => 1])->assertSessionHasNoErrors();
        $this->assertSame('completa', $f->fresh()->estado);
        $this->actingAs($a)->get("/firmas/{$f->id}/constancia")->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->actingAs($this->usuario('colaborador'))->get("/firmas/{$f->id}")->assertForbidden();
    }

    public function test_capacitacion_crea_registro_de_asistencia(): void
    {
        $g = $this->usuario('calidad');
        $a = $this->usuario('colaborador');
        $this->actingAs($g)->post('/capacitaciones', ['tema' => 'ISO 17025', 'area' => 'general', 'fecha' => '2026-11-10', 'asistentes' => [$a->id]])->assertRedirect();
        $this->assertSame(1, Firma::where('tipo', 'asistencia')->count());
        $this->actingAs($g)->get('/capacitaciones/1')->assertOk()->assertSee('ISO 17025');
    }

    public function test_objetivos_periodos_y_medicion(): void
    {
        $g = $this->usuario('calidad');
        $r = $this->usuario('colaborador');
        $this->actingAs($g)->post('/objetivos', ['area' => 'laboratorio', 'nombre' => 'Entregas a tiempo', 'meta' => 95, 'unidad' => '%', 'sentido' => 'mayor', 'frecuencia' => 'mensual', 'anio' => now()->year, 'responsable_id' => $r->id])->assertRedirect();
        $o = Objetivo::first();
        $mes = now()->subMonth()->format('Y-m');
        if (now()->month > 1) {
            $this->assertGreaterThan(0, $o->fresh()->pendientes());
            $this->actingAs($r)->post("/objetivos/{$o->id}/medir", ['periodo' => $mes, 'valor' => 97])->assertSessionHasNoErrors();
            $this->assertSame('cumple', collect($o->fresh()->load('mediciones')->periodos())->firstWhere('clave', $mes)['estado']);
        }
        $this->actingAs($this->usuario('colaborador'))->post("/objetivos/{$o->id}/medir", ['periodo' => now()->format('Y-m'), 'valor' => 1])->assertForbidden();
        $this->actingAs($r)->get('/objetivos')->assertOk()->assertSee('Entregas a tiempo');
        $this->artisan('sgi:recordatorios')->assertSuccessful();
    }

    public function test_tnc_y_queja_flujo(): void
    {
        Storage::fake('local');
        $c = $this->usuario('colaborador');
        $this->actingAs($c)->post('/tnc', ['fecha' => '2026-11-10', 'titulo' => 'Manómetro dañado', 'descripcion' => 'Llegó roto', 'responsable_id' => $c->id, 'adjuntos' => [UploadedFile::fake()->image('f.jpg')]])->assertRedirect();
        $this->actingAs($c)->post('/quejas', ['fecha' => '2026-11-10', 'titulo' => 'Demora', 'descripcion' => 'Tardó', 'cliente' => 'ACME'])->assertRedirect();
        $this->assertSame(['TNC-'.now()->year.'-001', 'QJ-'.now()->year.'-001'], Caso::orderBy('id')->pluck('codigo')->all());
        $q = Caso::where('tipo', 'queja')->first();
        $this->actingAs($c)->post("/quejas/{$q->id}/tratar", ['estado' => 'cerrado'])->assertSessionHasErrors('respuesta');
        $this->actingAs($c)->post("/quejas/{$q->id}/tratar", ['estado' => 'cerrado', 'respuesta' => 'Se pidió disculpas'])->assertSessionHasNoErrors();
        $this->assertNotNull($q->fresh()->fecha_cierre);
        $this->actingAs($c)->post("/quejas/{$q->id}/seguimiento", ['texto' => 'ok'])->assertSessionHasNoErrors();
        $this->actingAs($c)->get("/quejas/{$q->id}")->assertOk();
        $this->actingAs($c)->get('/tnc')->assertOk()->assertSee('Manómetro dañado');
        $this->actingAs($c)->get('/tnc/1')->assertOk();
        $consulta = $this->usuario('consulta');
        $this->actingAs($consulta)->get('/tnc')->assertOk();
        $this->actingAs($consulta)->post('/tnc', [])->assertForbidden();
    }

    public function test_encuesta_publica_y_listado(): void
    {
        $this->get('/inicio')->assertRedirect('/login');
        $this->get('/encuesta')->assertOk();
        $this->post('/encuesta', ['cliente' => 'ACME', 'calidad' => 5, 'plazo' => 4, 'atencion' => 5, 'recomendaria' => 5])->assertRedirect('/encuesta/gracias');
        $this->post('/encuesta', ['sitio_web' => 'bot', 'cliente' => 'Spam'])->assertRedirect('/encuesta/gracias');
        $this->assertDatabaseCount('encuestas', 1);
        $u = $this->usuario('calidad');
        $this->actingAs($u)->get('/encuestas')->assertOk()->assertSee('ACME');
        $this->actingAs($u)->get('/encuestas/1')->assertOk();
        $this->actingAs($u)->get('/inicio')->assertOk();

    }

    public function test_usuarios_solo_admin(): void
    {
        $this->actingAs($this->usuario('calidad'))->get('/usuarios')->assertForbidden();
        $a = $this->usuario('admin');
        $this->actingAs($a)->get('/usuarios')->assertOk();
        $this->actingAs($a)->get('/usuarios/nuevo')->assertOk();
        $this->actingAs($a)->post('/usuarios', ['name' => 'Ana', 'email' => 'ana@x.pe', 'roles' => ['colaborador'], 'areas' => ['laboratorio']])->assertRedirect('/usuarios');
        $this->actingAs($a)->get('/usuarios/'.User::where('email', 'ana@x.pe')->value('id').'/editar')->assertOk();
    }
}
