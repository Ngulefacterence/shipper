@extends('admin.layouts.app')

@section('title', 'Vehicle Fleet')
@section('page_title', 'Vehicle Fleet Management')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <form method="GET" action="{{ route('admin.vehicles.index') }}" class="filter-bar">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search unit, fleet #, make, reg...">
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Vehicle::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.vehicles.create') }}" class="btn btn-orange btn-sm">+ Add Vehicle</a>
    </div>

    <div class="admin-card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(285px,1fr));gap:20px;">
            @forelse ($vehicles as $vehicle)
                <div style="border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;background:#ffffff;box-shadow:0 4px 16px rgba(9,31,56,0.05);display:flex;flex-direction:column;">
                    <div style="position:relative;height:185px;background:#f1f5f9;overflow:hidden;">
                        @if ($vehicle->photo_url)
                            <img src="{{ $vehicle->photo_url }}" alt="{{ $vehicle->name }}" style="width:100%;height:100%;object-fit:cover;display:block;">
                        @else
                            <div style="height:100%;display:flex;align-items:center;justify-content:center;color:#64748b;font-weight:700;">No Vehicle Photo</div>
                        @endif
                        <span class="badge {{ $vehicle->status === 'available' ? 'badge-approved' : ($vehicle->status === 'in_transit' ? 'badge-in_transit' : 'badge-on_hold') }}" style="position:absolute;top:12px;right:12px;box-shadow:0 4px 12px rgba(0,0,0,0.12);">
                            {{ $vehicle->status_label }}
                        </span>
                    </div>
                    <div style="padding:16px 18px;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:12px;">
                        <div>
                            <div style="font-size:11px;font-weight:800;letter-spacing:1px;color:#ff8c20;text-transform:uppercase;font-family:monospace;">{{ $vehicle->fleet_number }} &bull; {{ $vehicle->registration_number ?: 'Reg. Pending' }}</div>
                            <div style="font-size:17px;font-weight:800;color:#091f38;margin-top:2px;">{{ $vehicle->name }}</div>
                            <div style="font-size:12.5px;color:#64748b;margin-top:2px;">{{ $vehicle->display_title }}{{ $vehicle->year ? ' ('.$vehicle->year.')' : '' }}</div>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:12px;font-size:12px;background:#f8fafc;padding:10px;border-radius:10px;border:1px solid #edf2f7;">
                                <div><span style="color:#64748b;display:block;">Capacity</span><strong>{{ $vehicle->weight_capacity ?: 'N/A' }}</strong></div>
                                <div><span style="color:#64748b;display:block;">Volume</span><strong>{{ $vehicle->load_volume ?: 'N/A' }}</strong></div>
                                <div><span style="color:#64748b;display:block;">Assigned</span><strong>{{ $vehicle->shipments_count }} shipment(s)</strong></div>
                                <div><span style="color:#64748b;display:block;">GPS ID</span><strong style="font-family:monospace;">{{ $vehicle->gps_tracker_id ?: 'N/A' }}</strong></div>
                            </div>
                        </div>
                        <div style="display:flex;gap:8px;">
                            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-outline btn-sm" style="flex:1;">Edit</a>
                            <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" onsubmit="return confirm('Delete vehicle {{ $vehicle->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div style="grid-column:1/-1;text-align:center;padding:38px;color:#64748b;">
                    No fleet vehicles yet. <a href="{{ route('admin.vehicles.create') }}">Add your first vehicle</a>.
                </div>
            @endforelse
        </div>
    </div>

    @if ($vehicles->hasPages())
        <div class="pagination-wrap">
            <div>Showing {{ $vehicles->firstItem() }}–{{ $vehicles->lastItem() }} of {{ $vehicles->total() }} vehicles</div>
            <div>{{ $vehicles->links() }}</div>
        </div>
    @endif
</div>
@endsection

