<?php

namespace App\Models;

use App\Enums\RoleSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'slug' => RoleSlug::class,
        ];
    }

    // ── Relationships ────────────────────────────────────

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    // ── Helpers ──────────────────────────────────────────

    public function isRoot(): bool
    {
        return $this->slug === RoleSlug::Root;
    }

    public function isAdmin(): bool
    {
        return $this->slug === RoleSlug::Admin;
    }

    public function isGestor(): bool
    {
        return $this->slug === RoleSlug::Gestor;
    }

    public function isUser(): bool
    {
        return $this->slug === RoleSlug::User;
    }
}
