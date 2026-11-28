<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('places')]
#[Fillable(['name', 'country_id', 'description', 'image', 'tagline'])]

class Place extends Model
{
    public function accommodations(): HasMany
    {
        return $this->hasMany(Accomodation::class, 'place_id', 'id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class, 'place_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(History::class, 'place_id');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites', 'place_id', 'user_id');
    }

    public function viewedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'histories', 'place_id', 'user_id')
            ->withPivot('viewed_at');
    }
}
