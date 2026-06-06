<?php

namespace App\Http\Controllers;

use App\Models\City;

class DestinationController extends Controller
{
    public function index()
    {
        $cities = City::all();
        return view('destinations.index', compact('cities'));
    }

public function show(City $city)
{
    $city->load([
        'hotels' => function($query) {
            $query->where('status', 'approved');
        },
        'restaurants' => function($query) {
            $query->where('status', 'approved');
        },
        'guides' => function($query) {
            $query->where('status', 'approved');
        },
        'attractions' => function($query) {
            $query->where('status', 'approved');
        },
        'hiddenGems' => function($query) {  
            $query->where('status', 'approved');
        },
        'offers' => function($query) {
            $query->where('is_active', true);
        }
    ]);

    return view('destinations.show', compact('city'));
}
}