<?php

namespace App\Http\Controllers;

use App\Mail\DeliveryConfirmedMail;
use App\Models\Review;
use App\Models\Shipment;
use App\Models\ShipmentDocument;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class TrackingController extends Controller
{
    public function index(Request $request): View
    {
        $initialCode = trim((string) $request->query('code', ''));
        $reviews = Review::approved()->orderByDesc('is_featured')->orderByDesc('reviewed_at')->take(6)->get();
        $fleetVehicles = Vehicle::where('is_featured', true)->orderBy('fleet_number')->get();

        return view('pages.track-your-shipment', compact('initialCode', 'reviews', 'fleetVehicles'));
    }

    public function lookup(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tracking_number' => ['required', 'string', 'max:64'],
        ]);

        $code = strtoupper(trim($validated['tracking_number']));

        // Privacy-scoped: returns ONLY the single shipment matching this exact tracking code
        $shipment = Shipment::with(['updates', 'vehicle', 'driver', 'documents'])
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
                'pet_breed' => $shipment->pet_breed,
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
                'origin_lat' => $shipment->origin_lat,
                'origin_lng' => $shipment->origin_lng,
                'recipient_name' => $shipment->recipient_name,
                'recipient_email' => $shipment->recipient_email,
                'recipient_phone' => $shipment->recipient_phone,
                'destination' => $shipment->destination,
                'destination_lat' => $shipment->destination_lat,
                'destination_lng' => $shipment->destination_lng,
                'current_location' => $shipment->current_location,
                'current_lat' => $shipment->current_lat,
                'current_lng' => $shipment->current_lng,
                'current_speed' => $shipment->current_speed,
                'distance_remaining' => $shipment->distance_remaining,
                'show_other_locations' => (bool) $shipment->show_other_locations,
                'dispatch_date' => $shipment->dispatch_date?->format('F j, Y'),
                'estimated_delivery_date' => $shipment->estimated_delivery_date?->format('F j, Y'),
                'estimated_arrival_time' => $shipment->estimated_arrival_time,
                'delay_notice' => $shipment->delay_notice,
                'delivery_label' => $shipment->delivery_label,
                'refundable_fee_amount' => $shipment->refundable_fee_amount !== null ? number_format((float) $shipment->refundable_fee_amount, 2) : null,
                'refundable_fee_status' => $shipment->refundable_fee_status,
                'refundable_fee_status_label' => $shipment->refundable_fee_status_label,
                'refundable_fee_note' => $shipment->refundable_fee_note,
                'temperature_range' => $shipment->temperature_range,
                'last_welfare_check_at' => $shipment->last_welfare_check_at?->format('M d, Y • g:i A'),
                'welfare_notes' => $shipment->welfare_notes,
                'notes' => $shipment->notes,
                'confirmed_by_customer_at' => $shipment->confirmed_by_customer_at?->format('F j, Y • g:i A'),
                'confirmed_by_name' => $shipment->confirmed_by_name,
                'confirmed_by_note' => $shipment->confirmed_by_note,
                'confirm_url' => route('track.confirm-delivery', $shipment->tracking_number),
                'receipt_url' => route('track.receipt', $shipment->tracking_number),
                'vehicle' => $shipment->vehicle ? [
                    'name' => $shipment->vehicle->name,
                    'fleet_number' => $shipment->vehicle->fleet_number,
                    'vehicle_type' => $shipment->vehicle->vehicle_type,
                    'make' => $shipment->vehicle->make,
                    'model' => $shipment->vehicle->model,
                    'display_title' => $shipment->vehicle->display_title,
                    'year' => $shipment->vehicle->year,
                    'registration_number' => $shipment->vehicle->registration_number,
                    'photo_url' => $shipment->vehicle->photo_url,
                    'weight_capacity' => $shipment->vehicle->weight_capacity,
                    'load_volume' => $shipment->vehicle->load_volume,
                    'space_utilization' => $shipment->vehicle->space_utilization,
                    'temperature_control' => $shipment->vehicle->temperature_control,
                    'gps_tracker_id' => $shipment->vehicle->gps_tracker_id,
                    'rating' => number_format((float) $shipment->vehicle->rating, 1),
                    'status_label' => $shipment->vehicle->status_label,
                    'specifications' => $shipment->vehicle->specifications,
                ] : null,
                'driver' => $shipment->driver ? [
                    'name' => $shipment->driver->name,
                    'initials' => $shipment->driver->initials,
                    'phone' => $shipment->driver->phone,
                    'email' => $shipment->driver->email,
                    'photo_url' => $shipment->driver->photo_url,
                    'license_number' => $shipment->driver->license_number,
                    'certification' => $shipment->driver->certification,
                    'years_experience' => $shipment->driver->years_experience,
                    'rating' => number_format((float) $shipment->driver->rating, 1),
                    'status_label' => $shipment->driver->status_label,
                    'bio' => $shipment->driver->bio,
                ] : null,
                'documents' => $shipment->documents->map(fn ($doc) => [
                    'id' => $doc->id,
                    'title' => $doc->title,
                    'category' => $doc->category,
                    'category_label' => $doc->category_label,
                    'original_name' => $doc->original_name,
                    'issued_at' => $doc->issued_at?->format('M d, Y'),
                    'notes' => $doc->notes,
                    'download_url' => route('track.document.download', [$shipment->tracking_number, $doc->id]),
                ])->values(),
                'updates' => $shipment->updates->map(fn ($u) => [
                    'status' => $u->status,
                    'status_label' => $u->status_label,
                    'location' => $u->location,
                    'remark' => $u->remark,
                    'photo_url' => $u->photo_url,
                    'latitude' => $u->latitude,
                    'longitude' => $u->longitude,
                    'occurred_at' => $u->occurred_at?->format('M d, Y • g:i A'),
                ])->values(),
            ],
            'company' => config('company'),
        ]);
    }

    public function downloadDocument(string $trackingNumber, ShipmentDocument $document): BinaryFileResponse
    {
        $shipment = Shipment::whereRaw('UPPER(tracking_number) = ?', [strtoupper(trim($trackingNumber))])->firstOrFail();

        // Enforce strict customer privacy: document must belong to this exact tracking record
        abort_unless($document->shipment_id === $shipment->id, 404);
        abort_unless(Storage::disk('public')->exists($document->file_path), 404);

        return response()->download(
            Storage::disk('public')->path($document->file_path),
            $document->original_name ?: basename($document->file_path)
        );
    }

    public function confirmDelivery(Request $request, string $trackingNumber): JsonResponse
    {
        $shipment = Shipment::whereRaw('UPPER(tracking_number) = ?', [strtoupper(trim($trackingNumber))])->firstOrFail();

        $validated = $request->validate([
            'confirmed_by_name' => ['required', 'string', 'max:160'],
            'confirmed_by_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $shipment->update([
            'status' => 'delivered',
            'current_location' => $shipment->destination.' — Confirmed by Customer',
            'current_lat' => $shipment->destination_lat ?? $shipment->current_lat,
            'current_lng' => $shipment->destination_lng ?? $shipment->current_lng,
            'current_speed' => '0 mph',
            'distance_remaining' => '0 km',
            'confirmed_by_customer_at' => now(),
            'confirmed_by_name' => $validated['confirmed_by_name'],
            'confirmed_by_note' => $validated['confirmed_by_note'] ?? null,
        ]);

        $shipment->updates()->create([
            'status' => 'delivered',
            'location' => $shipment->destination,
            'latitude' => $shipment->destination_lat,
            'longitude' => $shipment->destination_lng,
            'remark' => 'Final delivery acknowledged and confirmed by '.$validated['confirmed_by_name'].'.'.(! empty($validated['confirmed_by_note']) ? ' Note: '.$validated['confirmed_by_note'] : ''),
            'occurred_at' => now(),
        ]);

        $emailSent = false;
        try {
            Mail::to($shipment->recipient_email)->send(new DeliveryConfirmedMail($shipment));
            $emailSent = true;
        } catch (\Throwable $e) {
            Log::warning("Failed to send delivery_confirmed email for {$shipment->tracking_number} to {$shipment->recipient_email}: {$e->getMessage()}");
        }

        return response()->json([
            'confirmed' => true,
            'email_sent' => $emailSent,
            'confirmed_by_name' => $shipment->confirmed_by_name,
            'confirmed_by_customer_at' => $shipment->confirmed_by_customer_at->format('F j, Y • g:i A'),
            'confirmed_by_note' => $shipment->confirmed_by_note,
        ]);
    }

    public function receipt(string $trackingNumber): View
    {
        $shipment = Shipment::with(['updates', 'vehicle', 'driver'])
            ->whereRaw('UPPER(tracking_number) = ?', [strtoupper(trim($trackingNumber))])
            ->firstOrFail();

        return view('receipts.shipment', compact('shipment'));
    }
}
