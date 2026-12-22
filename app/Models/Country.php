<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $country_name
 * @property string $country_code
 * @property string|null $country_phone_code
 * @property string|null $country_currency_symbol
 */
#[Fillable(['country_name', 'country_code', 'country_phone_code', 'country_currency_symbol'])]
class Country extends Model
{
    use SoftDeletes;

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class, 'country_id', 'id');
    }
}
