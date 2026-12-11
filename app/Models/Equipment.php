<?php

namespace App\Models;

use App\Enums\EquipmentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property EquipmentStatus $status
 * @property-read string $status_label
 * @property-read string $status_color
 * @property-read \App\Models\Category|null $category
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Equipment available()
 * @method static \Illuminate\Database\Eloquent\Builder|Equipment byCategory(int $categoryId)
 */
class Equipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'equipments';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'serial_number',
        'brand',
        'model',
        'status',
        'quantity',
        'min_quantity',
        'is_consumable',
        'photo',
        'notes',
        'acquisition_date',
        'warranty_until',
    ];

    protected function casts(): array
    {
        return [
            'status' => EquipmentStatus::class,
            'is_consumable' => 'boolean',
            'quantity' => 'integer',
            'min_quantity' => 'integer',
            'acquisition_date' => 'date',
            'warranty_until' => 'date',
        ];
    }

    // ── Relationships ────────────────────────────────────

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function kits(): BelongsToMany
    {
        return $this->belongsToMany(Kit::class, 'kit_items')
            ->withPivot('quantity', 'is_optional', 'options', 'notes')
            ->withTimestamps();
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
        return $query->where('status', EquipmentStatus::Available)
                     ->where('quantity', '>', 0);
    }

    public function scopeByCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByStatus(Builder $query, string|EquipmentStatus $status): Builder
    {
        return $query->where('status', $status);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('serial_number', 'like', "%{$term}%")
              ->orWhere('brand', 'like', "%{$term}%")
              ->orWhere('model', 'like', "%{$term}%");
        });
    }

    // ── Status helpers ───────────────────────────────────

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

    // ── Accessors (retrocompatibilidade com views via $equipment->status_label) ──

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
