<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = ['title', 'slug', 'blocks', 'meta_title', 'meta_description', 'is_published'];

    protected $casts = ['blocks' => 'array', 'is_published' => 'boolean'];
}
