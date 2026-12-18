<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Shipment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_shipments' => Shipment::count(),
            'in_transit' => Shipment::whereIn('status', ['picked_up', 'in_transit', 'customs_clearance', 'out_for_delivery'])->count(),
            'pending' => Shipment::where('status', 'pending')->count(),
            'delivered' => Shipment::where('status', 'delivered')->count(),
            'on_hold' => Shipment::where('status', 'on_hold')->count(),
            'approved_reviews' => Review::where('status', 'approved')->count(),
            'pending_reviews' => Review::where('status', 'pending')->count(),
        ];

        $recentShipments = Shipment::latest()->take(6)->get();
        $recentReviews = Review::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentShipments', 'recentReviews'));
    }
}

