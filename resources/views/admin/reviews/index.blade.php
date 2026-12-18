@extends('admin.layouts.app')

@section('title', 'Client Reviews')
@section('page_title', 'Client Reviews Management')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="filter-bar">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search client, package, text...">
            <select name="status" class="form-control">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Review::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
            @if(request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.reviews.index') }}" class="btn btn-outline btn-sm">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.reviews.create') }}" class="btn btn-orange btn-sm">+ Add Client Review</a>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Client</th>
                    <th>Package &amp; Rating</th>
                    <th>Review Content</th>
                    <th>Status</th>
                    <th>Quick Status &amp; Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td style="min-width:155px;">
                            <div style="font-weight:700;">{{ $review->client_name }}</div>
                            <div style="font-size:12px;color:#64748b;">{{ $review->client_location ?: 'Verified Client' }}</div>
                            @if ($review->is_featured)
                                <span class="badge badge-out_for_delivery" style="margin-top:4px;">Featured</span>
                            @endif
                        </td>
                        <td style="min-width:165px;">
                            <div style="color:#f59e0b;font-size:14px;">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                            <div style="font-size:12px;font-weight:600;color:#334155;">{{ $review->package_type ?: 'General Cargo' }}</div>
                            <div style="font-size:11.5px;color:#64748b;">{{ $review->freight_mode }} &bull; {{ $review->reviewed_at?->format('M d, Y') }}</div>
                        </td>
                        <td style="max-width:360px;">
                            @if ($review->title)
                                <div style="font-weight:700;font-size:13px;color:#091f38;margin-bottom:3px;">{{ $review->title }}</div>
                            @endif
                            <div style="font-size:12.5px;color:#475569;">{{ \Illuminate\Support\Str::limit($review->content, 145) }}</div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $review->status }}">{{ $review->status_label }}</span>
                        </td>
                        <td style="min-width:250px;">
                            <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                                @if ($review->status !== 'approved')
                                    <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                    </form>
                                @endif

                                @if ($review->status !== 'pending')
                                    <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="pending">
                                        <button type="submit" class="btn btn-outline btn-sm">Set Pending</button>
                                    </form>
                                @endif

                                @if ($review->status !== 'rejected')
                                    <form method="POST" action="{{ route('admin.reviews.status', $review) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-outline btn-sm">Hide</button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.reviews.edit', $review) }}" class="btn btn-outline btn-sm">Edit</a>

                                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review by {{ $review->client_name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;padding:34px;color:#64748b;">
                            No reviews found. <a href="{{ route('admin.reviews.create') }}">Add your first client review</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($reviews->hasPages())
        <div class="pagination-wrap">
            <div style="font-size:13px;color:#64748b;">
                Showing {{ $reviews->firstItem() }}–{{ $reviews->lastItem() }} of {{ $reviews->total() }} reviews
            </div>
            <div>{{ $reviews->links() }}</div>
        </div>
    @endif
</div>
@endsection

