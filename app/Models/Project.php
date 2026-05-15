<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name', 'description', 'image', 'tags',
        'url_demo', 'url_code', 'stars', 'forks', 'order'
    ];

    protected $casts = [
        'tags' => 'array'
    ];
}