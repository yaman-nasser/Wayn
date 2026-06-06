<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $table = 'cities';
    
    protected $fillable = [
        'name',
        'name_ar',
        'description',
        'wiki_title',
        'image_url'
    ];
    
    // Relationships
    public function hotels()
    {
        return $this->hasMany(HotelProfile::class, 'city_id');
    }
    
    public function restaurants()
    {
        return $this->hasMany(RestaurantProfile::class, 'city_id');
    }
    
    public function attractions()
    {
        return $this->hasMany(Attraction::class, 'city_id');
    }
    
    public function guides()
    {
        return $this->hasMany(GuideProfile::class, 'city_id');
    }
    
    public function offers()
    {
        return $this->hasMany(DailyOffer::class, 'city_id');
    }
    public function hiddenGems()
    {
        return $this->hasMany(HiddenGem::class, 'city_id');
    }
}