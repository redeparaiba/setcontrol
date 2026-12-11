<?php

namespace App\Models;

use App\Enums\RoleSlug;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property int|null $role_id
 * @property string|null $google_id
 * @property string $name
 * @property string $email
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $last_login_at
 * @property-read \App\Models\Role|null $role
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Reservation> $reservations
 *
 * @method static \Illuminate\Database\Eloquent\Builder|User active()
 * @method static \Illuminate\Database\Eloquent\Builder|User byRole(string $slug)
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /** Role atribuída a novos usuários criados pelo login Google OAuth */
    public const DEFAULT_ROLE_ID = 3;

    protected $fillable = [
        'google_id',
        'role_id',
        'name',
        'email',
        'password',
        'avatar',
        'active',
        'last_login_at',
        'last_login_ip',
        'login_attempts',
        'locked_until',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
            'last_login_at' => 'datetime',
            'locked_until' => 'datetime',
        ];
    }

    protected function firstName(): Attribute
    {
        return Attribute::make(
            get: fn () => ucfirst(mb_strtolower(explode(' ', trim($this->name))[0])),
        );
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function issueReports(): HasMany
    {
        return $this->hasMany(IssueReport::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isRoot(): bool
    {
        return $this->role?->slug === RoleSlug::Root;
    }

    public function isAdmin(): bool
    {
        return $this->role?->slug === RoleSlug::Admin;
    }

    public function isGestor(): bool
    {
        return $this->role?->slug === RoleSlug::Gestor;
    }

    public function isUser(): bool
    {
        return $this->role?->slug === RoleSlug::User;
    }

    public function hasRole(string|RoleSlug ...$roles): bool
    {
        $slugs = array_map(
            fn ($r) => $r instanceof RoleSlug ? $r : RoleSlug::tryFrom($r),
            $roles,
        );

        return in_array($this->role?->slug, $slugs, true);
    }

    public function canManageUsers(): bool
    {
        return $this->isRoot();
    }

    public function canAccessAdmin(): bool
    {
        return $this->isRoot() || $this->isAdmin();
    }

    public function canAccessDashboard(): bool
    {
        return $this->canAccessAdmin() || $this->isGestor();
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    public function incrementLoginAttempts(): void
    {
        $this->increment('login_attempts');
        
        $maxAttempts = config('auth.max_login_attempts', 5);
        $lockoutDuration = config('auth.lockout_duration', 30);
        
        if ($this->login_attempts >= $maxAttempts) {
            $this->update([
                'locked_until' => now()->addMinutes($lockoutDuration),
            ]);
        }
    }

    public function resetLoginAttempts(): void
    {
        $this->update([
            'login_attempts' => 0,
            'locked_until' => null,
            'last_login_at' => now(),
            'last_login_ip' => request()->ip(),
        ]);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeByRole($query, string $roleSlug)
    {
        return $query->whereHas('role', fn($q) => $q->where('slug', $roleSlug));
    }

    public function defaultRoute(): string
    {
        if ($this->isGestor()) return 'gestor.dashboard';
        if ($this->canAccessAdmin()) return 'admin.dashboard';
        return 'home';
    }

    public function adminlte_profile_url(): string
    {
        return 'profile.edit';
    }

    public function adminlte_image(): ?string
    {
        return null;
    }

    public function adminlte_desc(): ?string
    {
        return $this->role?->name ?? 'Usuário';
    }
}
