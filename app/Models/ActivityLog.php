<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'created_at' => 'datetime',
        ];
    }

    // ── Relationships ────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    // ── Scopes ───────────────────────────────────────────

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeByPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    // ── Action label/color mappings ──────────────────────

    private const ACTION_LABELS = [
        'login' => 'Login',
        'logout' => 'Logout',
        'reservation.confirm' => 'Confirmação',
        'reservation.checkout' => 'Retirada',
        'reservation.checkin' => 'Devolução',
        'reservation.cancel' => 'Cancelamento',
    ];

    private const SUFFIX_LABELS = [
        '.create' => 'Criação',
        '.update' => 'Atualização',
        '.update-status' => 'Atualização',
        '.delete' => 'Exclusão',
        '.activate' => 'Ativação',
        '.deactivate' => 'Desativação',
        '.accept' => 'Aceitação',
        '.reject' => 'Recusa',
        '.resolve' => 'Resolução',
        '.close' => 'Fechamento',
        '.reopen' => 'Reabertura',
    ];

    private const ACTION_COLORS = [
        'login' => 'info',
        'logout' => 'secondary',
        'reservation.confirm' => 'info',
        'reservation.checkout' => 'primary',
        'reservation.checkin' => 'success',
        'reservation.cancel' => 'warning',
    ];

    private const SUFFIX_COLORS = [
        '.create' => 'success',
        '.update' => 'warning',
        '.update-status' => 'warning',
        '.delete' => 'danger',
        '.activate' => 'success',
        '.deactivate' => 'secondary',
        '.accept' => 'success',
        '.reject' => 'danger',
        '.resolve' => 'success',
        '.close' => 'secondary',
        '.reopen' => 'warning',
    ];

    // ── Accessors ────────────────────────────────────────

    protected function actionLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->resolveMapping(self::ACTION_LABELS, self::SUFFIX_LABELS, 'label'),
        );
    }

    protected function actionColor(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->resolveMapping(self::ACTION_COLORS, self::SUFFIX_COLORS, 'color'),
        );
    }

    private function resolveMapping(array $exact, array $suffix, string $type): string
    {
        if (isset($exact[$this->action])) {
            return $exact[$this->action];
        }

        foreach ($suffix as $end => $value) {
            if (str_ends_with($this->action, $end)) {
                return $value;
            }
        }

        return $type === 'label'
            ? ucfirst(str_replace(['.', '-'], [' ', ' '], $this->action))
            : 'dark';
    }
}
