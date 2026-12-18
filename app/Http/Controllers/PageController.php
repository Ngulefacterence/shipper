<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $reviews = Schema::hasTable('reviews')
            ? Review::approved()
                ->orderByDesc('is_featured')
                ->orderByDesc('reviewed_at')
                ->take(6)
                ->get()
            : collect();

        return view('pages.home', compact('reviews'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function shippers(): View
    {
        return view('pages.shippers');
    }

    public function suppliers(): View
    {
        return view('pages.suppliers');
    }

    public function careers(): View
    {
        return view('pages.careers');
    }

    public function resources(): View
    {
        return view('pages.resources');
    }

    public function trackShipment(): View
    {
        return view('pages.track-your-shipment');
    }

    public function shippingRequest(): View
    {
        return view('pages.shipping-request');
    }

    public function contactUs(): View
    {
        return view('pages.contact-us');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function etaCalculator(): View
    {
        return view('pages.eta-calculator');
    }

    public function privacyPolicy(): View
    {
        return view('pages.legal.privacy-policy');
    }

    public function smsTerms(): View
    {
        return view('pages.legal.sms-terms');
    }

    public function caseStudyAutocar(): View
    {
        return view('pages.case-studies.autocar');
    }

    public function caseStudyGm(): View
    {
        return view('pages.case-studies.gm');
    }
}
