<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiblePlace extends Model
{
    protected $table = 'bible_places';
    protected $guarded = [];
    protected $casts = [
        'key_events' => 'array',
        'key_people' => 'array',
        'books'      => 'array',
    ];
}