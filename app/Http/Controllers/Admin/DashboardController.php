<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Review;
use App\Models\Shipment;
use App\Models\Vehicle;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $total = Shipment::count();

        $stats = [
            'total_shipments' => $total,
            'in_transit' => Shipment::whereIn('status', ['picked_up', 'in_transit', 'customs_clearance', 'out_for_delivery'])->count(),
            'pending' => Shipment::where('status', 'pending')->count(),
            'delivered' => Shipment::where('status', 'delivered')->count(),
            'on_hold' => Shipment::where('status', 'on_hold')->count(),
            'approved_reviews' => Review::where('status', 'approved')->count(),
            'pending_reviews' => Review::where('status', 'pending')->count(),
            'total_vehicles' => Vehicle::count(),
            'total_drivers' => Driver::count(),
        ];

        $modes = [
            'land' => Shipment::where('freight_mode', 'land')->count(),
            'air' => Shipment::where('freight_mode', 'air')->count(),
            'sea' => Shipment::where('freight_mode', 'sea')->count(),
        ];

        $recentShipments = Shipment::with(['vehicle', 'driver'])->latest()->take(6)->get();
        $recentReviews = Review::latest()->take(4)->get();

        return view('admin.dashboard', compact('stats', 'modes', 'recentShipments', 'recentReviews'));
    }
}
