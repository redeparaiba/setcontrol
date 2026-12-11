<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $user_id
 * @property string $reservable_type
 * @property int $reservable_id
 * @property ReservationStatus $status
 * @property \Illuminate\Support\Carbon|null $start_date
 * @property \Illuminate\Support\Carbon|null $end_date
 * @property-read string $status_label
 * @property-read string $status_color
 * @property-read \App\Models\User $user
 * @property-read \Illuminate\Database\Eloquent\Model|null $reservable
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Reservation active()
 * @method static \Illuminate\Database\Eloquent\Builder|Reservation byStatus(\App\Enums\ReservationStatus|string $status)
 */
class Reservation extends Model
{
    use HasFactory, SoftDeletes;

    /** Alias armazenado em reservable_type (morph customizado). */
    public const RESERVABLE_EQUIPMENT = 'equipment';

    public const RESERVABLE_KIT = 'kit';

    protected $fillable = [
        'user_id',
        'reservable_type',
        'reservable_id',
        'department',
        'purpose',
        'start_date',
        'end_date',
        'status',
        'notes',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
        'confirmed_at',
        'checkout_at',
        'returned_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => ReservationStatus::class,
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'cancelled_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'checkout_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    // ── Relationships ────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cancelledByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function reservable(): MorphTo
    {
        return $this->morphTo();
    }

    public function items(): HasMany
    {
        return $this->hasMany(ReservationItem::class);
    }

    // ── Type helpers ─────────────────────────────────────

    public function isKitReservation(): bool
    {
        return $this->reservable_type === self::RESERVABLE_KIT;
    }

    public function isEquipmentReservation(): bool
    {
        return $this->reservable_type === self::RESERVABLE_EQUIPMENT;
    }

    public function reservableTypeLabel(): string
    {
        return match ($this->reservable_type) {
            self::RESERVABLE_EQUIPMENT => 'Equipamento',
            self::RESERVABLE_KIT => 'Kit',
            default => '—',
        };
    }

    // ── Scopes ───────────────────────────────────────────

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [
            ReservationStatus::Pending,
            ReservationStatus::Confirmed,
            ReservationStatus::InUse,
        ]);
    }

    public function scopeByStatus(Builder $query, string|ReservationStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeByPeriod(Builder $query, $startDate, $endDate): Builder
    {
        return $query->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('start_date', [$startDate, $endDate])
              ->orWhereBetween('end_date', [$startDate, $endDate])
              ->orWhere(function ($q2) use ($startDate, $endDate) {
                  $q2->where('start_date', '<=', $startDate)
                     ->where('end_date', '>=', $endDate);
              });
        });
    }

    // ── Status helpers (delegam ao Enum) ─────────────────

    public function isPending(): bool
    {
        return $this->status === ReservationStatus::Pending;
    }

    public function isConfirmed(): bool
    {
        return $this->status === ReservationStatus::Confirmed;
    }

    public function isInUse(): bool
    {
        return $this->status === ReservationStatus::InUse;
    }

    public function isCompleted(): bool
    {
        return $this->status === ReservationStatus::Completed;
    }

    public function isCancelled(): bool
    {
        return $this->status === ReservationStatus::Cancelled;
    }

    public function canBeCancelled(): bool
    {
        return $this->status->isCancellable();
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
}
