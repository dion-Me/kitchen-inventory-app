<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $table = 'sales';

    protected $fillable = [
        'menu_id',
        'qty',
        'created_at'
    ];

    public $timestamps = false;
}