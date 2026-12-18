@extends('admin.layouts.app')

@section('title', 'Add Client Review')
@section('page_title', 'Upload Client Review')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <h2 class="admin-card-title">Add New Client Testimonial</h2>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline btn-sm">&larr; Back to Reviews</a>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('admin.reviews.store') }}">
            @csrf
            @include('admin.reviews._form')

            <div style="margin-top:22px;padding-top:16px;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:10px;">
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-orange">Save Client Review</button>
            </div>
        </form>
    </div>
</div>
@endsection

