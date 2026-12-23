<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(Request $request): View
    {
        $query = Driver::query()->withCount('shipments')->latest();

        if ($status = $request->query('status')) {
            if (array_key_exists($status, Driver::STATUSES)) {
                $query->where('status', $status);
            }
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('license_number', 'like', "%{$search}%")
                    ->orWhere('certification', 'like', "%{$search}%");
            });
        }

        $drivers = $query->paginate(12)->withQueryString();

        return view('admin.drivers.index', compact('drivers'));
    }

    public function create(): View
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateDriver($request);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('drivers', 'public');
        }

        unset($validated['photo']);

        $driver = Driver::create($validated);

        return redirect()
            ->route('admin.drivers.index')
            ->with('status', "Driver {$driver->name} added successfully.");
    }

    public function edit(Driver $driver): View
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver): RedirectResponse
    {
        $validated = $this->validateDriver($request);

        if ($request->hasFile('photo')) {
            if ($driver->photo_path && ! Str::startsWith($driver->photo_path, ['/']) && Storage::disk('public')->exists($driver->photo_path)) {
                Storage::disk('public')->delete($driver->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('drivers', 'public');
        }

        unset($validated['photo']);

        $driver->update($validated);

        return redirect()
            ->route('admin.drivers.index')
            ->with('status', "Driver {$driver->name} updated successfully.");
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        if ($driver->photo_path && ! Str::startsWith($driver->photo_path, ['/']) && Storage::disk('public')->exists($driver->photo_path)) {
            Storage::disk('public')->delete($driver->photo_path);
        }

        $name = $driver->name;
        $driver->delete();

        return redirect()
            ->route('admin.drivers.index')
            ->with('status', "Driver {$name} removed.");
    }

    private function validateDriver(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:60'],
            'email' => ['nullable', 'email', 'max:160'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'certification' => ['nullable', 'string', 'max:200'],
            'years_experience' => ['nullable', 'integer', 'min:0', 'max:60'],
            'rating' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'status' => ['required', Rule::in(array_keys(Driver::STATUSES))],
            'bio' => ['nullable', 'string', 'max:1500'],
        ]);
    }
}

