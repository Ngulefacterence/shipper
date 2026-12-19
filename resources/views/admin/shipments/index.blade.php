@extends('admin.layouts.app')

@section('title', 'Shipments')
@section('page_title', 'Shipment Management')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <form method="GET" action="{{ route('admin.shipments.index') }}" class="filter-bar">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search tracking #, item, client...">
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Shipment::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="freight_mode" class="form-control">
                <option value="">All Freight Modes</option>
                @foreach (\App\Models\Shipment::FREIGHT_MODES as $key => $label)
                    <option value="{{ $key }}" @selected(request('freight_mode') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search', 'status', 'freight_mode']))
                <a href="{{ route('admin.shipments.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.shipments.create') }}" class="btn btn-orange btn-sm">+ Create Shipment</a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Tracking #</th>
                    <th>Package / Item</th>
                    <th>Client &amp; Route</th>
                    <th>Mode</th>
                    <th>Status</th>
                    <th>Map View</th>
                    <th>Refundable Fee</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($shipments as $shipment)
                    <tr>
                        <td>
                            @if ($shipment->image_url)
                                <img src="{{ $shipment->image_url }}" alt="{{ $shipment->item_name }}" class="ship-thumb">
                            @else
                                <div class="ship-thumb" style="display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:11px;font-weight:700;">PKG</div>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.shipments.show', $shipment) }}" style="font-weight:700;font-family:monospace;font-size:13.5px;">
                                {{ $shipment->tracking_number }}
                            </a>
                            <div style="font-size:11.5px;color:#64748b;">{{ $shipment->created_at->format('M d, Y') }}</div>
                        </td>
                        <td>
                            <div style="font-weight:600;">{{ $shipment->item_name }}</div>
                            <div style="font-size:12px;color:#64748b;">{{ $shipment->package_category }} &bull; Qty: {{ $shipment->quantity }}</div>
                        </td>
                        <td>
                            <div style="font-weight:600;">{{ $shipment->recipient_name }}</div>
                            <div style="font-size:12px;color:#64748b;">{{ $shipment->origin }} &rarr; {{ $shipment->destination }}</div>
                        </td>
                        <td><span class="badge badge-mode">{{ $shipment->freight_mode_label }}</span></td>
                        <td><span class="badge badge-{{ $shipment->status }}">{{ $shipment->status_label }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.shipments.map-visibility', $shipment) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="show_other_locations" value="{{ $shipment->show_other_locations ? '0' : '1' }}">
                                <button type="submit" class="badge {{ $shipment->show_other_locations ? 'badge-approved' : 'badge-mode' }}" style="border:0;cursor:pointer;" title="Click to toggle map location visibility for {{ $shipment->tracking_number }}">
                                    {{ $shipment->show_other_locations ? 'All Locations' : 'Current Only' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            @if ($shipment->refundable_fee_amount)
                                <div style="font-weight:700;">${{ number_format((float) $shipment->refundable_fee_amount, 2) }}</div>
                                <div style="font-size:11px;color:#64748b;">{{ ucfirst(str_replace('_', ' ', $shipment->refundable_fee_status)) }}</div>
                            @else
                                <span style="color:#94a3b8;font-size:12px;">None</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                <a href="{{ route('admin.shipments.show', $shipment) }}" class="btn btn-outline btn-sm">View</a>
                                <a href="{{ route('admin.shipments.edit', $shipment) }}" class="btn btn-outline btn-sm">Edit</a>
                                <a href="{{ route('admin.shipments.receipt', $shipment) }}" target="_blank" class="btn btn-primary btn-sm">Receipt</a>
                                <form method="POST" action="{{ route('admin.shipments.destroy', $shipment) }}" onsubmit="return confirm('Delete shipment {{ $shipment->tracking_number }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center;padding:34px;color:#64748b;">
                            No shipments found. <a href="{{ route('admin.shipments.create') }}">Create a new shipment</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($shipments->hasPages())
        <div class="pagination-wrap">
            <div style="font-size:13px;color:#64748b;">
                Showing {{ $shipments->firstItem() }}–{{ $shipments->lastItem() }} of {{ $shipments->total() }} shipments
            </div>
            <div>{{ $shipments->links() }}</div>
        </div>
    @endif
</div>
@endsection

