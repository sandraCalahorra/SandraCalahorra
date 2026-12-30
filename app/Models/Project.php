<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug', 'title', 'category', 'illustration', 'position', 'summary',
        'problem', 'role', 'technologies', 'sections', 'url', 'url_note', 'screenshots', 'published',
    ];

    protected $casts = ['technologies' => 'array', 'sections' => 'array', 'screenshots' => 'array', 'published' => 'boolean'];

    protected $hidden = ['id', 'published', 'created_at', 'updated_at'];
}
