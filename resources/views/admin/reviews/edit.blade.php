@extends('admin.layouts.app')

@section('title', 'Edit Review')
@section('page_title', 'Edit Review: '.$review->client_name)

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title">Update Client Review</h2>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline btn-sm">&larr; Back to Reviews</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('admin.reviews.update', $review) }}">
            @csrf
            @method('PUT')
            @include('admin.reviews._form')

            <div style="margin-top:22px;padding-top:16px;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:10px;">
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

