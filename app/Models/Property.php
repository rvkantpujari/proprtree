<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $property_name
 * @property string $property_display_name
 * @property string $property_slug
 * @property string $random_slug_key
 * @property int $total_units
 * @property string $street
 * @property string $landmark
 * @property string $city
 * @property string $state
 * @property int $country_id
 * @property string $description
 */
#[Fillable(['property_name', 'property_display_name', 'property_slug', 'random_slug_key', 'total_units', 'street', 'landmark', 'city', 'state', 'country_id', 'description'])]
class Property extends Model
{
    use SoftDeletes;

    protected static function booted(): void
    {
        static::updating(function (Property $property) {

            if ($property->isDirty('country_id')) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'country_id' => 'You cannot change the country of an existing property.',
                ]);
            }
        });
    }

    public static function generateUniqueSlugKey(string $countryCode): string
    {
        $countryCode = strtoupper($countryCode);

        do {
            $key = $countryCode . strtolower(bin2hex(random_bytes(16)));
        } while (
            self::withTrashed()
            ->where('random_slug_key', $key)
            ->exists()
        );

        return $key;
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(
            Country::class,
            'country_id',
            'id'
        );
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }
}
