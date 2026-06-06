<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyOffer extends Model
{
    protected $fillable = [
        'user_id',
        'city_id',
        'name',
        'name_ar',
        'original_price',
        'discount_price',
        'valid_until',
        'audience',
        'is_active',
        'image_url',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}