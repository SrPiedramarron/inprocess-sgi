<?php

namespace App\Services;

use App\Models\Caso;
use App\Models\Documento;
use App\Models\DocumentoVersion;
use App\Models\Firma;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/** Correos automáticos (HTML con la marca + versión en texto). Con MAIL_MAILER=log se escriben en storage/logs. */
class Avisos
{
    /**
     * @param  Collection<int,User>  $usuarios
     * @param  array{titulo:string,intro:string,detalles?:array<string,string>,boton?:array{texto:string,url:string}}  $datos
     */
    public static function enviar(iterable $usuarios, string $asunto, array $datos): void
    {
        foreach (collect($usuarios)->unique('id') as $u) {
            try {
                Mail::send(['html' => 'emails.aviso', 'text' => 'emails.aviso-texto'], $datos, fn ($m) => $m->to($u->email)->subject($asunto));
            } catch (\Throwable $e) {
                Log::error("No se pudo enviar '$asunto' a {$u->email}: ".$e->getMessage());
            }
        }
    }

    public static function enlaceClave(User $u, string $token, bool $nuevo): void
    {
        $url = url("/restablecer/$token?email=".urlencode($u->email));
        $datos = [
            'titulo' => $nuevo ? 'Bienvenido al sistema de gestión' : 'Crea tu nueva contraseña',
            'intro' => $nuevo
                ? "Hola {$u->name}, se creó tu usuario en el sistema de gestión de Quantum Calibraciones. Crea tu contraseña con el botón; el enlace vale 24 horas."
                : "Hola {$u->name}, recibimos una solicitud para crear una contraseña nueva. El enlace vale 24 horas; si no la pediste, ignora este correo.",
            'detalles' => array_filter(['Usuario' => $u->email, 'Roles' => collect($u->roles())->map(fn ($r) => config("quantum.roles.$r.nombre", $r))->join(', ')]),
            'boton' => ['texto' => 'Crear mi contraseña', 'url' => $url],
        ];
        Mail::send(['html' => 'emails.aviso', 'text' => 'emails.aviso-texto'], $datos, fn ($m) => $m->to($u->email)->subject($nuevo ? 'Tu usuario de Quantum Gestión' : 'Nueva contraseña · Quantum Gestión'));
    }

    /** Documento nuevo o versión nueva: avisa al área, a los gestores y (si es general) a todos. */
    public static function cambioDocumento(Documento $d, DocumentoVersion $v, bool $nuevo): void
    {
        $area = config("quantum.areas.{$d->area}", $d->area);
        self::enviar(User::delArea($d->area), ($nuevo ? 'Nuevo documento: ' : 'Documento actualizado: ').trim("{$d->codigo} {$d->titulo}"), [
            'titulo' => $nuevo ? 'Nuevo documento publicado' : 'Se actualizó un documento',
            'intro' => $nuevo ? 'Se publicó un documento nuevo en el sistema de gestión.' : 'Hay una nueva versión vigente. Deja de usar la anterior.',
            'detalles' => array_filter([
                'Documento' => trim("{$d->codigo} {$d->titulo}"),
                'Área' => $area,
                'Tipo' => $d->es_matriz ? 'Matriz' : (config("quantum.tipos_documento.{$d->tipo}") ?? $d->tipo),
                'Versión' => $v->version,
                'Vigente desde' => $v->fecha_vigencia->format('d/m/Y'),
                '¿Qué cambió?' => $v->cambios,
            ]),
            'boton' => ['texto' => 'Ver el documento', 'url' => url("/documentos/{$d->id}")],
        ]);
    }

    public static function firmaSolicitada(Firma $f): void
    {
        self::enviar($f->firmantes->pluck('usuario')->filter(), 'Tu firma es requerida: '.$f->titulo, [
            'titulo' => 'Firma pendiente',
            'intro' => "{$f->solicitante?->name} te pide firmar un documento de forma virtual.",
            'detalles' => array_filter(['Documento' => $f->titulo, 'Tipo' => config("quantum.tipos_firma.{$f->tipo}") ?? $f->tipo, 'Detalle' => $f->descripcion]),
            'boton' => ['texto' => 'Revisar y firmar', 'url' => url("/firmas/{$f->id}")],
        ]);
    }

    public static function firmaCompleta(Firma $f): void
    {
        if ($f->solicitante) {
            self::enviar([$f->solicitante], 'Firmas completas: '.$f->titulo, [
                'titulo' => 'Todos firmaron',
                'intro' => 'Se completaron las firmas del documento.',
                'detalles' => ['Documento' => $f->titulo, 'Firmantes' => $f->firmantes->count()],
                'boton' => ['texto' => 'Ver la constancia', 'url' => url("/firmas/{$f->id}")],
            ]);
        }
    }

    public static function casoNuevo(Caso $c): void
    {
        $tipo = $c->tipo === 'tnc' ? 'Trabajo no conforme' : 'Queja';
        $dest = User::conRol('calidad')->merge(User::conRol('admin'));
        if ($c->responsable) {
            $dest->push($c->responsable);
        }
        self::enviar($dest, "$tipo {$c->codigo}: {$c->titulo}", [
            'titulo' => "$tipo registrado: {$c->codigo}",
            'intro' => $c->responsable ? "Se asignó a {$c->responsable->name} para su tratamiento." : 'Falta asignar un responsable para su tratamiento.',
            'detalles' => array_filter(['Asunto' => $c->titulo, 'Área' => config("quantum.areas.{$c->area}"), 'Cliente' => $c->cliente, 'Descripción' => $c->descripcion, 'Fecha límite' => $c->fecha_limite?->format('d/m/Y')]),
            'boton' => ['texto' => 'Ver y dar tratamiento', 'url' => url('/'.($c->tipo === 'tnc' ? 'tnc' : 'quejas')."/{$c->id}")],
        ]);
    }
}
