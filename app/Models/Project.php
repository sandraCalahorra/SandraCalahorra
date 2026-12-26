<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug', 'title', 'category', 'illustration', 'position', 'summary',
        'problem', 'role', 'technologies', 'sections',
    ];

    protected $casts = ['technologies' => 'array', 'sections' => 'array'];

    protected $hidden = ['id', 'created_at', 'updated_at'];
}
