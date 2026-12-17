<?php
namespace App\Http\Controllers;

use App\Models\BiblePlace;
use Illuminate\Http\Request;

class BiblePlaceController extends Controller
{
    private function clean($items): ?string
    {
        $items = is_array($items) ? $items : preg_split('/\r\n|\r|\n/', (string) $items);
        $lines = array_filter(array_map('trim', $items));
        return $lines ? implode("\n", $lines) : null;
    }
    public function index(Request $request)
    {
        $q = BiblePlace::query();
        if ($request->filled('search'))    $q->where('title', 'like', '%'.$request->search.'%');
        if ($request->filled('testament')) $q->where('testament', $request->testament);

        $places = $q->orderBy('sort_order')->orderBy('id')->paginate(20)->withQueryString();
        return view('admin.bible_places.index', compact('places'));
    }

    public function create()
    {
        return view('admin.bible_places.add');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        BiblePlace::create($data);
        return redirect('admin/bible_places')->with('message', 'Bible place added successfully');
    }

    public function edit($id)
    {
        $place = BiblePlace::findOrFail($id);
        return view('admin.bible_places.edit', compact('place'));
    }

    public function update(Request $request, $id)
    {
        $place = BiblePlace::findOrFail($id);
        $data  = $this->validated($request, false);
        $place->update($data);
        return redirect('admin/bible_places')->with('message', 'Bible place updated successfully');
    }

    public function destroy($id)
    {
        $place = BiblePlace::findOrFail($id);
        if ($place->image && file_exists(public_path($place->image))) {
            @unlink(public_path($place->image));
        }
        $place->delete();
        return redirect('admin/bible_places')->with('message', 'Bible place deleted successfully');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'testament'         => 'required|in:old,new',
            // 'image'             => ($imageRequired ? 'required' : 'nullable').'|image|mimes:jpg,jpeg,png,webp|max:2048',
            'overview'          => 'nullable|string',
            'sort_order'        => 'nullable|integer|min:0',
        ]);

        $data = [
            'title'             => $request->title,
            'short_description' => $request->short_description,
            'testament'         => $request->testament,
            'overview'          => $request->overview,
            'key_events' => $this->clean($request->key_events),
            'key_people' => $this->clean($request->key_people),
            'books'      => $this->clean($request->books),
            'sort_order'        => $request->sort_order ?? 0,
            'status' => (int) $request->status,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $name = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/bible_places'), $name);
            $data['image'] = 'uploads/bible_places/'.$name;
        }
        return $data;
    }

    private function lines($text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $text))));
    }
}