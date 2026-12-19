<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Shipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        $initialCode = trim((string) $request->query('code', ''));
        $reviews = Review::approved()->orderByDesc('is_featured')->orderByDesc('reviewed_at')->take(6)->get();

        return view('pages.track-your-shipment', compact('initialCode', 'reviews'));
    }

    public function lookup(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tracking_number' => ['required', 'string', 'max:64'],
        ]);

        $code = strtoupper(trim($validated['tracking_number']));

        $shipment = Shipment::with('updates')
            ->whereRaw('UPPER(tracking_number) = ?', [$code])
            ->first();

        if (! $shipment) {
            return response()->json([
                'found' => false,
                'message' => "No shipment record matched tracking reference \"{$code}\". Please verify the code and try again or call our official line at ".config('company.phone').'.',
            ], 404);
        }

        return response()->json([
            'found' => true,
            'shipment' => [
                'tracking_number' => $shipment->tracking_number,
                'item_name' => $shipment->item_name,
                'package_category' => $shipment->package_category,
                'description' => $shipment->description,
                'freight_mode' => $shipment->freight_mode,
                'freight_mode_label' => $shipment->freight_mode_label,
                'status' => $shipment->status,
                'status_label' => $shipment->status_label,
                'progress_percent' => $shipment->progress_percent,
                'image_url' => $shipment->image_url,
                'weight' => $shipment->weight,
                'dimensions' => $shipment->dimensions,
                'quantity' => $shipment->quantity,
                'sender_name' => $shipment->sender_name,
                'origin' => $shipment->origin,
                'recipient_name' => $shipment->recipient_name,
                'recipient_email' => $shipment->recipient_email,
                'recipient_phone' => $shipment->recipient_phone,
                'destination' => $shipment->destination,
                'current_location' => $shipment->current_location,
                'show_other_locations' => (bool) $shipment->show_other_locations,
                'dispatch_date' => $shipment->dispatch_date?->format('F j, Y'),
                'estimated_delivery_date' => $shipment->estimated_delivery_date?->format('F j, Y'),
                'delivery_label' => $shipment->delivery_label,
                'refundable_fee_amount' => $shipment->refundable_fee_amount !== null ? number_format((float) $shipment->refundable_fee_amount, 2) : null,
                'refundable_fee_status' => $shipment->refundable_fee_status,
                'refundable_fee_status_label' => $shipment->refundable_fee_status_label,
                'refundable_fee_note' => $shipment->refundable_fee_note,
                'notes' => $shipment->notes,
                'receipt_url' => route('track.receipt', $shipment->tracking_number),
                'updates' => $shipment->updates->map(fn ($u) => [
                    'status' => $u->status,
                    'status_label' => $u->status_label,
                    'location' => $u->location,
                    'remark' => $u->remark,
                    'occurred_at' => $u->occurred_at?->format('M d, Y • g:i A'),
                ])->values(),
            ],
            'company' => config('company'),
        ]);
    }

    public function receipt(string $trackingNumber): View
    {
        $shipment = Shipment::with('updates')
            ->whereRaw('UPPER(tracking_number) = ?', [strtoupper(trim($trackingNumber))])
            ->firstOrFail();

        return view('receipts.shipment', compact('shipment'));
    }
}
