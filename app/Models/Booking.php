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
        'queue_date',
        'queue_number',
        'booking_time',
        'status',
        'total_price',
        'payment_status',
        'payment_method',
        'invoice_items',
        'paid_at',
    ];

    protected $casts = [
        'invoice_items' => 'array',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}