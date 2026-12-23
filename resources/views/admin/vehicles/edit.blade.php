@extends('admin.layouts.app')

@section('title', 'Edit Vehicle')
@section('page_title', 'Edit Vehicle: '.$vehicle->name)

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title">Update {{ $vehicle->name }} ({{ $vehicle->fleet_number }})</h2>
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline btn-sm">&larr; Back to Fleet</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.vehicles._form')
            <div style="margin-top:24px;padding-top:18px;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:10px;">
                <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

