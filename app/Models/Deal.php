<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    protected $fillable = ['status', 'buyer_id', 'seller_id', 'offer_id', 'deal_request_id'];

    public function dealRequest()
    {
        return $this->belongsTo(DealRequest::class);
    }

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
    

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

}