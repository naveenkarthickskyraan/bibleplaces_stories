<?php
namespace App\Http\Controllers;

use App\Models\BibleStoryCategory;
use App\Models\BibleStoryGroup;
use Illuminate\Http\Request;

class BibleStoryGroupController extends Controller
{
    public function index()
    {
        $items = BibleStoryGroup::with('category')->withCount('stories')->orderBy('id')->get();
        return view('admin.bible_stories.groups.index', compact('items'));
    }

    public function create()
    {
        $categories = BibleStoryCategory::orderBy('name')->get();
        return view('admin.bible_stories.groups.form', compact('categories'));
    }

    public function store(Request $r)
    {
        BibleStoryGroup::create($this->validated($r));
        return redirect('admin/bible_story_groups')->with('message', 'Group added successfully');
    }

    public function edit($id)
    {
        $item       = BibleStoryGroup::findOrFail($id);
        $categories = BibleStoryCategory::orderBy('name')->get();
        return view('admin.bible_stories.groups.form', compact('item', 'categories'));
    }

    public function update(Request $r, $id)
    {
        BibleStoryGroup::findOrFail($id)->update($this->validated($r));
        return redirect('admin/bible_story_groups')->with('message', 'Group updated successfully');
    }

    public function destroy($id)
    {
        $item = BibleStoryGroup::findOrFail($id);

        if ($item->stories()->exists()) {
            return redirect('admin/bible_story_groups')->with('error', 'This group has stories, so it cannot be deleted');
        }

        $item->delete();
        return redirect('admin/bible_story_groups')->with('message', 'Group deleted successfully');
    }

    private function validated(Request $r): array
    {
        $r->validate([
            'category_id' => 'required|exists:bible_story_categories,id',
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'status'      => 'required|in:0,1',
        ]);

        return [
            'category_id' => $r->category_id,
            'title'       => $r->title,
            'description' => $r->description,
            'status'      => (int) $r->status,
        ];
    }
}