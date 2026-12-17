<?php
namespace App\Http\Controllers;

use App\Models\BibleStoryCategory;
use App\Traits\UploadsImage;
use Illuminate\Http\Request;

class BibleStoryCategoryController extends Controller
{
    use UploadsImage;

    public function index()
    {
        $items = BibleStoryCategory::withCount('groups')->orderBy('id')->get();
        return view('admin.bible_stories.categories.index', compact('items'));
    }

    public function create()
    {
        return view('admin.bible_stories.categories.form');
    }

    public function store(Request $r)
    {
        $r->validate([
            'name'   => 'required|string|max:150',
            'image'  => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:0,1',
        ]);

        BibleStoryCategory::create([
            'name'   => $r->name,
            'image'  => $this->saveImage($r, 'image', 'bible_stories'),
            'status' => (int) $r->status,
        ]);

        return redirect('admin/bible_story_categories')->with('message', 'Category added successfully');
    }

    public function edit($id)
    {
        $item = BibleStoryCategory::findOrFail($id);
        return view('admin.bible_stories.categories.form', compact('item'));
    }

    public function update(Request $r, $id)
    {
        $item = BibleStoryCategory::findOrFail($id);

        $r->validate([
            'name'   => 'required|string|max:150',
            'image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:0,1',
        ]);

        $data = ['name' => $r->name, 'status' => (int) $r->status];
        if ($img = $this->saveImage($r, 'image', 'bible_stories')) $data['image'] = $img;

        $item->update($data);
        return redirect('admin/bible_story_categories')->with('message', 'Category updated successfully');
    }

    public function destroy($id)
    {
        $item = BibleStoryCategory::findOrFail($id);

        if ($item->groups()->exists()) {
            return redirect('admin/bible_story_categories')->with('error', 'This category has groups, so it cannot be deleted');
        }

        $item->delete();
        return redirect('admin/bible_story_categories')->with('message', 'Category deleted successfully');
    }
}