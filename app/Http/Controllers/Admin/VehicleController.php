<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vehicle::query()->withCount('shipments')->latest();

        if ($status = $request->query('status')) {
            if (array_key_exists($status, Vehicle::STATUSES)) {
                $query->where('status', $status);
            }
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('fleet_number', 'like', "%{$search}%")
                    ->orWhere('make', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('registration_number', 'like', "%{$search}%");
            });
        }

        $vehicles = $query->paginate(12)->withQueryString();

        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('admin.vehicles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateVehicle($request);
        $validated['fleet_number'] = strtoupper(trim($validated['fleet_number']));
        $validated['is_featured'] = $request->boolean('is_featured', true);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('vehicles', 'public');
        }

        unset($validated['photo']);

        $vehicle = Vehicle::create($validated);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('status', "Vehicle {$vehicle->name} ({$vehicle->fleet_number}) added to the fleet.");
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $this->validateVehicle($request, $vehicle->id);
        $validated['fleet_number'] = strtoupper(trim($validated['fleet_number']));
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('photo')) {
            if ($vehicle->photo_path && ! Str::startsWith($vehicle->photo_path, ['/']) && Storage::disk('public')->exists($vehicle->photo_path)) {
                Storage::disk('public')->delete($vehicle->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('vehicles', 'public');
        }

        unset($validated['photo']);

        $vehicle->update($validated);

        return redirect()
            ->route('admin.vehicles.index')
            ->with('status', "Vehicle {$vehicle->name} updated successfully.");
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        if ($vehicle->photo_path && ! Str::startsWith($vehicle->photo_path, ['/']) && Storage::disk('public')->exists($vehicle->photo_path)) {
            Storage::disk('public')->delete($vehicle->photo_path);
        }

        $name = $vehicle->name;
        $vehicle->delete();

        return redirect()
            ->route('admin.vehicles.index')
            ->with('status', "Vehicle {$name} removed from the fleet.");
    }

    private function validateVehicle(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'fleet_number' => [
                'required',
                'string',
                'max:64',
                Rule::unique('vehicles', 'fleet_number')->ignore($ignoreId),
            ],
            'vehicle_type' => ['required', 'string', 'max:120'],
            'make' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:2035'],
            'registration_number' => ['nullable', 'string', 'max:80'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'weight_capacity' => ['nullable', 'string', 'max:80'],
            'load_volume' => ['nullable', 'string', 'max:80'],
            'space_utilization' => ['nullable', 'integer', 'min:0', 'max:100'],
            'temperature_control' => ['nullable', 'string', 'max:140'],
            'gps_tracker_id' => ['nullable', 'string', 'max:80'],
            'rating' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'status' => ['required', Rule::in(array_keys(Vehicle::STATUSES))],
            'specifications' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}

