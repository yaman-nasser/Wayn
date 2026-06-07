<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuideProfile extends Model
{
    protected $table = 'guide_profiles';
    
    protected $fillable = [
        'user_id',
        'city_id',
        'bio',
        'languages',
        'price_per_day',
        'availability',
        // 'phone',  // تم إزالة phone نهائياً
        'image_url',
        'status'
    ];

    protected $casts = [
        'status' => 'string',
        'availability' => 'boolean',
        'price_per_day' => 'decimal:2',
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