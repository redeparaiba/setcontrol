<?php

namespace App\Models;

use App\Enums\EquipmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'color',
        'description',
        'status',
        'return_same_day',
        'photo',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => EquipmentStatus::class,
            'return_same_day' => 'boolean',
        ];
    }

    // ── Relationships ────────────────────────────────────

    public function equipments(): BelongsToMany
    {
        return $this->belongsToMany(Equipment::class, 'kit_items')
            ->withPivot('quantity', 'is_optional', 'options', 'notes')
            ->withTimestamps();
    }

    public function items(): HasMany
    {
        return $this->hasMany(KitItem::class);
    }

    public function reservations(): MorphMany
    {
        return $this->morphMany(Reservation::class, 'reservable');
    }

    public function issueReports(): MorphMany
    {
        return $this->morphMany(IssueReport::class, 'reportable');
    }

    // ── Scopes ───────────────────────────────────────────

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', EquipmentStatus::Available);
    }

    public function scopeByStatus(Builder $query, string|EquipmentStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    // ── Status helpers (delegam ao Enum, eliminando duplicacao) ──

    public function isAvailable(): bool
    {
        return $this->status === EquipmentStatus::Available;
    }

    public function isInUse(): bool
    {
        return $this->status === EquipmentStatus::InUse;
    }

    public function isInMaintenance(): bool
    {
        return $this->status === EquipmentStatus::Maintenance;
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
