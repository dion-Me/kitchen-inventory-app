<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $table = 'stock_movements';

    protected $fillable = [
        'ingredient_id',
        'type',
        'qty',
        'note',
        'created_at'
    ];

    public $timestamps = false;

    public function ingredient()
    {
        return $this->belongsTo(\App\Models\Ingredient::class);
    }
}