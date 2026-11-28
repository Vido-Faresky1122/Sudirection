<?php

namespace App\Http\Controllers;

use App\Models\Accomodation;
use App\Models\Place;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $accommodations = Accomodation::latest()->take(6)->get();
        $places = Place::with('country')->latest()->take(6)->get();
        $title = 'Sudirection - Home';

        return view('landing', [
            'title' => $title,
            'accommodations' => $accommodations,
            'places' => $places
        ]);
    }
}
