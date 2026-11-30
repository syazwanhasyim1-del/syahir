<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['number', 'type', 'capacity', 'price', 'description', 'status'];
    protected $casts = ['capacity' => 'integer', 'price' => 'decimal:2'];
}
