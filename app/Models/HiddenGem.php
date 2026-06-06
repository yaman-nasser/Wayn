<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HiddenGem extends Model
{
    protected $table = 'hidden_gems';
    
    protected $fillable = [
        'user_id',
        'city_id',
        'name',
        'name_ar',
        'description',
        'image_url',
        'latitude',
        'longitude',
        'status'
    ];

    protected $casts = [
        'status' => 'string',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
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
}