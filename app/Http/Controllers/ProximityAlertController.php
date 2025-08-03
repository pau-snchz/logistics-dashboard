<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\ProximityAlert;

class ProximityAlertController extends Controller
{
    public function checkProximity(Request $request)
    {
        $request->validate([
            'warehouse_lat' => 'required|numeric',
            'warehouse_lng' => 'required|numeric',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
            'radius' => 'required|integer'
        ]);

        $warehouse_lat = floatval($request->warehouse_lat);
        $warehouse_lng = floatval($request->warehouse_lng);
        $lat = floatval($request->lat);
        $lng = floatval($request->lng);
        $radius = intval($request->radius);

        $response = Http::post('https://flask-proximity-alert.onrender.com/check_proximity', [
            'warehouse' => [$warehouse_lat, $warehouse_lng],
            'delivery' => [$lat, $lng],
            'radius' => $radius
        ]);

        $data = $response->json();
        if (!$response->successful() || !$data || !isset($data['distance'], $data['within_range'])) {
            $data = null;
        } else {
            ProximityAlert::create([
                'warehouse_lat' => $warehouse_lat,
                'warehouse_lng' => $warehouse_lng,
                'delivery_lat' => $lat,
                'delivery_lng' => $lng,
                'radius' => $radius,
                'distance' => $data['distance'],
                'within_range' => $data['within_range'],
            ]);
        }

        $alerts = ProximityAlert::latest()->take(10)->get();

        return view('dashboard.alerts', [
            'data' => $data,
            'warehouse_lat' => $warehouse_lat,
            'warehouse_lng' => $warehouse_lng,
            'delivery_lat' => $lat,
            'delivery_lng' => $lng,
            'radius' => $radius,
            'alerts' => $alerts,
        ]);
    }
}