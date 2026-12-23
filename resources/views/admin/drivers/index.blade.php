@extends('admin.layouts.app')

@section('title', 'Drivers & Handlers')
@section('page_title', 'Drivers & Pet Handlers')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <form method="GET" action="{{ route('admin.drivers.index') }}" class="filter-bar">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search name, phone, license...">
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Driver::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.drivers.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.drivers.create') }}" class="btn btn-orange btn-sm">+ Add Driver</a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Driver / Handler</th>
                    <th>Contact Information</th>
                    <th>License &amp; Certification</th>
                    <th>Experience</th>
                    <th>Status</th>
                    <th>Shipments</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($drivers as $driver)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                @if ($driver->photo_url)
                                    <img src="{{ $driver->photo_url }}" alt="{{ $driver->name }}" class="ship-thumb" style="border-radius:50%;">
                                @else
                                    <div class="sidebar-avatar" style="border-radius:50%;width:42px;height:42px;font-size:14px;">{{ $driver->initials }}</div>
                                @endif
                                <div>
                                    <div style="font-weight:800;color:#091f38;">{{ $driver->name }}</div>
                                    <div style="font-size:12px;color:#d97706;font-weight:700;">Rating: {{ number_format((float) $driver->rating, 1) }} / 5.0</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight:600;font-size:13px;">{{ $driver->phone }}</div>
                            <div style="font-size:12px;color:#64748b;">{{ $driver->email ?: 'No email listed' }}</div>
                        </td>
                        <td>
                            <div style="font-weight:600;font-size:12.5px;">{{ $driver->certification ?: 'Certified Operator' }}</div>
                            <div style="font-size:11.5px;color:#64748b;font-family:monospace;">{{ $driver->license_number ?: 'N/A' }}</div>
                        </td>
                        <td style="font-weight:700;">{{ $driver->years_experience }} yrs</td>
                        <td>
                            <span class="badge {{ $driver->status === 'available' ? 'badge-approved' : ($driver->status === 'on_duty' ? 'badge-in_transit' : 'badge-mode') }}">
                                {{ $driver->status_label }}
                            </span>
                        </td>
                        <td style="font-weight:700;">{{ $driver->shipments_count }}</td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.drivers.destroy', $driver) }}" onsubmit="return confirm('Delete driver {{ $driver->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;padding:34px;color:#64748b;">
                            No drivers yet. <a href="{{ route('admin.drivers.create') }}">Add your first driver</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

