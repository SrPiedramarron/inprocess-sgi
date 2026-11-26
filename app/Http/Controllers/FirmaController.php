<?php

namespace App\Http\Controllers;

use App\Models\Firma;
use App\Models\User;
use App\Services\Archivos;
use App\Services\Avisos;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * Firma virtual: cada firmante confirma con su contraseña. Se guarda fecha, IP, navegador y un sello SHA-256
 * que enlaza al firmante con la huella del contenido (título + detalle + archivo).
 */
class FirmaController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        $q = Firma::with('firmantes', 'solicitante')->latest();
        if (! $u->gestiona()) {
            $q->where(fn ($w) => $w->where('user_id', $u->id)->orWhereHas('firmantes', fn ($f) => $f->where('user_id', $u->id)));
        }
        $firmas = $q->get();
        $pendientes = $firmas->filter(fn ($f) => $f->firmantes->contains(fn ($x) => $x->user_id === $u->id && ! $x->firmado_en));

        return view('firmas.index', ['firmas' => $firmas, 'pendientes' => $pendientes]);
    }

    public function crear()
    {
        return view('firmas.form', ['usuarios' => User::where('activo', true)->orderBy('name')->get()]);
    }

    public function guardar(Request $r)
    {
        $d = $r->validate([
            'tipo' => ['required', Rule::in(array_keys(config('quantum.tipos_firma')))],
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:3000',
            'archivo' => 'nullable|'.Archivos::REGLA,
            'firmantes' => 'required|array|min:1',
            'firmantes.*' => 'integer|exists:users,id',
        ], ['firmantes.required' => 'Elige al menos un firmante.']);
        $firma = self::crearSolicitud($d['tipo'], $d['titulo'], $d['descripcion'] ?? null, $r->file('archivo'), $d['firmantes'], $r->user());

        return redirect("/firmas/{$firma->id}")->with('ok', 'Solicitud creada. Se avisó por correo a los firmantes.');
    }

    /** También la usa Capacitaciones para su registro de asistencia. */
    public static function crearSolicitud(string $tipo, string $titulo, ?string $descripcion, $archivo, array $firmantes, User $solicita): Firma
    {
        $a = $archivo ? Archivos::guardar($archivo, 'firmas') : null;
        $firma = DB::transaction(function () use ($tipo, $titulo, $descripcion, $a, $firmantes, $solicita) {
            $f = Firma::create([
                'tipo' => $tipo, 'titulo' => $titulo, 'descripcion' => $descripcion, 'user_id' => $solicita->id,
                'archivo_ruta' => $a['ruta'] ?? null, 'archivo_nombre' => $a['nombre'] ?? null, 'archivo_hash' => $a['hash'] ?? null,
                'huella' => hash('sha256', $titulo."\n".$descripcion."\n".($a['hash'] ?? '')),
            ]);
            foreach (array_unique($firmantes) as $uid) {
                $f->firmantes()->create(['user_id' => $uid]);
            }

            return $f;
        });
        Avisos::firmaSolicitada($firma->load('firmantes', 'solicitante'));

        return $firma;
    }

    public function mostrar(Request $r, Firma $firma)
    {
        $this->autorizar($r, $firma);
        $firma->load('firmantes', 'solicitante');

        return view('firmas.show', ['f' => $firma, 'mio' => $firma->firmantes->first(fn ($x) => $x->user_id === $r->user()->id)]);
    }

    public function firmar(Request $r, Firma $firma)
    {
        $r->validate(['password' => 'required', 'acepto' => 'accepted'], ['acepto.accepted' => 'Marca la casilla para confirmar que revisaste el documento.']);
        if (! Hash::check($r->password, $r->user()->password)) {
            return back()->withErrors(['password' => 'La contraseña no es correcta.']);
        }
        $firma->load('firmantes');
        $fila = $firma->firmantes->first(fn ($x) => $x->user_id === $r->user()->id);
        abort_unless($fila, 403);
        if ($fila->firmado_en) {
            return back()->with('ok', 'Ya habías firmado este documento.');
        }
        $ahora = now();
        $fila->update([
            'firmado_en' => $ahora, 'ip' => $r->ip(), 'agente' => substr((string) $r->userAgent(), 0, 250),
            'sello' => hash('sha256', $firma->huella.'|'.$fila->user_id.'|'.$ahora->toIso8601String()),
        ]);
        $firma->load('firmantes');
        if ($firma->firmantes->every(fn ($x) => $x->firmado_en)) {
            $firma->update(['estado' => 'completa']);
            Avisos::firmaCompleta($firma);
        }

        return back()->with('ok', 'Firmaste el documento.');
    }

    public function archivo(Request $r, Firma $firma)
    {
        $this->autorizar($r, $firma);
        abort_unless($firma->archivo_ruta && Storage::disk('local')->exists($firma->archivo_ruta), 404);

        return Storage::disk('local')->download($firma->archivo_ruta, $firma->archivo_nombre);
    }

    public function constancia(Request $r, Firma $firma)
    {
        $this->autorizar($r, $firma);
        $firma->load('firmantes', 'solicitante');
        $pdf = new Dompdf(['isRemoteEnabled' => false]);
        $pdf->loadHtml(view('firmas.constancia', ['f' => $firma])->render());
        $pdf->setPaper('A4');
        $pdf->render();

        return response($pdf->output(), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'inline; filename="constancia-firmas-'.$firma->id.'.pdf"']);
    }

    private function autorizar(Request $r, Firma $firma): void
    {
        $u = $r->user();
        abort_unless($u->gestiona() || $firma->user_id === $u->id || $firma->firmantes()->where('user_id', $u->id)->exists(), 403);
    }
}
