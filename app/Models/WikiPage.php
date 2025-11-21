<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WikiPage extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'workspace_id',
        'author_id',
        'parent_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'position',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function parent()
    {
        return $this->belongsTo(WikiPage::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(WikiPage::class, 'parent_id');
    }
}

