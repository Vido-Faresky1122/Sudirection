<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class, 'user_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(History::class, 'user_id');
    }

    public function favoritePlaces(): BelongsToMany
    {
        return $this->belongsToMany(Place::class, 'favorites', 'user_id', 'place_id');
    }

    public function favoriteAccomodations(): BelongsToMany
    {
        return $this->belongsToMany(Accomodation::class, 'favorites', 'user_id', 'accomodation_id');
    }

    public function viewedPlaces(): BelongsToMany
    {
        return $this->belongsToMany(Place::class, 'histories', 'user_id', 'place_id')
            ->withPivot('viewed_at');
    }

    public function viewedAccomodations(): BelongsToMany
    {
        return $this->belongsToMany(Accomodation::class, 'histories', 'user_id', 'accomodation_id')
            ->withPivot('viewed_at');
    }
}
