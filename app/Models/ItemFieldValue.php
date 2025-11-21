<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemFieldValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'field_id',
        'value_text',
        'value_number',
        'value_date',
        'value_json',
    ];

    protected $casts = [
        'value_number' => 'float',
        'value_date' => 'datetime',
        'value_json' => 'array',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function field()
    {
        return $this->belongsTo(Field::class);
    }
}
