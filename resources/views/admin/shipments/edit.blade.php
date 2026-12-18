@extends('admin.layouts.app')

@section('title', 'Edit Shipment')
@section('page_title', 'Edit Shipment: '.$shipment->tracking_number)

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title">Update Shipment Details</h2>
        <a href="{{ route('admin.shipments.show', $shipment) }}" class="btn btn-outline btn-sm">&larr; Back to Shipment</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('admin.shipments.update', $shipment) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.shipments._form')

            <div style="margin-top:24px;padding-top:18px;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:10px;">
                <a href="{{ route('admin.shipments.show', $shipment) }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

