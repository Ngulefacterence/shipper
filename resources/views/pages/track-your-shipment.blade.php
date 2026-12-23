@extends('layouts.app')

@section('title', 'Effortlessly Track Your Shipment & Status Updates')
@section('meta_description', 'Stay updated and in control of your deliveries with our convenient shipment tracking system. Experience seamless tracking and peace of mind, all in one place!')
@section('body_class', 'uls-singular page-template page-template-uls_header_footer page page-id-1234 uls-custom-logo uls-embed-responsive uls-theme-uls-theme eio-default ehf-header ehf-template-uls-theme ehf-stylesheet-uls-theme uls-theme-default uls-default uls-template-full-width uls-kit-6 uls-page uls-page-1234')

@push('styles')
  <link href="{{ asset('css/pages/track-your-shipment.css') }}" rel="stylesheet">
  <link href="{{ asset('css/ufs-fleet-tracker.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="uls uls-1234" data-uls-id="1234" data-uls-post-type="page" data-uls-type="uls-page">
<section class="uls-section uls-top-section uls-element uls-element-75a870d uls-section-height-min-height uls-section-boxed uls-section-height-default uls-section-items-middle" data-e-type="section" data-uls-id="75a870d" data-uls-settings='{"background_background":"classic"}' data-uls-type="section">
<div class="uls-background-overlay"></div>
<div class="uls-container uls-column-gap-no">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-4751db2" data-e-type="column" data-uls-id="4751db2" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<section class="uls-section uls-inner-section uls-element uls-element-132624b uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="132624b" data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-100 uls-inner-column uls-element uls-element-12bf3cb" data-e-type="column" data-uls-id="12bf3cb" data-uls-settings='{"background_background":"classic"}' data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-4d48c85 uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="4d48c85" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h1 class="uls-heading-title uls-size-default">Track Your Shipment</h1>
<p style="margin:10px 0 22px;color:#e2e8f0;font-size:17px;text-align:center;">
  <span class="ufs-typewriter-wrap">
    <span>Universal Freight Systems &mdash;</span>
    <span class="ufs-typewriter-text" data-ufs-typewriter='["Worldwide Land, Air & Sea Freight","All Client Packages Delivered Safely","Over 30 Years • Millions of Deliveries","Real-Time Barcode Verification"]'></span>
    <span class="ufs-typewriter-cursor" aria-hidden="true"></span>
  </span>
</p>
</div>
</div>
<div class="uls-element uls-element-7aca731 uls-button-align-stretch uls-widget uls-widget-form" data-e-type="widget" data-uls-id="7aca731" data-uls-settings='{"button_width":"30","step_next_label":"Next","step_previous_label":"Previous","step_type":"number_text","step_icon_shape":"circle"}' data-uls-type="widget" data-uls-widget="form.default">
<div class="uls-widget-container">
<form id="ufs-tracking-form" aria-label="Tracking #" class="uls-form" method="post" name="Tracking #" data-lookup-url="{{ route('track.lookup') }}" data-csrf="{{ csrf_token() }}" data-initial-code="{{ $initialCode ?? '' }}">
@csrf
<div class="uls-form-fields-wrapper uls-labels-">
<div class="uls-field-type-text uls-field-group uls-column uls-field-group-name uls-col-70 uls-field-required">
<label class="uls-field-label uls-screen-only" for="ufs-tracking-input">Tracking Code</label>
<input class="uls-field uls-size-md uls-field-textual" id="ufs-tracking-input" name="tracking_number" value="{{ $initialCode ?? '' }}" placeholder="Enter your tracking # (e.g. UFS-2026-849201)" required="required" size="1" type="text"/>
</div>
<div class="uls-field-group uls-column uls-field-type-submit uls-col-30 uls-form__buttons">
<button class="uls-button uls-size-md" type="submit"><span class="uls-button-content-wrapper"> <span class="uls-button-text">Track Shipment</span> </span></button>
</div>
</div>
</form>
<div style="margin-top:16px;text-align:center;color:#cbd5e1;font-size:13px;">
  Original Broker Authority Granted: <strong style="color:#fff;">{{ config('company.broker_authority_date') }}</strong> &bull;
  USDOT Registration: <strong style="color:#fff;">{{ config('company.usdot_registration_date') }}</strong> &bull;
  Official Line: <strong style="color:#FF8C20;">{{ config('company.phone') }}</strong>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
