<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

Route::get('/', function () {
    return view('flights');
});

Route::get('/flights-live', function () {

    $response = Http::timeout(8)
        ->acceptJson()
        // ->get('https://opensky-network.org/api/states/all');
        ->get('https://deskplan.lv/flight/all.json');

    if (!$response->successful()) {
        return response()->json(['states' => []], 500);
    }

    return response()->json($response->json());
});