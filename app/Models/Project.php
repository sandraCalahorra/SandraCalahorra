<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug', 'title', 'category', 'illustration', 'position', 'summary',
        'problem', 'role', 'technologies', 'sections', 'url', 'url_note', 'screenshots',
    ];

    protected $casts = ['technologies' => 'array', 'sections' => 'array', 'screenshots' => 'array'];

    protected $hidden = ['id', 'created_at', 'updated_at'];
}
