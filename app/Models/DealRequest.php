<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DealRequest extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'category_id',
        'budget',
        'description',
        'deadline',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
        'budget'   => 'decimal:2',
    ];

    public function buyer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }
    
    public function acceptedOffer()
{
    return $this->hasOne(Offer::class)->where('status', 'accepted');
}

    public function deal()
    {
        return $this->hasOne(Deal::class);
    }
}