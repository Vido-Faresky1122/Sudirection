<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\History;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private function resolveImage(?string $image, string $fallback): string
    {
        if (empty($image)) {
            return asset($fallback);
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

    public function show(Request $request, $id = null)
    {
        $user = $id ? User::findOrFail($id) : auth()->user();

        $tab = in_array($request->query('tab'), ['favorites', 'histories'], true)
            ? $request->query('tab')
            : 'favorites';

        $type = in_array($request->query('type'), ['accomodations', 'places'], true)
            ? $request->query('type')
            : 'accomodations';

        $modelClass = $tab === 'histories' ? History::class : Favorite::class;
        $orderColumn = $tab === 'histories' ? 'viewed_at' : 'id';

        if ($type === 'places') {
            $records = $modelClass::with('place.country')
                ->where('user_id', $user->id)
                ->whereNotNull('place_id')
                ->whereHas('place')
                ->orderByDesc($orderColumn)
                ->get();

            $favoritedPlaceIds = $tab === 'histories'
                ? Favorite::where('user_id', $user->id)
                    ->whereNotNull('place_id')
                    ->pluck('place_id')
                    ->all()
                : [];

            $items = $records->map(function ($record) use ($tab, $favoritedPlaceIds) {
                $place = $record->place;

                return [
                    'id' => $record->id,
                    'model_id' => $place->id,
                    'url' => route('places.show', $place->id),
                    'image' => $this->resolveImage($place->image, 'assets/images/dubai-land.png'),
                    'title' => $place->name,
                    'location' => $place->country->name ?? $place->tagline ?? '-',
                    'rating' => $place->rating ?? 0,
                    'isFavorite' => $tab === 'favorites' || in_array($place->id, $favoritedPlaceIds, true),
                ];
            })->values()->all();
        } else {
            $records = $modelClass::with('accomodation')
                ->where('user_id', $user->id)
                ->whereNotNull('accomodation_id')
                ->whereHas('accomodation')
                ->orderByDesc($orderColumn)
                ->get();

            $favoritedAccommodationIds = $tab === 'histories'
                ? Favorite::where('user_id', $user->id)
                    ->whereNotNull('accomodation_id')
                    ->pluck('accomodation_id')
                    ->all()
                : [];

            $items = $records->map(function ($record) use ($tab, $favoritedAccommodationIds) {
                $accommodation = $record->accomodation; // pastikan 1 huruf 'm'

                return [
                    'id' => $record->id,
                    'model_id' => $accommodation->id,
                    'url' => route('accommodations.show', $accommodation->id),
                    'image' => $this->resolveImage($accommodation->image, 'assets/images/accomm-land.png'),
                    'title' => $accommodation->name,
                    'location' => $accommodation->location ?? $accommodation->address ?? '-',
                    'rating' => $accommodation->rating ?? 0,
                    'isFavorite' => $tab === 'favorites' || in_array($accommodation->id, $favoritedAccommodationIds, true),
                ];
            })->values()->all();
        }

        return view('profile.users.index', [
            'title' => 'Profile - Sudirection',
            'user' => $user,
            'tab' => $tab,
            'type' => $type,
            'items' => $items,
        ]);
    }
}