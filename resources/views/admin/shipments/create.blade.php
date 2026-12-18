@extends('admin.layouts.app')

@section('title', 'Create Shipment')
@section('page_title', 'Create New Shipment')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title">Register Worldwide Shipment</h2>
        <a href="{{ route('admin.shipments.index') }}" class="btn btn-outline btn-sm">&larr; Back to Shipments</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('admin.shipments.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.shipments._form')

            <div style="margin-top:24px;padding-top:18px;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:10px;">
                <a href="{{ route('admin.shipments.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-orange">Create Shipment &amp; Generate Tracking</button>
            </div>
        </form>
    </div>
</div>
@endsection

