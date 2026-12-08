<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supply extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const TYPES = [
        'tecido' => 'Tecido',
        'aviamento' => 'Aviamento',
        'calcado' => 'Material de calçado',
        'embalagem' => 'Embalagem',
    ];

    public const UNITS = [
        'm' => 'Metro (m)',
        'un' => 'Unidade (un)',
        'par' => 'Par',
        'kg' => 'Quilo (kg)',
        'rolo' => 'Rolo',
    ];

    protected $fillable = [
        'store_id',
        'name',
        'type',
        'unit',
        'quantity',
        'min_quantity',
        'unit_cost',
        'supplier',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'min_quantity' => 'decimal:3',
            'unit_cost' => 'decimal:2',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function isLowStock(): bool
    {
        return (float) $this->quantity <= (float) $this->min_quantity;
    }
}