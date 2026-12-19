<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ShipmentCreatedMail;
use App\Models\Shipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Shipment::query()->latest();

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhere('item_name', 'like', "%{$search}%")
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

        return view('admin.shipments.create', compact('suggestedTracking'));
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
            'remark' => 'Shipment registered in Universal Freight Systems tracking portal.',
            'occurred_at' => now(),
        ]);

        // =========================================================================
        // EMAIL NOTIFICATION (COMMENTED OUT UNTIL SMTP / MAIL SERVICE IS CONFIGURED)
        // Once mail credentials are set in .env, uncomment the line below to
        // automatically send the dynamic Universal Freight Systems tracking email
        // to the client using App\Mail\ShipmentCreatedMail:
        //
        // Mail::to($shipment->recipient_email)->send(new ShipmentCreatedMail($shipment));
        // =========================================================================

        return redirect()
            ->route('admin.shipments.show', $shipment)
            ->with('status', "Shipment {$shipment->tracking_number} created successfully! You can preview/copy the client email or print the official receipt below.");
    }

    public function show(Shipment $shipment): View
    {
        $shipment->load('updates');

        return view('admin.shipments.show', compact('shipment'));
    }

    public function edit(Shipment $shipment): View
    {
        return view('admin.shipments.edit', compact('shipment'));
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

        if ($previousStatus !== $shipment->status || $previousLocation !== $shipment->current_location) {
            $shipment->updates()->create([
                'status' => $shipment->status,
                'location' => $shipment->current_location ?: $shipment->destination,
                'remark' => 'Shipment status updated to '.$shipment->status_label.'.',
                'occurred_at' => now(),
            ]);
        }

        return redirect()
            ->route('admin.shipments.show', $shipment)
            ->with('status', "Shipment {$shipment->tracking_number} updated successfully.");
    }

    public function updateStatus(Request $request, Shipment $shipment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Shipment::STATUSES))],
            'location' => ['required', 'string', 'max:255'],
            'remark' => ['nullable', 'string', 'max:1000'],
            'occurred_at' => ['nullable', 'date'],
        ]);

        $shipment->update([
            'status' => $validated['status'],
            'current_location' => $validated['location'],
        ]);

        $shipment->updates()->create([
            'status' => $validated['status'],
            'location' => $validated['location'],
            'remark' => $validated['remark'] ?: 'Status updated to '.Shipment::STATUSES[$validated['status']].'.',
            'occurred_at' => $validated['occurred_at'] ?? now(),
        ]);

        return redirect()
            ->route('admin.shipments.show', $shipment)
            ->with('status', 'Tracking milestone added and shipment status updated.');
    }

    public function toggleMapLocations(Request $request, Shipment $shipment): RedirectResponse
    {
        $show = $request->has('show_other_locations')
            ? $request->boolean('show_other_locations')
            : ! $shipment->show_other_locations;

        $shipment->update(['show_other_locations' => $show]);

        $message = $show
            ? "Other locations (Origin, Destination & milestone stops) are now allowed on the tracking map for {$shipment->tracking_number}."
            : "Map for {$shipment->tracking_number} is now restricted to Current Location only.";

        return back()->with('status', $message);
    }

    public function receipt(Shipment $shipment): View
    {
        $shipment->load('updates');

        return view('receipts.shipment', compact('shipment'));
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        if ($shipment->image_path && Storage::disk('public')->exists($shipment->image_path)) {
            Storage::disk('public')->delete($shipment->image_path);
        }

        $code = $shipment->tracking_number;
        $shipment->delete();

        return redirect()
            ->route('admin.shipments.index')
            ->with('status', "Shipment {$code} has been deleted.");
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
            'description' => ['nullable', 'string', 'max:2000'],
            'freight_mode' => ['required', Rule::in(array_keys(Shipment::FREIGHT_MODES))],
            'status' => ['required', Rule::in(array_keys(Shipment::STATUSES))],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'weight' => ['nullable', 'string', 'max:80'],
            'dimensions' => ['nullable', 'string', 'max:120'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_email' => ['nullable', 'email', 'max:255'],
            'sender_phone' => ['nullable', 'string', 'max:60'],
            'origin' => ['required', 'string', 'max:255'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_email' => ['required', 'email', 'max:255'],
            'recipient_phone' => ['nullable', 'string', 'max:60'],
            'destination' => ['required', 'string', 'max:255'],
            'current_location' => ['nullable', 'string', 'max:255'],
            'show_other_locations' => ['nullable', 'boolean'],
            'dispatch_date' => ['nullable', 'date'],
            'estimated_delivery_date' => ['nullable', 'date'],
            'delivery_label' => ['nullable', 'string', 'max:160'],
            'refundable_fee_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'refundable_fee_status' => ['required', Rule::in(array_keys(Shipment::REFUNDABLE_FEE_STATUSES))],
            'refundable_fee_note' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
