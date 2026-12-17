<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BibleStoryCategory extends Model
{
    protected $table = 'bible_story_categories';
    protected $guarded = [];
    public function groups() { 
        return $this->hasMany(BibleStoryGroup::class, 'category_id'); 
    }
}