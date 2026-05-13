<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    protected $fillable = [
        'deal_request_id', 'user_id',
        'price', 'description', 'delivery_days', 'status',
    ];

    public function dealRequest()
    {
        return $this->belongsTo(DealRequest::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}