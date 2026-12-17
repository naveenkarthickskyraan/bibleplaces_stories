<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BibleStory extends Model
{
    protected $table = 'bible_stories';
    protected $guarded = [];
    public function group() { 
        return $this->belongsTo(BibleStoryGroup::class, 'group_id'); 
    }
}