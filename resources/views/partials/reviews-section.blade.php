@if(isset($reviews) && $reviews->count() > 0)
<section class="ufs-reviews-section" id="client-reviews">
    <div class="ufs-container">
        <div class="ufs-reviews-header ufs-reveal">
            <span class="ufs-reviews-kicker">Verified Client Testimonials</span>
            <h2 class="ufs-reviews-title">Trusted Worldwide Across Every Package &amp; Freight Mode</h2>
            <p class="ufs-reviews-sub">
                With <strong>over {{ config('company.years_experience') }} years of industry experience</strong> and
                <strong>{{ strtolower(config('company.deliveries_completed')) }}</strong>, clients rely on
                <strong>{{ config('company.name') }}</strong> for transparent fees, guaranteed refundable deposits, and safe delivery of every shipment.
            </p>
        </div>

        <div class="ufs-reviews-grid">
            @foreach ($reviews as $index => $review)
                <article class="ufs-review-card ufs-reveal ufs-delay-{{ ($index % 3) + 1 }}">
                    <div>
                        <div class="ufs-review-stars" aria-label="{{ $review->rating }} out of 5 stars">
                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                        </div>
                        @if ($review->title)
                            <h3 class="ufs-review-title">{{ $review->title }}</h3>
                        @endif
                        <p class="ufs-review-body">&ldquo;{{ $review->content }}&rdquo;</p>
                    </div>
                    <div class="ufs-review-meta">
                        <div>
                            <div style="font-weight:800;font-size:14px;color:#091f38;">{{ $review->client_name }}</div>
                            <div style="font-size:12px;color:#64748b;">
                                {{ $review->client_location ?: 'Global Client' }}
                                @if ($review->package_type)
                                    &bull; {{ $review->package_type }}
                                @endif
                            </div>
                        </div>
                        @if ($review->verified_delivery)
                            <span class="ufs-review-verified">&#10003; Verified</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

