<?php

namespace App\Models;

use App\Enums\IssueSeverity;
use App\Enums\IssueStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $resolved_by
 * @property string $reportable_type
 * @property int $reportable_id
 * @property IssueStatus $status
 * @property IssueSeverity $severity
 * @property-read string $status_label
 * @property-read string $status_color
 * @property-read string $severity_label
 * @property-read string $severity_color
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Model|null $reportable
 *
 * @method static \Illuminate\Database\Eloquent\Builder|IssueReport open()
 * @method static \Illuminate\Database\Eloquent\Builder|IssueReport byStatus(\App\Enums\IssueStatus|string $status)
 */
class IssueReport extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'resolved_by',
        'reportable_type',
        'reportable_id',
        'title',
        'description',
        'severity',
        'status',
        'resolution',
        'set_maintenance',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => IssueStatus::class,
            'severity' => IssueSeverity::class,
            'set_maintenance' => 'boolean',
            'resolved_at' => 'datetime',
        ];
    }

    // ── Relationships ────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    // ── Scopes ───────────────────────────────────────────

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', [
            IssueStatus::Open,
            IssueStatus::InAnalysis,
            IssueStatus::InProgress,
        ]);
    }

    public function scopeResolved(Builder $query): Builder
    {
        return $query->whereIn('status', [
            IssueStatus::Resolved,
            IssueStatus::Closed,
        ]);
    }

    public function scopeByStatus(Builder $query, string|IssueStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeBySeverity(Builder $query, string|IssueSeverity $severity): Builder
    {
        return $query->where('severity', $severity);
    }

    // ── Status helpers ───────────────────────────────────

    public function isOpen(): bool
    {
        return $this->status->isOpen();
    }

    public function isResolved(): bool
    {
        return $this->status->isResolved();
    }

    /**
     * Status inicial "open" (aguardando aceitar/recusar no admin).
     * Diferente de isOpen(), que inclui in_analysis e in_progress.
     */
    public function isAwaitingTriage(): bool
    {
        return $this->status === IssueStatus::Open;
    }

    public function isStatusClosed(): bool
    {
        return $this->status === IssueStatus::Closed;
    }

    // ── Accessors ────────────────────────────────────────

    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status?->label() ?? 'Desconhecido',
        );
    }

    protected function statusColor(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->status?->color() ?? 'dark',
        );
    }

    protected function severityLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->severity?->label() ?? 'Desconhecida',
        );
    }

    protected function severityColor(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->severity?->color() ?? 'secondary',
        );
    }
}
