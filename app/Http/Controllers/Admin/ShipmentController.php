<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ShipmentCreatedMail;
use App\Mail\ShipmentStatusUpdatedMail;
use App\Models\Driver;
use App\Models\Shipment;
use App\Models\ShipmentDocument;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Shipment::query()->with(['vehicle', 'driver'])->latest();

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('item_name', 'like', "%{$search}%")
                    ->orWhere('pet_breed', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhere('recipient_email', 'like', "%{$search}%")
                    ->orWhere('destination', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            if (array_key_exists($status, Shipment::STATUSES)) {
                $query->where('status', $status);
            }
        }

        if ($mode = $request->query('freight_mode')) {
            if (array_key_exists($mode, Shipment::FREIGHT_MODES)) {
                $query->where('freight_mode', $mode);
            }
        }

        $shipments = $query->paginate(12)->withQueryString();

        return view('admin.shipments.index', compact('shipments'));
    }

    public function create(): View
    {
        $suggestedTracking = Shipment::generateTrackingNumber();
        $vehicles = Vehicle::orderBy('name')->get();
        $drivers = Driver::orderBy('name')->get();

        return view('admin.shipments.create', compact('suggestedTracking', 'vehicles', 'drivers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateShipment($request);

        if (empty($validated['tracking_number'])) {
            $validated['tracking_number'] = Shipment::generateTrackingNumber();
        } else {
            $validated['tracking_number'] = strtoupper(trim($validated['tracking_number']));
        }

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('shipments', 'public');
        }

        unset($validated['image']);

        $validated['current_location'] = ! empty($validated['current_location']) ? $validated['current_location'] : $validated['origin'];
        $validated['dispatch_date'] = ! empty($validated['dispatch_date']) ? $validated['dispatch_date'] : now()->toDateString();
        $validated['show_other_locations'] = $request->boolean('show_other_locations');

        $shipment = Shipment::create($validated);

        $shipment->updates()->create([
            'status' => $shipment->status,
            'location' => $shipment->current_location,
            'latitude' => $shipment->current_lat ?? $shipment->origin_lat,
            'longitude' => $shipment->current_lng ?? $shipment->origin_lng,
            'remark' => 'Shipment reservation confirmed and registered in Universal Freight Systems tracking portal.',
            'occurred_at' => now(),
        ]);

        $emailSent = $this->sendClientNotification(
            $shipment->recipient_email,
            new ShipmentCreatedMail($shipment),
            'shipment_created',
            $shipment->tracking_number
        );

        $flash = $emailSent
            ? "Shipment {$shipment->tracking_number} created and confirmation email sent to {$shipment->recipient_email}!"
            : "Shipment {$shipment->tracking_number} created successfully! Automatic email could not be sent right now (check storage/logs/laravel.log) — you can copy the message below.";

        return redirect()
            ->route('admin.shipments.show', $shipment)
            ->with('status', $flash);
    }

    public function show(Shipment $shipment): View
    {
        $shipment->load(['updates', 'vehicle', 'driver', 'documents']);
        $vehicles = Vehicle::orderBy('name')->get();
        $drivers = Driver::orderBy('name')->get();

        return view('admin.shipments.show', compact('shipment', 'vehicles', 'drivers'));
    }

    public function edit(Shipment $shipment): View
    {
        $vehicles = Vehicle::orderBy('name')->get();
        $drivers = Driver::orderBy('name')->get();

        return view('admin.shipments.edit', compact('shipment', 'vehicles', 'drivers'));
    }

    public function update(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $this->validateShipment($request, $shipment->id);
        $validated['tracking_number'] = strtoupper(trim($validated['tracking_number']));

        $previousStatus = $shipment->status;
        $previousLocation = $shipment->current_location;

        if ($request->hasFile('image')) {
            if ($shipment->image_path && Storage::disk('public')->exists($shipment->image_path)) {
                Storage::disk('public')->delete($shipment->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('shipments', 'public');
        }

        unset($validated['image']);
        $validated['show_other_locations'] = $request->boolean('show_other_locations');

        $shipment->update($validated);

        $emailNote = '';
        if ($previousStatus !== $shipment->status || $previousLocation !== $shipment->current_location) {
            $updateRecord = $shipment->updates()->create([
                'status' => $shipment->status,
                'location' => $shipment->current_location ?: $shipment->destination,
                'latitude' => $shipment->current_lat,
                'longitude' => $shipment->current_lng,
                'remark' => 'Shipment status updated to '.$shipment->status_label.'.',
                'occurred_at' => now(),
            ]);

            $emailSent = $this->sendClientNotification(
                $shipment->recipient_email,
                new ShipmentStatusUpdatedMail($shipment, $updateRecord),
                'shipment_updated',
                $shipment->tracking_number
            );

            $emailNote = $emailSent
                ? " Update email sent to {$shipment->recipient_email}."
                : ' (Email notification could not be sent — check logs.)';
        }

        return redirect()
            ->route('admin.shipments.show', $shipment)
            ->with('status', "Shipment {$shipment->tracking_number} updated successfully.{$emailNote}");
    }

    public function updateStatus(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Shipment::STATUSES))],
            'location' => ['required', 'string', 'max:255'],
            'remark' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'current_speed' => ['nullable', 'string', 'max:60'],
            'distance_remaining' => ['nullable', 'string', 'max:60'],
            'occurred_at' => ['nullable', 'date'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('checkpoints', 'public');
        }

        $shipmentUpdates = [
            'status' => $validated['status'],
            'current_location' => $validated['location'],
        ];

        if (isset($validated['latitude']) && $validated['latitude'] !== null && $validated['latitude'] !== '') {
            $shipmentUpdates['current_lat'] = $validated['latitude'];
        }
        if (isset($validated['longitude']) && $validated['longitude'] !== null && $validated['longitude'] !== '') {
            $shipmentUpdates['current_lng'] = $validated['longitude'];
        }
        if (! empty($validated['current_speed'])) {
            $shipmentUpdates['current_speed'] = $validated['current_speed'];
        }
        if (! empty($validated['distance_remaining'])) {
            $shipmentUpdates['distance_remaining'] = $validated['distance_remaining'];
        }

        $shipment->update($shipmentUpdates);

        $updateRecord = $shipment->updates()->create([
            'status' => $validated['status'],
            'location' => $validated['location'],
            'remark' => $validated['remark'] ?: 'Status updated to '.Shipment::STATUSES[$validated['status']].'.',
            'photo_path' => $photoPath,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'occurred_at' => $validated['occurred_at'] ?? now(),
        ]);

        $emailSent = $this->sendClientNotification(
            $shipment->recipient_email,
            new ShipmentStatusUpdatedMail($shipment, $updateRecord),
            'checkpoint_added',
            $shipment->tracking_number
        );

        $flash = $emailSent
            ? "Journey checkpoint logged and update email sent to {$shipment->recipient_email}."
            : 'Journey checkpoint logged and shipment status updated. (Email could not be sent — check logs.)';

        return redirect()
            ->route('admin.shipments.show', $shipment)
            ->with('status', $flash);
    }

    public function storeDocument(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', Rule::in(array_keys(ShipmentDocument::CATEGORIES))],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx', 'max:10240'],
            'issued_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $file = $request->file('document');
        $path = $file->store('shipment-documents', 'public');

        $shipment->documents()->create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'file_path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'issued_at' => $validated['issued_at'] ?? now()->toDateString(),
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('status', 'Document uploaded to the shipment Document Centre.');
    }

    public function destroyDocument(Shipment $shipment, ShipmentDocument $document): RedirectResponse
    {
        abort_unless($document->shipment_id === $shipment->id, 404);

        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('status', 'Document removed from the Document Centre.');
    }

    public function resendEmail(Shipment $shipment): RedirectResponse
    {
        $sent = $this->sendClientNotification(
            $shipment->recipient_email,
            new ShipmentCreatedMail($shipment),
            'shipment_created_resend',
            $shipment->tracking_number
        );

        if ($sent) {
            return back()->with('status', "Confirmation email resent successfully to {$shipment->recipient_email}.");
        }

        return back()->withErrors([
            'mail' => "Could not send email to {$shipment->recipient_email}. Please verify your SMTP username/password in cPanel and .env, then check storage/logs/laravel.log.",
        ]);
    }

    public function toggleMapLocations(Request $request, Shipment $shipment): RedirectResponse
    {
        $show = $request->has('show_other_locations')
            ? $request->boolean('show_other_locations')
            : ! $shipment->show_other_locations;

        $shipment->update(['show_other_locations' => $show]);

        $message = $show
            ? "Full route & checkpoints are now enabled on the map for {$shipment->tracking_number}."
            : "Map for {$shipment->tracking_number} is now restricted to Current Location only.";

        return back()->with('status', $message);
    }

    public function receipt(Shipment $shipment): View
    {
        $shipment->load(['updates', 'vehicle', 'driver', 'documents']);

        return view('receipts.shipment', compact('shipment'));
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        if ($shipment->image_path && Storage::disk('public')->exists($shipment->image_path)) {
            Storage::disk('public')->delete($shipment->image_path);
        }

        foreach ($shipment->updates as $update) {
            if ($update->photo_path && ! Str::startsWith($update->photo_path, ['/']) && Storage::disk('public')->exists($update->photo_path)) {
                Storage::disk('public')->delete($update->photo_path);
            }
        }

        foreach ($shipment->documents as $doc) {
            if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
                Storage::disk('public')->delete($doc->file_path);
            }
        }

        $code = $shipment->tracking_number;
        $shipment->delete();

        return redirect()
            ->route('admin.shipments.index')
            ->with('status', "Shipment {$code} has been deleted.");
    }

    private function sendClientNotification(string $recipientEmail, object $mailable, string $event, string $trackingNumber): bool
    {
        try {
            Mail::to($recipientEmail)->send($mailable);

            return true;
        } catch (\Throwable $e) {
            Log::warning("Failed to send {$event} email for {$trackingNumber} to {$recipientEmail}: {$e->getMessage()}");

            return false;
        }
    }

    private function validateShipment(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'tracking_number' => [
                $ignoreId ? 'required' : 'nullable',
                'string',
                'max:64',
                Rule::unique('shipments', 'tracking_number')->ignore($ignoreId),
            ],
            'item_name' => ['required', 'string', 'max:255'],
            'package_category' => ['required', 'string', 'max:120'],
            'pet_breed' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'freight_mode' => ['required', Rule::in(array_keys(Shipment::FREIGHT_MODES))],
            'status' => ['required', Rule::in(array_keys(Shipment::STATUSES))],
            'vehicle_id' => ['nullable', 'exists:vehicles,id'],
            'driver_id' => ['nullable', 'exists:drivers,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'weight' => ['nullable', 'string', 'max:80'],
            'dimensions' => ['nullable', 'string', 'max:120'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_email' => ['nullable', 'email', 'max:255'],
            'sender_phone' => ['nullable', 'string', 'max:60'],
            'origin' => ['required', 'string', 'max:255'],
            'origin_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'origin_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_email' => ['required', 'email', 'max:255'],
            'recipient_phone' => ['nullable', 'string', 'max:60'],
            'destination' => ['required', 'string', 'max:255'],
            'destination_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'destination_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'current_location' => ['nullable', 'string', 'max:255'],
            'current_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'current_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'current_speed' => ['nullable', 'string', 'max:60'],
            'distance_remaining' => ['nullable', 'string', 'max:60'],
            'show_other_locations' => ['nullable', 'boolean'],
            'dispatch_date' => ['nullable', 'date'],
            'estimated_delivery_date' => ['nullable', 'date'],
            'estimated_arrival_time' => ['nullable', 'string', 'max:80'],
            'delay_notice' => ['nullable', 'string', 'max:1000'],
            'delivery_label' => ['nullable', 'string', 'max:160'],
            'refundable_fee_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'refundable_fee_status' => ['required', Rule::in(array_keys(Shipment::REFUNDABLE_FEE_STATUSES))],
            'refundable_fee_note' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'temperature_range' => ['nullable', 'string', 'max:140'],
            'last_welfare_check_at' => ['nullable', 'date'],
            'welfare_notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
