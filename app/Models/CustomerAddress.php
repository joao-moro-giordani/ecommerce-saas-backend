<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerAddress extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'store_id',
        'customer_id',
        'label',
        'recipient_name',
        'phone',
        'postal_code',
        'country_code',
        'state',
        'city',
        'district',
        'street',
        'number',
        'complement',
        'reference',
        'is_default'
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean'
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}