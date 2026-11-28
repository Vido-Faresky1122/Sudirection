<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Favorite;
use App\Models\History;
use App\Models\Place;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Route;

class PlaceController extends Controller
{
    private function resolveImageUrl(?string $image): string
    {
        if (empty($image)) {
            return asset('assets/images/placeholder.png');
        }

        if (str_starts_with($image, 'http://') || str_starts_with($image, 'https://')) {
            return $image;
        }

        if (file_exists(public_path($image))) {
            return asset($image);
        }

        if (file_exists(public_path('storage/' . $image))) {
            return asset('storage/' . $image);
        }

        return asset($image);
    }

    public function index(Request $request)
    {
        $title = 'Places - Sudirection';
        $user = auth()->user();
        $countryId = $request->query('country_id');
        $baseUrl = Route::has('places.index')
            ? route('places.index', [], false)
            : $request->getPathInfo();

        $selectedCountry = $countryId ? Country::find($countryId) : null;

        // AJAX Load More Countries (Filter)
        if (($request->ajax() || $request->wantsJson()) && $request->query('section') === 'countries') {
            $countries = Country::withCount('places')
                ->orderBy('name')
                ->paginate(4, ['*'], 'countries_page');

            return response()->json([
                'data' => $countries->getCollection()->map(function ($country) use ($baseUrl, $countryId) {
                    $isActive = $countryId && (string) $countryId === (string) $country->id;

                    return [
                        'id' => $country->id,
                        'name' => $country->name,
                        'tagline' => $country->tagline ?? '',
                        'places_count' => $country->places_count,
                        'image_url' => $this->resolveImageUrl($country->image),
                        'is_active' => $isActive,
                        'filter_url' => $isActive
                            ? $baseUrl
                            : $baseUrl . '?country_id=' . $country->id,
                    ];
                })->values(),
                'has_more' => $countries->hasMorePages(),
                'next_page' => $countries->currentPage() + 1,
            ]);
        }

        // AJAX Load More Places
        if (($request->ajax() || $request->wantsJson()) && $request->query('section') === 'places') {
            $places = Place::with('country')
                ->when($countryId, fn($q) => $q->where('country_id', $countryId))
                ->latest()
                ->paginate(4, ['*'], 'places_page');

            return response()->json([
                'data' => $places->getCollection()->map(fn($place) => [
                    'id' => $place->id,
                    'name' => $place->name,
                    'tagline' => $place->tagline ?? '',
                    'country_name' => $place->country->name ?? '-',
                    'description' => $place->description ?? '',
                    'image_url' => $place->image ? $this->resolveImageUrl($place->image) : null,
                    'show_url' => route('places.show', $place->id),
                ])->values(),
                'has_more' => $places->hasMorePages(),
                'next_page' => $places->currentPage() + 1,
            ]);
        }

        // Load halaman awal
        $countries = Country::withCount('places')
            ->orderBy('name')
            ->paginate(4, ['*'], 'countries_page')
            ->withQueryString();

        $places = Place::with('country')
            ->when($countryId, fn($q) => $q->where('country_id', $countryId))
            ->latest()
            ->paginate(4, ['*'], 'places_page')
            ->withQueryString();

        return view('places.index', [
            'title' => $title,
            'user' => $user,
            'countries' => $countries,
            'places' => $places,
            'countryId' => $countryId,
            'selectedCountry' => $selectedCountry,
            'baseUrl' => $baseUrl,
        ]);
    }

    public function create()
    {
        $countries = Country::select('id', 'name')->get();
        $title = 'Create Place - Sudirection';

        return view('places.create', [
            'title' => $title,
            'countries' => $countries
        ]);
    }

    public function store(Request $request)
    {
        $validatedRequest = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'tagline' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
        ]);

        if ($request->hasFile('image')) {
            $validatedRequest['image'] = $request->file('image')->store('places', 'public');
        }

        Place::create($validatedRequest);

        return redirect()->route('places.index');
    }

    public function show($id)
    {
        $place = Place::with('country')->findOrFail($id);

        $isFavorited = false;

        if (auth()->check()) {
            History::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'place_id' => $place->id,
                    'accomodation_id' => null,
                ],
                [
                    'viewed_at' => now(),
                ]
            );

            $isFavorited = Favorite::where('user_id', auth()->id())
                ->where('place_id', $place->id)
                ->exists();
        }

        $relatedPlaces = Place::with('country')
            ->where('id', '!=', $place->id)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('places.show', [
            'title' => $place->name . ' - Sudirection',
            'user' => auth()->user(),
            'place' => $place,
            'isFavorited' => $isFavorited,
            'relatedPlaces' => $relatedPlaces,
        ]);
    }

    public function edit($id)
    {
        $place = Place::findOrFail($id);
        $countries = Country::select('id', 'name')->get();
        $title = 'Edit Place - Sudirection';

        return view('places.edit', [
            'title' => $title,
            'countries' => $countries,
            'place' => $place
        ]);
    }

    public function update(Request $request, $id)
    {
        $place = Place::findOrFail($id);

        $validatedRequest = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'tagline' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($place->image && Storage::disk('public')->exists($place->image)) {
                Storage::disk('public')->delete($place->image);
            }

            $validatedRequest['image'] = $request->file('image')->store('places', 'public');
        } else {
            unset($validatedRequest['image']);
        }

        $place->update($validatedRequest);

        return redirect()->route('places.index');
    }

    public function destroy($id)
    {
        $place = Place::findOrFail($id);

        if ($place->image && Storage::disk('public')->exists($place->image)) {
            Storage::disk('public')->delete($place->image);
        }

        $place->delete();

        return redirect()->route('places.index');
    }
}
