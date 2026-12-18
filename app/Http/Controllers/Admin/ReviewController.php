<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $query = Review::query()->latest();

        if ($status = $request->query('status')) {
            if (array_key_exists($status, Review::STATUSES)) {
                $query->where('status', $status);
            }
        }

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('client_name', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('package_type', 'like', "%{$search}%");
            });
        }

        $reviews = $query->paginate(12)->withQueryString();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function create(): View
    {
        return view('admin.reviews.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateReview($request);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['verified_delivery'] = $request->boolean('verified_delivery', true);
        $validated['reviewed_at'] = ! empty($validated['reviewed_at']) ? $validated['reviewed_at'] : now()->toDateString();

        Review::create($validated);

        return redirect()
            ->route('admin.reviews.index')
            ->with('status', 'Client review added successfully.');
    }

    public function edit(Review $review): View
    {
        return view('admin.reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $validated = $this->validateReview($request);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['verified_delivery'] = $request->boolean('verified_delivery');

        $review->update($validated);

        return redirect()
            ->route('admin.reviews.index')
            ->with('status', 'Client review updated successfully.');
    }

    public function updateStatus(Request $request, Review $review): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Review::STATUSES))],
        ]);

        $review->update(['status' => $validated['status']]);

        return back()->with('status', "Review by {$review->client_name} marked as ".Review::STATUSES[$validated['status']].'.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $name = $review->client_name;
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('status', "Review by {$name} has been deleted.");
    }

    private function validateReview(Request $request): array
    {
        return $request->validate([
            'client_name' => ['required', 'string', 'max:160'],
            'client_location' => ['nullable', 'string', 'max:160'],
            'package_type' => ['nullable', 'string', 'max:160'],
            'freight_mode' => ['nullable', 'string', 'max:80'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:3000'],
            'status' => ['required', Rule::in(array_keys(Review::STATUSES))],
            'reviewed_at' => ['nullable', 'date'],
        ]);
    }
}
