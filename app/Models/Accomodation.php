<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('accomodations')]
#[Fillable(['place_id', 'name', 'tagline', 'type', 'price', 'email', 'phone_number', 'image', 'description'])]

class Accomodation extends Model
{
    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class, 'place_id', 'id');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class, 'accommodation_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(History::class, 'accommodation_id');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites', 'accommodation_id', 'user_id');
    }

    public function viewedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'histories', 'accommodation_id', 'user_id')
            ->withPivot('viewed_at');
    }
}
