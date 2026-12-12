<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    // Only these columns can be filled with Item::create([...]) / $item->update([...]).
    protected $fillable = ['name', 'price', 'stock'];

    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
    ];
}