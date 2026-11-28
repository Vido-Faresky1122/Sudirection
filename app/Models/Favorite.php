<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('favorites')]
#[Fillable(['user_id', 'place_id', 'accomodation_id'])]

class Favorite extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class, 'place_id', 'id');
    }

    public function accomodation(): BelongsTo
    {
        return $this->belongsTo(Accomodation::class, 'accomodation_id', 'id');
    }
}
