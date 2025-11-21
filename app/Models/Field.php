<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    use HasFactory;

    protected $fillable = [
        'board_id',
        'name',
        'key',
        'type',
        'description',
        'config',
        'is_required',
        'is_primary',
        'is_hidden',
        'position',
    ];

    protected $casts = [
        'config' => 'array',
        'is_required' => 'boolean',
        'is_primary' => 'boolean',
        'is_hidden' => 'boolean',
    ];

    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    public function options()
    {
        return $this->hasMany(FieldOption::class);
    }

    public function values()
    {
        return $this->hasMany(ItemFieldValue::class);
    }
}
