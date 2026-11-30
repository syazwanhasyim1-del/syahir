<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['customer_id', 'room_id', 'name', 'email', 'phone', 'room_number', 'room_type', 'check_in', 'check_out', 'nights', 'guests', 'total', 'payment_method', 'status'];
    protected $casts = ['check_in' => 'date:Y-m-d', 'check_out' => 'date:Y-m-d', 'total' => 'decimal:2'];
    public function room() { return $this->belongsTo(Room::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
}
