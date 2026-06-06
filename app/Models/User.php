<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use App\Models\HotelProfile;
use App\Models\RestaurantProfile;
use App\Models\GuideProfile;
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'city_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // المحافظة
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    // الفندق
    public function hotelProfile()
    {
        return $this->hasOne(HotelProfile::class);
    }

    // المطعم
    public function restaurantProfile()
    {
        return $this->hasOne(RestaurantProfile::class);
    }

    // الدليل السياحي
    public function guideProfile()
    {
        return $this->hasOne(GuideProfile::class);
    }

    // الأماكن المضافة
    public function attractions()
    {
        return $this->hasMany(Attraction::class, 'submitter_id');
    }

    // العروض
    public function offers()
    {
        return $this->hasMany(DailyOffer::class);
    }
    public function businessProfile()
    {
        return $this->hasOne(BusinessProfile::class);
    }
}