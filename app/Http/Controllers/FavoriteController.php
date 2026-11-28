<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request)
    {
        $validated = $request->validate([
            'place_id' => [
                'nullable',
                'integer',
                'exists:places,id',
                'required_without:accomodation_id',
                'prohibits:accomodation_id',
            ],
            'accomodation_id' => [
                'nullable',
                'integer',
                'exists:accomodations,id',
                'required_without:place_id',
                'prohibits:place_id',
            ],
        ]);

        $match = [
            'user_id' => auth()->id(),
            'place_id' => $validated['place_id'] ?? null,
            'accomodation_id' => $validated['accomodation_id'] ?? null,
        ];

        $existing = Favorite::where($match)->first();

        if ($existing) {
            $existing->delete();
            $isFavorited = false;
            $message = 'Berhasil dihapus dari favorites.';
        } else {
            Favorite::create($match);
            $isFavorited = true;
            $message = 'Berhasil ditambahkan ke favorites.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'is_favorited' => $isFavorited,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function destroy(Request $request, $id)
    {
        $favorite = Favorite::where('user_id', auth()->id())
            ->findOrFail($id);

        $favorite->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Berhasil dihapus dari favorites.',
            ]);
        }

        return back()->with('success', 'Berhasil dihapus dari favorites.');
    }
}