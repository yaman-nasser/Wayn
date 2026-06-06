<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantProfile extends Model
{
    protected $fillable = [
        'user_id',
        'city_id',
        'restaurant_name',
        'description',
        'phone',
        'menu_url',
        'image_url',
        'status'
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}