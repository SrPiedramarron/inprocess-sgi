<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = ['activo' => true, 'cambiar_clave' => false];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'activo' => 'boolean', 'cambiar_clave' => 'boolean', 'ultimo_acceso' => 'datetime'];
    }

    private static function lista(?string $s): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $s))));
    }

    public function roles(): array
    {
        return self::lista($this->attributes['rol'] ?? null);
    }

    public function areas(): array
    {
        return self::lista($this->attributes['areas'] ?? null);
    }

    public function es(string ...$roles): bool
    {
        return (bool) array_intersect($this->roles(), $roles);
    }

    /** Gestiona el sistema: sube documentos, define objetivos, programa capacitaciones… */
    public function gestiona(): bool
    {
        return $this->es('admin', 'calidad');
    }

    /** Puede registrar datos (todos salvo quien solo tiene Consulta). */
    public function escribe(): bool
    {
        return $this->es('admin', 'calidad', 'colaborador');
    }

    public static function conRol(string $rol)
    {
        return static::where('activo', true)->get()->filter(fn (self $u) => $u->es($rol));
    }

    /** Usuarios activos de un área, más quienes gestionan el sistema. 'general' = todos. */
    public static function delArea(string $area)
    {
        return static::where('activo', true)->get()->filter(fn (self $u) => $area === 'general' || $u->gestiona() || in_array($area, $u->areas(), true));
    }
}
