<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MainController extends Controller
{
    private $cacheTime = 30; // Cache time in minutes

    // getCountry
    public function getCountry(Request $request)
    {
        $countries = Cache::remember('countries', now()->addMinutes($this->cacheTime), function () {
            return Country::select('id', 'name', 'code')
                ->orderBy('name')
                ->get();
        });

        return response()->json($countries);
    }

    // getState
    public function getState(Request $request, $country_id)
    {
        $states = Cache::remember('states_' . $country_id, now()->addMinutes($this->cacheTime), function () use ($country_id) {
            return State::select('id', 'name')
                ->where('country_id', $country_id)
                ->orderBy('name')
                ->get();
        });

        return response()->json($states);
    }

    // getCity
    public function getCity(Request $request, $state_id)
    {
        $cities = Cache::remember('cities_' . $state_id, now()->addMinutes($this->cacheTime), function () use ($state_id) {
            return City::select('id', 'name')
                ->where('state_id', $state_id)
                ->orderBy('name')
                ->get();
        });

        return response()->json($cities);
    }
}
