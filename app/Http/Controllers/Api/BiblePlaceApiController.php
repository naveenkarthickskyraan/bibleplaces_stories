<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BiblePlace;
use Illuminate\Http\Request;

class BiblePlaceApiController extends Controller
{
    public function getPlaces(Request $request)
    {
        $request->validate([
            'search'    => 'nullable|string|max:100',
            'testament' => 'nullable|in:all,old,new',
        ]);

        $query = BiblePlace::where('status', 1);

        if ($request->filled('testament') && $request->testament !== 'all') {
            $query->where('testament', $request->testament);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . trim($request->search) . '%');
        }

        $places = $query->orderBy('sort_order')->orderBy('id')->get();

        $toList = fn($t) => $t ? array_values(array_filter(array_map('trim', explode("\n", $t)))) : [];

        $data = $places->map(function ($p) use ($toList) {
            $books = $toList($p->books);

            return [
                'id'                => $p->id,
                'title'             => $p->title,
                'short_description' => $p->short_description,
                'testament'         => $p->testament,
                'testament_label'   => $p->testament === 'old' ? 'Old Testaments' : 'New Testaments',
                'image'             => $p->image ? asset($p->image) : '',
                'overview'          => (string) $p->overview,
                'key_events'        => $toList($p->key_events),
                'key_people'        => $toList($p->key_people),
                'books'             => $books,
                'books_text'        => implode(', ', $books),
            ];
        })->values();

        return response()->json([
            'status'  => true,
            'message' => $data->isEmpty() ? 'No search result found' : 'Bible places fetched successfully',
            'data'    => $data,
        ]);
    }
}