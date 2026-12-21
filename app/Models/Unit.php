<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $property_id
 * @property string $unit_name
 * @property string $unit_number
 * @property int|null $bedrooms
 * @property float|null $bathrooms
 * @property string $status
 * @property string $rental_status
 * @property string|null $description
 */
#[Fillable([
    'property_id',
    'unit_name',
    'unit_number',
    'bedrooms',
    'bathrooms',
    'status',
    'rental_status',
    'description',
])]
class Unit extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'bedrooms' => 'integer',
            'bathrooms' => 'decimal:1',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class, 'property_id', 'id');
    }
}
