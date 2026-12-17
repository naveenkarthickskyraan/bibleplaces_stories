<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BibleStoryGroup extends Model
{
    protected $table = 'bible_story_groups';
    protected $guarded = [];
    public function category() { 
        return $this->belongsTo(BibleStoryCategory::class, 'category_id'); 
        }
    public function stories()  { 
        return $this->hasMany(BibleStory::class, 'group_id'); 
        }
}