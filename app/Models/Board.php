<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Board extends Model
{
    use HasFactory;
    use HasUlids;
    use SoftDeletes;

    protected $fillable = [
        'workspace_id',
        'name',
        'slug',
        'description',
        'icon',
        'color',
        'visibility',
        'default_view_type',
        'position',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function views()
    {
        return $this->hasMany(BoardView::class);
    }

    public function folders()
    {
        return $this->hasMany(Folder::class);
    }


    public function items()
    {
        return $this->hasMany(Item::class);
    }

    public function fields()
    {
        return $this->hasMany(Field::class);
    }

    public function shares()
    {
        return $this->hasMany(BoardShare::class);
    }

    public function defaultView()
    {
        return $this->hasOne(BoardView::class)->where('is_default', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
