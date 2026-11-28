<?php

namespace App\Http\Controllers;

use App\Models\History;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function destroy(Request $request, $id)
    {
        $history = History::where('user_id', auth()->id())
            ->findOrFail($id);

        $history->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Riwayat berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Riwayat berhasil dihapus.');
    }

    public function clear(Request $request)
    {
        History::where('user_id', auth()->id())->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Semua riwayat berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Semua riwayat berhasil dihapus.');
    }
}