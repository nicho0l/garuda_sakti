<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'customer_name',
        'customer_phone',
        'vehicle_name',
        'nopol',
        'service_package',
        'booking_date',
        'booking_time',
        'status',
        'total_price',
        'payment_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}