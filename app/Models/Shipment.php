<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    protected $fillable = [
        'user_id',
        'sender_name',
        'sender_phone',
        'origin_city',
        'pickup_address',
        'recipient_name',
        'recipient_phone',
        'destination_city',
        'destination_address',
        'item_type',
        'item_weight',
        'item_dimensions',
        'item_description',
        'vehicle_type',
        'estimated_price',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}