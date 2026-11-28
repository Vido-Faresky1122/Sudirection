<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('places')]
#[Fillable(['name', 'country_id', 'description', 'image', 'tagline'])]

class Place extends Model
{
    public function accommodations()
    {
        return $this->hasMany(Accomodation::class, 'place_id', 'id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }
}