</div>
</div>
</div>
</section>
</div>

<!-- Animated Barcode Scanner & Verification Modal -->
<div class="ufs-scanner-overlay" id="ufs-scanner-overlay" role="dialog" aria-modal="true" aria-label="Scanning Shipment">
  <div class="ufs-scanner-modal">
    <div id="ufs-scanner-body"></div>
  </div>
</div>

<!-- Live Verified Shipment Result Dashboard -->
<section class="ufs-result-section" id="ufs-tracking-result" aria-live="polite">
  <div class="ufs-container" id="ufs-tracking-result-inner"></div>
</section>

@include('partials.fleet-gallery')
@include('partials.trust-strip')
@include('partials.reviews-section')

<footer class="uls uls-66 uls-location-footer" data-uls-id="66" data-uls-post-type="uls_library" data-uls-type="footer">
<section class="uls-section uls-top-section uls-element uls-element-d5d3c13 uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="d5d3c13" data-uls-settings='{"background_background":"classic"}' data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-25 uls-top-column uls-element uls-element-4034951" data-e-type="column" data-uls-id="4034951" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-238d69e uls-widget uls-widget-image" data-e-type="widget" data-uls-id="238d69e" data-uls-type="widget" data-uls-widget="image.default">
<div class="uls-widget-container">
<a href="{{ url('/') }}"><img alt="" class="attachment-large size-large uls-image-70" height="800" src="{{ asset('assets/images/logo.svg') }}" title="logo - Universal Logistics" width="800"/></a>
</div>
</div>
<div class="uls-element uls-element-05f5f25 uls-widget uls-widget-text-editor" data-e-type="widget" data-uls-id="05f5f25" data-uls-type="widget" data-uls-widget="text-editor.default">
<div class="uls-widget-container">
<p><span class="markedContent"><span dir="ltr" role="presentation">Where We Revolve Around You</span></span></p>
</div>
</div>
<div class="uls-element uls-element-01487ff uls-grid-align-tablet-left uls-grid-align-mobile-center uls-hidden-mobile uls-shape-rounded uls-grid-0 uls-grid-align-center uls-widget uls-widget-social-icons" data-e-type="widget" data-uls-id="01487ff" data-uls-type="widget" data-uls-widget="social-icons.default">
<div class="uls-widget-container">
<div class="uls-social-icons-wrapper uls-grid" role="list">
<span class="uls-grid-item" role="listitem"><a class="uls-icon uls-social-icon uls-social-icon-icon-Footer--linkedin-icon uls-repeater-item-477b0e5" href="https://www.linkedin.com/company/universal-logistics-services-inc-/" target="_blank"> <span class="uls-screen-only">Icon-Footer--linkedin-icon</span> <i aria-hidden="true" class="icon icon-Footer--linkedin-icon"></i> </a></span>
<span class="uls-grid-item" role="listitem"><a class="uls-icon uls-social-icon uls-social-icon-icon-Footer--Youtube-icon uls-repeater-item-6cf1b4b" href="https://www.youtube.com/channel/UC-uomGEpRo0PgU9ZwZCNwpw" target="_blank"> <span class="uls-screen-only">Icon-Footer--Youtube-icon</span> <i aria-hidden="true" class="icon icon-Footer--Youtube-icon"></i> </a></span>
</div>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-25 uls-top-column uls-element uls-element-f8f5108" data-e-type="column" data-uls-id="f8f5108" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-4dede32 uls-widget uls-widget-image" data-e-type="widget" data-uls-id="4dede32" data-uls-type="widget" data-uls-widget="image.default">
<div class="uls-widget-container">
<a href="https://nmsdc.org/"><img alt="" class="attachment-large size-large uls-image-69" height="800" src="{{ asset('assets/images/NMSDC.svg') }}" title="NMSDC - Universal Logistics" width="800"/></a>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-25 uls-top-column uls-element uls-element-7c0f451" data-e-type="column" data-uls-id="7c0f451" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-fa7b8be uls-icon-list--layout-traditional uls-list-item-link-full_width uls-widget uls-widget-icon-list" data-e-type="widget" data-uls-id="fa7b8be" data-uls-type="widget" data-uls-widget="icon-list.default">
<div class="uls-widget-container">
<ul class="uls-icon-list-items">
<li class="uls-icon-list-item">
<span class="uls-icon-list-icon"><i aria-hidden="true" class="icon icon-Footer--phone-icon"></i></span>
<span class="uls-icon-list-text">{{ config('company.phone') }}</span>
</li>
<li class="uls-icon-list-item">
<span class="uls-icon-list-icon"><i aria-hidden="true" class="icon icon-Footer--location-icon"></i></span>
<span class="uls-icon-list-text">5330 Stadium Trace, Suite 200 Hoover, Alabama, 35244</span>
</li>
<li class="uls-icon-list-item">
<a href="mailto:loadtender@ufsystems.com"><span class="uls-icon-list-icon"> <i aria-hidden="true" class="icon icon-Footer--email-icon"></i> </span> <span class="uls-icon-list-text">loadtender@ufsystems.com</span></a>
</li>
</ul>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-25 uls-top-column uls-element uls-element-2c0c7cf" data-e-type="column" data-uls-id="2c0c7cf" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-87c47f4 uls-ext-nav-layout-vertical e--pointer-none uls-nav-menu--dropdown-none uls-nav-menu--toggle uls-nav-menu--burger uls-ext-toggle-align-center uls-widget uls-widget-nav-menu" data-e-type="widget" data-uls-id="87c47f4" data-uls-settings='{"layout":"vertical","submenu_icon":{"value":"&lt;i class=\"fas fa-caret-down\" aria-hidden=\"true\"&gt;&lt;/i&gt;","library":"fa-solid"},"toggle":"burger"}' data-uls-type="widget" data-uls-widget="nav-menu.default">
<div class="uls-widget-container">
<nav aria-label="Menu" class="uls-nav-menu--main uls-nav-menu__container uls-nav-menu--layout-vertical e--pointer-none">
<ul class="uls-nav-menu sm-vertical" id="menu-1-87c47f4">
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-87">
<a class="uls-item" href="{{ url('/shippers') }}">Shippers</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-89">
<a class="uls-item" href="{{ url('/suppliers') }}">Suppliers</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-84">
<a class="uls-item" href="{{ url('/careers') }}">Careers</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2771">
<a class="uls-item" href="{{ url('/dedicated-contract-carriage') }}">Dedicated Contract Carriage</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2770">
<a class="uls-item" href="{{ url('/carrier-service-consulting') }}">Carrier Services &amp; Consulting</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2769">
<a class="uls-item" href="{{ url('/expedites') }}">Expedites</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-83">
<a class="uls-item" href="{{ url('/about') }}">About</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-85">
<a class="uls-item" href="{{ url('/contact-us') }}">Contact Us</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children menu-item-88">
<a class="uls-item" href="{{ url('/shipping-request') }}">Shipping Request<span class="sub-arrow"><i aria-hidden="true" class="fas fa-caret-down"></i></span></a>
<ul class="sub-menu uls-nav-menu--dropdown">
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-3107">
<a class="uls-sub-item" href="{{ url('/eta-calculator') }}" target="_blank">Universal ETA Calculator</a>
</li>
</ul>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2997">
<a class="uls-item" href="{{ url('/blogs') }}">Blogs</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3152">
<a class="uls-item" href="{{ url('/resources') }}">Resources</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-11177">
<a class="uls-item" href="{{ url('/team') }}">Team</a>
</li>
</ul>
</nav>
<div aria-expanded="false" aria-label="Menu Toggle" class="uls-menu-toggle" role="button" tabindex="0">
<i aria-hidden="true" class="uls-menu-toggle__icon--open uls-icon-menu-bar" role="presentation"></i>
<i aria-hidden="true" class="uls-menu-toggle__icon--close uls-icon-close" role="presentation"></i>
</div>
<nav aria-hidden="true" class="uls-nav-menu--dropdown uls-nav-menu__container">
<ul class="uls-nav-menu sm-vertical" id="menu-2-87c47f4">
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-87">
<a class="uls-item" href="{{ url('/shippers') }}" tabindex="-1">Shippers</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-89">
<a class="uls-item" href="{{ url('/suppliers') }}" tabindex="-1">Suppliers</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-84">
<a class="uls-item" href="{{ url('/careers') }}" tabindex="-1">Careers</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2771">
<a class="uls-item" href="{{ url('/dedicated-contract-carriage') }}" tabindex="-1">Dedicated Contract Carriage</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2770">
<a class="uls-item" href="{{ url('/carrier-service-consulting') }}" tabindex="-1">Carrier Services &amp; Consulting</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2769">
<a class="uls-item" href="{{ url('/expedites') }}" tabindex="-1">Expedites</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-83">
<a class="uls-item" href="{{ url('/about') }}" tabindex="-1">About</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-85">
<a class="uls-item" href="{{ url('/contact-us') }}" tabindex="-1">Contact Us</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-has-children menu-item-88">
<a class="uls-item" href="{{ url('/shipping-request') }}" tabindex="-1">Shipping Request<span class="sub-arrow"><i aria-hidden="true" class="fas fa-caret-down"></i></span></a>
<ul class="sub-menu uls-nav-menu--dropdown">
<li class="menu-item menu-item-type-custom menu-item-object-custom menu-item-3107">
<a class="uls-sub-item" href="{{ url('/eta-calculator') }}" tabindex="-1" target="_blank">Universal ETA Calculator</a>
</li>
</ul>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-2997">
<a class="uls-item" href="{{ url('/blogs') }}" tabindex="-1">Blogs</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-3152">
<a class="uls-item" href="{{ url('/resources') }}" tabindex="-1">Resources</a>
</li>
<li class="menu-item menu-item-type-post_type menu-item-object-page menu-item-11177">
<a class="uls-item" href="{{ url('/team') }}" tabindex="-1">Team</a>
</li>
</ul>
</nav>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="uls-section uls-top-section uls-element uls-element-c3b03a6 uls-hidden-desktop uls-hidden-tablet uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="c3b03a6" data-uls-settings='{"background_background":"classic"}' data-uls-type="section">
<div class="uls-container uls-column-gap-no">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-c9466ab" data-e-type="column" data-uls-id="c9466ab" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-92b2d09 uls-grid-align-tablet-left uls-grid-align-mobile-center uls-shape-rounded uls-grid-0 uls-grid-align-center uls-widget uls-widget-social-icons" data-e-type="widget" data-uls-id="92b2d09" data-uls-type="widget" data-uls-widget="social-icons.default">
<div class="uls-widget-container">
<div class="uls-social-icons-wrapper uls-grid" role="list">
<span class="uls-grid-item" role="listitem"><a class="uls-icon uls-social-icon uls-social-icon-icon-Footer--linkedin-icon uls-repeater-item-477b0e5" href="https://www.linkedin.com/company/universal-logistics-services-inc-/" target="_blank"> <span class="uls-screen-only">Icon-Footer--linkedin-icon</span> <i aria-hidden="true" class="icon icon-Footer--linkedin-icon"></i> </a></span>
<span class="uls-grid-item" role="listitem"><a class="uls-icon uls-social-icon uls-social-icon-icon-Footer--Youtube-icon uls-repeater-item-6cf1b4b" href="https://www.youtube.com/channel/UC-uomGEpRo0PgU9ZwZCNwpw" target="_blank"> <span class="uls-screen-only">Icon-Footer--Youtube-icon</span> <i aria-hidden="true" class="icon icon-Footer--Youtube-icon"></i> </a></span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="uls-section uls-top-section uls-element uls-element-1cdde21 uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="1cdde21" data-uls-settings='{"background_background":"classic"}' data-uls-type="section">
<div class="uls-container uls-column-gap-no">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-618a7e6" data-e-type="column" data-uls-id="618a7e6" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-367be85 uls-widget uls-widget-text-editor" data-e-type="widget" data-uls-id="367be85" data-uls-type="widget" data-uls-widget="text-editor.default">
<div class="uls-widget-container">
<p>©{{ date('Y') }} Universal Freight Systems &bull; Original Broker Authority: {{ config('company.broker_authority_date') }} &bull; USDOT: {{ config('company.usdot_registration_date') }}</p>
<p><a href="{{ url('/universal-logistics-services-privacy-policy') }}">Privacy Policy</a><br/><br/><a href="{{ url('/sms-terms-and-conditions') }}">SMS Terms &amp;  Conditions</a></p>
<p>Powered by <a href="http://n6marketing.com" rel="noopener" target="_blank">N6 Marketing</a></p>
</div>
</div>
</div>
</div>
</div>
</section>
</footer>
@endsection

@push('scripts')
  <script defer src="{{ asset('js/pages/track-your-shipment.js') }}"></script>
  <script defer src="{{ asset('js/ufs-tracker.js') }}"></script>
@endpush
