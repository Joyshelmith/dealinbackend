<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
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
