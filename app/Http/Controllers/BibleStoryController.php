<?php
namespace App\Http\Controllers;

use App\Models\BibleStory;
use App\Models\BibleStoryGroup;
use App\Traits\UploadsImage;
use Illuminate\Http\Request;

class BibleStoryController extends Controller
{
    use UploadsImage;

    public function index()
    {
        $items = BibleStory::with('group.category')->orderBy('id')->get();
        return view('admin.bible_stories.stories.index', compact('items'));
    }

    public function create()
    {
        $groups = BibleStoryGroup::with('category')->orderBy('category_id')->orderBy('title')->get();
        return view('admin.bible_stories.stories.form', compact('groups'));
    }

    public function store(Request $r)
    {
        $data = $this->validated($r, true);
        $data['image'] = $this->saveImage($r, 'image', 'bible_stories');
        BibleStory::create($data);

        return redirect('admin/bible_stories')->with('message', 'Story added successfully');
    }

    public function edit($id)
    {
        $item   = BibleStory::findOrFail($id);
        $groups = BibleStoryGroup::with('category')->orderBy('category_id')->orderBy('title')->get();
        return view('admin.bible_stories.stories.form', compact('item', 'groups'));
    }

    public function update(Request $r, $id)
    {
        $item = BibleStory::findOrFail($id);
        $data = $this->validated($r, false);
        if ($img = $this->saveImage($r, 'image', 'bible_stories')) $data['image'] = $img;

        $item->update($data);
        return redirect('admin/bible_stories')->with('message', 'Story updated successfully');
    }

    public function destroy($id)
    {
        BibleStory::findOrFail($id)->delete();
        return redirect('admin/bible_stories')->with('message', 'Story deleted successfully');
    }

    private function validated(Request $r, bool $imageRequired): array
    {
        $r->validate([
            'group_id'          => 'required|exists:bible_story_groups,id',
            'title'             => 'required|string|max:200',
            'bible_reference'   => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:500',
            'image'             => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
            'video_url'         => 'nullable|string',
            'audio_url'         => 'nullable|string',
            'origin'            => 'nullable|string',
            'story'             => 'nullable|string',
            'status'            => 'required|in:0,1',
        ]);

        return [
            'group_id'          => $r->group_id,
            'title'             => $r->title,
            'bible_reference'   => $r->bible_reference,
            'short_description' => $r->short_description,
            'video_url'         => $r->video_url,
            'audio_url'         => $r->audio_url,
            'origin'            => $r->origin,
            'story'             => $r->story,
            'status'            => (int) $r->status,
        ];
    }
}