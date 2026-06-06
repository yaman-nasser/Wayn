<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelProfile extends Model
{
    protected $table = 'hotel_profiles';
    
    protected $fillable = [
        'user_id',
        'city_id',
        'hotel_name',
        'description',
        'address',
        'phone',
        'stars',
        'image_url',
        'status'
    ];

    protected $casts = [
        'status' => 'string',
        'stars' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}