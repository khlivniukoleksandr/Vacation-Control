<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityController extends Controller
{

    public function search(Request $request)
    {
        $query = $request->get('query');
        $cities = City::where('name', 'like', "%{$query}%")->get();
        return response()->json($cities);
    }


    public function store(Request $request)
    {
        $city = City::firstOrCreate(['name' => $request->get('name')]);
        return response()->json($city);
    }
}