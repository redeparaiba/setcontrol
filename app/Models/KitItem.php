<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KitItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'kit_id',
        'equipment_id',
        'quantity',
        'is_optional',
        'options',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'is_optional' => 'boolean',
            'options' => 'array',
        ];
    }

    // ── Relationships ────────────────────────────────────

    public function kit(): BelongsTo
    {
        return $this->belongsTo(Kit::class);
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }
}
