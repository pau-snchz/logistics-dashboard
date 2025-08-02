<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProximityAlertController extends Controller
{
    public function checkProximity(Request $request)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'radius' => 'required|integer'
        ]);

        $lat = floatval($request->lat);
        $lng = floatval($request->lng);
        $radius = intval($request->radius);

        $response = Http::post('https://flask-proximity-alert.onrender.com/check_proximity', [
            'warehouse' => [14.5995, 120.9842],
            'delivery' => [$lat, $lng],
            'radius' => $radius
        ]);

        $data = $response->json();
        if (!$response->successful() || !$data || !isset($data['distance'], $data['within_range'])) {
            $data = null;
        }

        return view('dashboard.alerts', ['data' => $data]);
    }
}