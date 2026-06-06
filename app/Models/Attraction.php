<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\City;
use App\Models\User;

class Attraction extends Model
{
    protected $fillable = [
        'city_id',
        'submitter_id',
        'name',
        'name_ar',
        'description',
        'type',
        'status',
        'wiki_title',
        'image_url'
    ];

    // المحافظة
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    // الشخص الذي أضاف المكان
    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitter_id');
    }
}