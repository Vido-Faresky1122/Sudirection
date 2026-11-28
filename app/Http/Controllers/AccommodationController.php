<?php

namespace App\Http\Controllers;

use App\Models\Accomodation;
use App\Models\Favorite;
use App\Models\History;
use App\Models\Place;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AccommodationController extends Controller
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
        $user = auth()->user();
        $title = 'Accommodations - Sudirection';
        $places = Place::orderBy('id', 'asc')->paginate(8, ['*'], 'places_page');

        if ($request->ajax() && $request->has('places_page')) {
            $items = $places->getCollection()->map(function ($place) {
                return [
                    'id' => $place->id,
                    'name' => $place->name,
                    'tagline' => $place->tagline ?? $place->description ?? '',
                    'image_url' => $this->resolveImageUrl($place->image),
                    'filter_url' => route('accommodations.index', ['place_id' => $place->id]),
                ];
            })->values();

            return response()->json([
                'data' => $items,
                'has_more' => $places->hasMorePages(),
                'next_page' => $places->currentPage() + 1,
            ]);
        }

        $accommodations = Accomodation::with('place')
            ->when($request->filled('place_id'), function ($query) use ($request) {
                $query->where('place_id', $request->place_id);
            })
            ->latest()
            ->paginate(6, ['*'], 'stays_page');

        if ($request->ajax() && $request->has('stays_page')) {
            $items = $accommodations->getCollection()->map(function ($accommodation) {
                return [
                    'id' => $accommodation->id,
                    'name' => $accommodation->name,
                    'location' => $accommodation->place->name ?? $accommodation->address ?? '-',
                    'type' => $accommodation->type,
                    'image_url' => match (true) {
                        empty($accommodation->image) => asset('assets/images/placeholder.png'),
                        file_exists(public_path($accommodation->image)) => asset($accommodation->image),
                        file_exists(public_path('storage/' . $accommodation->image)) => asset('storage/' . $accommodation->image),
                        default => $accommodation->image,
                    },
                    'show_url' => route('accommodations.show', $accommodation->id),
                ];
            })->values();

            return response()->json([
                'data' => $items,
                'has_more' => $accommodations->hasMorePages(),
                'next_page' => $accommodations->currentPage() + 1,
            ]);
        }

        return view('accommodations.index', [
            'title' => $title,
            'places' => $places,
            'accommodations' => $accommodations,
            'user' => $user,
        ]);
    }

    public function create()
    {
        $places = Place::select('id', 'name')->get();
        $title = 'Create Accommodation - Sudirection';

        return view('accommodations.create', [
            'title' => $title,
            'places' => $places,
        ]);
    }

    public function store(Request $request)
    {
        $validatedRequest = $request->validate([
            'place_id' => ['required', 'integer', 'exists:places,id'],
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:Hotel,Resort,Villas,Apartment'],
            'price' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg,webp'],
        ]);

        if ($request->hasFile('image')) {
            $validatedRequest['image'] = $request->file('image')->store('accommodations', 'public');
        }

        Accomodation::create($validatedRequest);

        return redirect()->route('accommodations.index');
    }

    public function show($id)
    {
        $accommodation = Accomodation::findOrFail($id);

        $isFavorited = false;

        if (auth()->check()) {
            History::updateOrCreate(
                [
                    'user_id' => auth()->id(),
                    'place_id' => null,
                    'accomodation_id' => $accommodation->id,
                ],
                [
                    'viewed_at' => now(),
                ]
            );

            $isFavorited = Favorite::where('user_id', auth()->id())
                ->where('accomodation_id', $accommodation->id)
                ->exists();
        }

        $relatedAccommodations = Accomodation::with('place')
            ->where('id', '!=', $accommodation->id)
            ->inRandomOrder()
            ->take(6)
            ->get();

        return view('accommodations.show', [
            'title' => $accommodation->name . ' - Sudirection',
            'user' => auth()->user(),
            'accommodation' => $accommodation,
            'isFavorited' => $isFavorited,
            'relatedAccommodations' => $relatedAccommodations,
        ]);
    }

    public function edit($id)
    {
        $accommodation = Accomodation::findOrFail($id);
        $places = Place::select('id', 'name')->get();
        $title = 'Edit Accommodation - Sudirection';

        return view('accommodations.edit', [
            'title' => $title,
            'accommodation' => $accommodation,
            'places' => $places
        ]);
    }

    public function update(Request $request, $id)
    {
        $accommodation = Accomodation::findOrFail($id);

        $validatedRequest = $request->validate([
            'place_id' => ['required', 'integer', 'exists:places,id'],
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:Hotel,Resort,Villas,Apartment'],
            'price' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($accommodation->image && Storage::disk('public')->exists($accommodation->image)) {
                Storage::disk('public')->delete($accommodation->image);
            }

            $validatedRequest['image'] = $request->file('image')->store('accommodations', 'public');
        } else {
            unset($validatedRequest['image']);
        }

        $accommodation->update($validatedRequest);

        return redirect()->route('accommodations.index');
    }

    public function destroy($id)
    {
        $accommodation = Accomodation::findOrFail($id);

        if ($accommodation->image && Storage::disk('public')->exists($accommodation->image)) {
            Storage::disk('public')->delete($accommodation->image);
        }

        $accommodation->delete();

        return redirect()->route('accommodations.index');
    }
}
