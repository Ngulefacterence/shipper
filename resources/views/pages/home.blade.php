@extends('layouts.app')

@section('title', 'Universal Freight Systems — Worldwide Land, Air & Sea Freight Provider')
@section('meta_description', 'Universal Freight Systems: Over 30 years of industry experience and millions of deliveries completed worldwide across Land, Air, and Sea freight. Track your shipment online.')
@section('body_class', 'home uls-singular page-template page-template-uls_header_footer page page-id-201 uls-custom-logo uls-embed-responsive uls-theme-uls-theme eio-default ehf-header ehf-template-uls-theme ehf-stylesheet-uls-theme uls-theme-default uls-default uls-template-full-width uls-kit-6 uls-page uls-page-201')

@push('styles')
  <link href="{{ asset('css/pages/home.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="uls uls-201" data-uls-id="201" data-uls-post-type="page" data-uls-type="uls-page">
<section class="uls-section uls-top-section uls-element uls-element-29fc95c uls-section-full_width uls-section-height-min-height uls-section-height-default uls-section-items-middle" data-e-type="section" data-uls-id="29fc95c" data-uls-settings='{"background_background":"video","background_video_link":"/assets/videos/Location-Sizzle-15-SEC-LOOP-COMPRESSED.mp4","background_play_on_mobile":"yes"}' data-uls-type="section">
<div class="uls-background-video-container">
<video autoplay="" class="uls-background-video-hosted" loop="" muted="" playsinline="" role="presentation"></video>
</div>
<div class="uls-background-overlay"></div>
<div class="uls-container uls-column-gap-no">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-032289d" data-e-type="column" data-uls-id="032289d" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-2a8cac3 uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="2a8cac3" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">Where We<span style="color:#FF8C20"> Revolve</span> Around You</h2>
</div>
</div>
<div class="uls-element uls-element-1017494 uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="1017494" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h1 class="uls-heading-title uls-size-default">Your Premier Worldwide Transportation &amp; Logistics Provider</h1>
<div style="margin-top:16px;text-align:center;">
  <div class="ufs-float-pill">
    <span>Universal Freight Systems:</span>
    <span class="ufs-typewriter-text" data-ufs-typewriter='["Land, Air & Sea Freight Worldwide","All Client Packages Delivered Safely","30+ Years Experience • Millions of Deliveries","Broker Authority Since May 27, 2003"]'></span>
    <span class="ufs-typewriter-cursor" aria-hidden="true"></span>
  </div>
</div>
<div style="margin-top:20px;display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
  <a href="{{ route('track-shipment') }}" style="background:#FF8C20;color:#ffffff;padding:13px 28px;border-radius:999px;font-weight:700;font-size:15px;text-decoration:none;box-shadow:0 10px 26px rgba(255,140,32,0.4);">Track Your Shipment &rarr;</a>
  <a href="tel:+19379655387" style="background:rgba(15,60,105,0.88);color:#ffffff;padding:13px 24px;border-radius:999px;font-weight:700;font-size:15px;text-decoration:none;border:1px solid rgba(255,255,255,0.28);">Official Line: {{ config('company.phone') }}</a>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="uls-section uls-top-section uls-element uls-element-a884ab9 uls-section-height-min-height uls-section-boxed uls-section-height-default uls-section-items-middle" data-e-type="section" data-uls-id="a884ab9" data-uls-settings='{"background_background":"classic"}' data-uls-type="section">
<div class="uls-background-overlay"></div>
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-40a6a7e" data-e-type="column" data-uls-id="40a6a7e" data-uls-type="column">
<div class="uls-widget-wrap"></div>
</div>
</div>
</section>
<section class="uls-section uls-top-section uls-element uls-element-3a839d7 uls-section-height-min-height uls-section-boxed uls-section-height-default uls-section-items-middle" data-e-type="section" data-uls-id="3a839d7" data-uls-settings='{"background_background":"classic"}' data-uls-type="section">
<div class="uls-background-overlay"></div>
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-19b6067" data-e-type="column" data-uls-id="19b6067" data-uls-type="column">
<div class="uls-widget-wrap"></div>
</div>
</div>
</section>
<section class="uls-section uls-top-section uls-element uls-element-28ea0c1 uls-section-height-full uls-section-items-top uls-section-boxed uls-section-height-default" data-e-type="section" data-uls-id="28ea0c1" data-uls-settings='{"background_background":"classic"}' data-uls-type="section">
<div class="uls-background-overlay"></div>
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-50 uls-top-column uls-element uls-element-facd5cb" data-e-type="column" data-uls-id="facd5cb" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-334064b uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="334064b" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">OVER 30 YEARS OF<br/>TRUSTED DELIVERIES</h2>
</div>
</div>
<div class="uls-element uls-element-ba41a0c uls-view-stacked uls-widget__width-auto uls-widget-tablet__width-auto uls-widget-mobile__width-auto uls-absolute uls-shape-circle uls-widget uls-widget-icon" data-e-type="widget" data-uls-id="ba41a0c" data-uls-settings='{"_position":"absolute"}' data-uls-type="widget" data-uls-widget="icon.default">
<div class="uls-widget-container">
<div class="uls-icon-wrapper">
<a class="uls-icon" href="#uls-action%3Aaction%3Dlightbox%26settings%3DeyJ0eXBlIjoidmlkZW8iLCJ2aWRlb1R5cGUiOiJ5b3V0dWJlIiwidXJsIjoiaHR0cHM6XC9cL3d3dy55b3V0dWJlLmNvbVwvZW1iZWRcL3hhd0lFVHEzQ1k0P2ZlYXR1cmU9b2VtYmVkIn0%3D"><i aria-hidden="true" class="fas fa-play"></i></a>
</div>
</div>
</div>
<div class="uls-element uls-element-76f450e uls-widget uls-widget-text-editor" data-e-type="widget" data-uls-id="76f450e" data-uls-type="widget" data-uls-widget="text-editor.default">
<div class="uls-widget-container">
<p>We are <strong>Universal Freight Systems</strong>, an experienced worldwide transportation and logistics service provider with <strong>over 30 years of industry experience</strong> and <strong>millions of deliveries completed</strong>. With our original broker authority granted <strong>May 27, 2003</strong> and USDOT registration on <strong>November 19, 2011</strong>, we move all kinds of client packages safely across <strong>Land Freight, Air Freight, and Sea Freight</strong>—from commercial cargo and electronics to household goods and specialized live transport. Reach out on our official line at <strong>{{ config('company.phone') }}</strong> and let’s revolve around you!</p>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-50 uls-top-column uls-element uls-element-a8d0568" data-e-type="column" data-uls-id="a8d0568" data-uls-type="column">
<div class="uls-widget-wrap"></div>
</div>
</div>
</section>
<section class="uls-section uls-top-section uls-element uls-element-3c167b7 uls-section-height-min-height uls-section-boxed uls-section-height-default uls-section-items-middle" data-e-type="section" data-uls-id="3c167b7" data-uls-settings='{"background_background":"gradient"}' data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-50 uls-top-column uls-element uls-element-e6c3fc9" data-e-type="column" data-uls-id="e6c3fc9" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-123e29b uls-widget uls-widget-image" data-e-type="widget" data-uls-id="123e29b" data-uls-type="widget" data-uls-widget="image.default">
<div class="uls-widget-container">
<img alt="" class="attachment-large size-large uls-image-10915" decoding="async" height="671" sizes="(max-width: 800px) 100vw, 800px" src="{{ asset('assets/images/ULS-Carrier-Performance-Recognition.png') }}" srcset="{{ asset('assets/images/ULS-Carrier-Performance-Recognition.png') }} 940w, {{ asset('assets/images/ULS-Carrier-Performance-Recognition-300x251.png') }} 300w, {{ asset('assets/images/ULS-Carrier-Performance-Recognition-768x644.png') }} 768w" title="ULS Carrier Performance Recognition - Universal Logistics - Universal Logistics" width="800"/>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-50 uls-top-column uls-element uls-element-4e7276f" data-e-type="column" data-uls-id="4e7276f" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-d862c20 uls-widget uls-widget-text-editor" data-e-type="widget" data-uls-id="d862c20" data-uls-type="widget" data-uls-widget="text-editor.default">
<div class="uls-widget-container">
<p>We’re honored to have received a <strong>Carrier Performance Recognition</strong> from a top 3 automotive manufacturer for Outstanding Delivery Time and over 10,000 loads with a 90% on-time delivery score!</p>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="uls-section uls-top-section uls-element uls-element-5ad919a uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="5ad919a" data-uls-settings='{"background_background":"classic","shape_divider_top":"opacity-fan"}' data-uls-type="section">
<div class="uls-background-overlay"></div>
<div aria-hidden="true" class="uls-shape uls-shape-top" data-negative="false">
<svg preserveaspectratio="none" viewbox="0 0 283.5 19.6" xmlns="http://www.w3.org/2000/svg">
<path class="uls-shape-fill" d="M0 0L0 18.8 141.8 4.1 283.5 18.8 283.5 0z" style="opacity:0.33"></path>
<path class="uls-shape-fill" d="M0 0L0 12.6 141.8 4 283.5 12.6 283.5 0z" style="opacity:0.33"></path>
<path class="uls-shape-fill" d="M0 0L0 6.4 141.8 4 283.5 6.4 283.5 0z" style="opacity:0.33"></path>
<path class="uls-shape-fill" d="M0 0L0 1.2 141.8 4 283.5 1.2 283.5 0z"></path>
</svg>
</div>
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-ca3070a" data-e-type="column" data-uls-id="ca3070a" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<section class="uls-section uls-inner-section uls-element uls-element-42e73d9 uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="42e73d9" data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-33 uls-inner-column uls-element uls-element-aeb8869" data-e-type="column" data-uls-id="aeb8869" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-e5af8b8 uls-widget uls-widget-image" data-e-type="widget" data-uls-id="e5af8b8" data-uls-type="widget" data-uls-widget="image.default">
<div class="uls-widget-container">
<a href="{{ url('/shippers') }}"><img alt="" class="attachment-large size-large uls-image-246" decoding="async" height="324" sizes="(max-width: 324px) 100vw, 324px" src="{{ asset('assets/images/Landing-shippers-image.png') }}" srcset="{{ asset('assets/images/Landing-shippers-image.png') }} 324w, {{ asset('assets/images/Landing-shippers-image-300x300.png') }} 300w, {{ asset('assets/images/Landing-shippers-image-150x150.png') }} 150w" title="Landing- shippers image - Universal Logistics - Universal Logistics" width="324"/></a>
</div>
</div>
<div class="uls-element uls-element-c3fc1f8 uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="c3fc1f8" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">SHIPPERS</h2>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-33 uls-inner-column uls-element uls-element-cc90d8b" data-e-type="column" data-uls-id="cc90d8b" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-2faf2b2 uls-widget uls-widget-image" data-e-type="widget" data-uls-id="2faf2b2" data-uls-type="widget" data-uls-widget="image.default">
<div class="uls-widget-container">
<a href="{{ url('/suppliers') }}"><img alt="" class="attachment-large size-large uls-image-247" decoding="async" height="324" sizes="(max-width: 324px) 100vw, 324px" src="{{ asset('assets/images/Landing-suppliers-image.png') }}" srcset="{{ asset('assets/images/Landing-suppliers-image.png') }} 324w, {{ asset('assets/images/Landing-suppliers-image-300x300.png') }} 300w, {{ asset('assets/images/Landing-suppliers-image-150x150.png') }} 150w" title="Landing- suppliers image - Universal Logistics - Universal Logistics" width="324"/></a>
</div>
</div>
<div class="uls-element uls-element-21bee90 uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="21bee90" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">SUPPLIERS</h2>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-33 uls-inner-column uls-element uls-element-83e7daa" data-e-type="column" data-uls-id="83e7daa" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-4325074 uls-widget uls-widget-image" data-e-type="widget" data-uls-id="4325074" data-uls-type="widget" data-uls-widget="image.default">
<div class="uls-widget-container">
<a href="{{ url('/careers') }}"><img alt="" class="attachment-large size-large uls-image-248" decoding="async" height="324" sizes="(max-width: 324px) 100vw, 324px" src="{{ asset('assets/images/Landing-careers-image.png') }}" srcset="{{ asset('assets/images/Landing-careers-image.png') }} 324w, {{ asset('assets/images/Landing-careers-image-300x300.png') }} 300w, {{ asset('assets/images/Landing-careers-image-150x150.png') }} 150w" title="Landing- careers image - Universal Logistics - Universal Logistics" width="324"/></a>
</div>
</div>
<div class="uls-element uls-element-b728d43 uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="b728d43" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">CAREERS</h2>
</div>
</div>
</div>
</div>
</div>
</section>
<div class="uls-element uls-element-46d4129 uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="46d4129" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">OUR PREMIER LOGISTIC SERVICES</h2>
</div>
</div>
<section class="uls-section uls-inner-section uls-element uls-element-7530088 uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="7530088" data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-33 uls-inner-column uls-element uls-element-ec9c8da" data-e-type="column" data-uls-id="ec9c8da" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-d8ddc63 uls-widget uls-widget-image" data-e-type="widget" data-uls-id="d8ddc63" data-uls-type="widget" data-uls-widget="image.default">
<div class="uls-widget-container">
<img alt="" class="attachment-large size-large uls-image-2455" decoding="async" height="221" sizes="(max-width: 221px) 100vw, 221px" src="{{ asset('assets/images/Landing-contract-image.png') }}" srcset="{{ asset('assets/images/Landing-contract-image.png') }} 221w, {{ asset('assets/images/Landing-contract-image-150x150.png') }} 150w" title="Landing- contract image - Universal Logistics - Universal Logistics" width="221"/>
</div>
</div>
<div class="uls-element uls-element-42cf56b eq_title uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="42cf56b" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">Dedicated Contract Carriage</h2>
</div>
</div>
<div class="uls-element uls-element-7fe63d1 eq_text uls-widget uls-widget-text-editor" data-e-type="widget" data-uls-id="7fe63d1" data-uls-type="widget" data-uls-widget="text-editor.default">
<div class="uls-widget-container">
<p>Our Dedicated Contract Carriage provides a turnkey solution for superior customer service. We specialize in three types of dedicated contract carriage services:</p>
<ul>
<li>Fleet Creation</li>
<li>Fleet Enhancement</li>
<li>Fleet Replacement</li>
</ul>
</div>
</div>
<div class="uls-element uls-element-aeebc1b uls-align-center uls-widget uls-widget-button" data-e-type="widget" data-uls-id="aeebc1b" data-uls-type="widget" data-uls-widget="button.default">
<div class="uls-widget-container">
<div class="uls-button-wrapper">
<a class="uls-button uls-button-link uls-size-sm" href="{{ url('/dedicated-contract-carriage') }}"><span class="uls-button-content-wrapper"> <span class="uls-button-text">Learn More</span> </span></a>
</div>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-33 uls-inner-column uls-element uls-element-1014a01" data-e-type="column" data-uls-id="1014a01" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-3a5b8ef uls-widget uls-widget-image" data-e-type="widget" data-uls-id="3a5b8ef" data-uls-type="widget" data-uls-widget="image.default">
<div class="uls-widget-container">
<img alt="" class="attachment-large size-large uls-image-293" decoding="async" height="221" sizes="(max-width: 221px) 100vw, 221px" src="{{ asset('assets/images/Landing-irregular-image.png') }}" srcset="{{ asset('assets/images/Landing-irregular-image.png') }} 221w, {{ asset('assets/images/Landing-irregular-image-150x150.png') }} 150w" title="Landing- irregular image - Universal Logistics - Universal Logistics" width="221"/>
</div>
</div>
<div class="uls-element uls-element-32737d4 eq_title uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="32737d4" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">Expedites</h2>
</div>
</div>
<div class="uls-element uls-element-5f37cf4 eq_text uls-widget uls-widget-text-editor" data-e-type="widget" data-uls-id="5f37cf4" data-uls-type="widget" data-uls-widget="text-editor.default">
<div class="uls-widget-container">
<p>Our professional staff’s combined 150+ years in the industry, allows us to provide you unparalleled service levels and an unparalleled experience. We are experts in:</p>
<ul>
<li>Moving truckload + less-than-truckload expedites</li>
<li>Moving your truckload at the right time</li>
<li>Moving your truckload for the best price possible.</li>
</ul>
</div>
</div>
<div class="uls-element uls-element-d0ca67b uls-align-center uls-widget uls-widget-button" data-e-type="widget" data-uls-id="d0ca67b" data-uls-type="widget" data-uls-widget="button.default">
<div class="uls-widget-container">
<div class="uls-button-wrapper">
<a class="uls-button uls-button-link uls-size-sm" href="{{ url('/expedites') }}"><span class="uls-button-content-wrapper"> <span class="uls-button-text">Learn More</span> </span></a>
</div>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-33 uls-inner-column uls-element uls-element-85aa42f" data-e-type="column" data-uls-id="85aa42f" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-80cb422 uls-widget uls-widget-image" data-e-type="widget" data-uls-id="80cb422" data-uls-type="widget" data-uls-widget="image.default">
<div class="uls-widget-container">
<img alt="" class="attachment-large size-large uls-image-292" decoding="async" height="221" sizes="(max-width: 221px) 100vw, 221px" src="{{ asset('assets/images/Landing-logistics-image.png') }}" srcset="{{ asset('assets/images/Landing-logistics-image.png') }} 221w, {{ asset('assets/images/Landing-logistics-image-150x150.png') }} 150w" title="Landing- logistics image - Universal Logistics - Universal Logistics" width="221"/>
</div>
</div>
<div class="uls-element uls-element-85b7a10 eq_title uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="85b7a10" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default"><a href="{{ url('/carrier-service-consulting') }}">Carrier Services &amp; Consulting</a></h2>
</div>
</div>
<div class="uls-element uls-element-eb6a8ac eq_text uls-widget uls-widget-text-editor" data-e-type="widget" data-uls-id="eb6a8ac" data-uls-type="widget" data-uls-widget="text-editor.default">
<div class="uls-widget-container">
<p>Our experts deliver superior service, no matter the size or scope of your logistic management projects. We manage your logistics needs through in-depth discovery, planning and preparation before any work is performed.</p>
<ul>
<li>Carrier Procurement + Contracting/Performance Tracking</li>
<li>Custom Shipment Consolidation/Optimization + Reporting/Tracking</li>
<li>Management of Carrier Authority + Insurance/ Audit + Payment Services</li>
</ul>
</div>
</div>
<div class="uls-element uls-element-e412f38 uls-align-center uls-widget uls-widget-button" data-e-type="widget" data-uls-id="e412f38" data-uls-type="widget" data-uls-widget="button.default">
<div class="uls-widget-container">
<div class="uls-button-wrapper">
<a class="uls-button uls-button-link uls-size-sm" href="{{ url('/carrier-service-consulting') }}"><span class="uls-button-content-wrapper"> <span class="uls-button-text">Learn More</span> </span></a>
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
<section class="uls-section uls-top-section uls-element uls-element-8f4042c uls-hidden-tablet uls-hidden-mobile uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="8f4042c" data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-7c9d680" data-e-type="column" data-uls-id="7c9d680" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-ca8c9af uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="ca8c9af" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">The Universal process</h2>
</div>
</div>
<section class="uls-section uls-inner-section uls-element uls-element-582b391 uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="582b391" data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-25 uls-inner-column uls-element uls-element-4668fc4" data-e-type="column" data-uls-id="4668fc4" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-8dcac48 uls-flip-box--effect-zoom-out uls-widget uls-widget-flip-box" data-e-type="widget" data-uls-id="8dcac48" data-uls-type="widget" data-uls-widget="flip-box.default">
<div class="uls-widget-container">
<div class="uls-flip-box" tabindex="0">
<div class="uls-flip-box__layer uls-flip-box__front">
<div class="uls-flip-box__layer__overlay">
<div class="uls-flip-box__layer__inner">
<div class="uls-icon-wrapper uls-view-default">
<div class="uls-icon">
<i aria-hidden="true" class="fas fa-phone-alt"></i>
</div>
</div>
<h3 class="uls-flip-box__layer__title">Receiving a Quote</h3>
</div>
</div>
</div>
<div class="uls-flip-box__layer uls-flip-box__back">
<div class="uls-flip-box__layer__overlay">
<div class="uls-flip-box__layer__inner">
<h3 class="uls-flip-box__layer__title">We receive your quote via email, call, and texts</h3>
<div class="uls-flip-box__layer__description">Once we receive the quote and the load information, that gets processed into our system.</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-25 uls-inner-column uls-element uls-element-57c24f3" data-e-type="column" data-uls-id="57c24f3" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-ca3155a uls-flip-box--effect-zoom-out uls-widget uls-widget-flip-box" data-e-type="widget" data-uls-id="ca3155a" data-uls-type="widget" data-uls-widget="flip-box.default">
<div class="uls-widget-container">
<div class="uls-flip-box" tabindex="0">
<div class="uls-flip-box__layer uls-flip-box__front">
<div class="uls-flip-box__layer__overlay">
<div class="uls-flip-box__layer__inner">
<div class="uls-icon-wrapper uls-view-default">
<div class="uls-icon">
<i aria-hidden="true" class="far fa-clock"></i>
</div>
</div>
<h3 class="uls-flip-box__layer__title">Quick Response Time</h3>
</div>
</div>
</div>
<div class="uls-flip-box__layer uls-flip-box__back">
<div class="uls-flip-box__layer__overlay">
<div class="uls-flip-box__layer__inner">
<h3 class="uls-flip-box__layer__title">We reply back to you within 5 minutes</h3>
<div class="uls-flip-box__layer__description">We reply back to you within 5 minutes with the options &amp; pricing, the best possible ETA, have the option ready to be positioned and source a dedicated solution if part of the request.</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-25 uls-inner-column uls-element uls-element-9b127ef" data-e-type="column" data-uls-id="9b127ef" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-6407e4f uls-flip-box--effect-zoom-out uls-widget uls-widget-flip-box" data-e-type="widget" data-uls-id="6407e4f" data-uls-type="widget" data-uls-widget="flip-box.default">
<div class="uls-widget-container">
<div class="uls-flip-box" tabindex="0">
<div class="uls-flip-box__layer uls-flip-box__front">
<div class="uls-flip-box__layer__overlay">
<div class="uls-flip-box__layer__inner">
<div class="uls-icon-wrapper uls-view-default">
<div class="uls-icon">
<i aria-hidden="true" class="far fa-edit"></i>
</div>
</div>
<h3 class="uls-flip-box__layer__title">Assigning</h3>
</div>
</div>
</div>
<div class="uls-flip-box__layer uls-flip-box__back">
<div class="uls-flip-box__layer__overlay">
<div class="uls-flip-box__layer__inner">
<h3 class="uls-flip-box__layer__title">We Assign our Equipment</h3>
<div class="uls-flip-box__layer__description">We get equipment assigned, and you choose how you want to stay updated (via email, calls, texts, or online). If the solution is dedicated, we'll get the equipment ready to be positioned.</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-25 uls-inner-column uls-element uls-element-7c7297c" data-e-type="column" data-uls-id="7c7297c" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-eb10912 uls-flip-box--effect-zoom-out uls-widget uls-widget-flip-box" data-e-type="widget" data-uls-id="eb10912" data-uls-type="widget" data-uls-widget="flip-box.default">
<div class="uls-widget-container">
<div class="uls-flip-box" tabindex="0">
<div class="uls-flip-box__layer uls-flip-box__front">
<div class="uls-flip-box__layer__overlay">
<div class="uls-flip-box__layer__inner">
<div class="uls-icon-wrapper uls-view-default">
<div class="uls-icon">
<i aria-hidden="true" class="fas fa-people-arrows"></i>
</div>
</div>
<h3 class="uls-flip-box__layer__title">Updates</h3>
</div>
</div>
</div>
<div class="uls-flip-box__layer uls-flip-box__back">
<div class="uls-flip-box__layer__overlay">
<div class="uls-flip-box__layer__inner">
<h3 class="uls-flip-box__layer__title">We'll Keep you Updated</h3>
<div class="uls-flip-box__layer__description">We provide detail updates of each milestone of the trip, and will continue to provide those updates until the shipment or project is finished.</div>
</div>
</div>
</div>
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
<section class="uls-section uls-top-section uls-element uls-element-f001778 uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="f001778" data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-50 uls-top-column uls-element uls-element-b282aa5" data-e-type="column" data-uls-id="b282aa5" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-569d3bf uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="569d3bf" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">Want to Keep Up With All Things Universal? Subscribe to Our Monthly Newsletter!</h2>
</div>
</div>
</div>
</div>
<div class="uls-column uls-col-50 uls-top-column uls-element uls-element-8d4ae5f" data-e-type="column" data-uls-id="8d4ae5f" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-3e9f45e uls-button-align-start uls-widget uls-widget-form" data-e-type="widget" data-uls-id="3e9f45e" data-uls-settings='{"step_next_label":"Next","step_previous_label":"Previous","button_width":"100","step_type":"number_text","step_icon_shape":"circle"}' data-uls-type="widget" data-uls-widget="form.default">
<div class="uls-widget-container">
<form aria-label="Newsletter Subscribe Form" class="uls-form" method="post" name="Newsletter Subscribe Form">
<input name="post_id" type="hidden" value="201"/>
<input name="form_id" type="hidden" value="3e9f45e"/>
<input name="referer_title" type="hidden" value="Premier Transportation &amp; Logistics Provider Since 1999"/>
<input name="queried_id" type="hidden" value="201"/>
<div class="uls-form-fields-wrapper uls-labels-above">
<div class="uls-field-type-text uls-field-group uls-column uls-field-group-name uls-col-100 uls-field-required uls-mark-required">
<label class="uls-field-label" for="form-field-name">Name</label>
<input class="uls-field uls-size-sm uls-field-textual" id="form-field-name" name="form_fields[name]" placeholder="Name" required="required" size="1" type="text"/>
</div>
<div class="uls-field-type-email uls-field-group uls-column uls-field-group-email uls-col-100 uls-field-required uls-mark-required">
<label class="uls-field-label" for="form-field-email">Email</label>
<input class="uls-field uls-size-sm uls-field-textual" id="form-field-email" name="form_fields[email]" placeholder="Email" required="required" size="1" type="email"/>
</div>
<div class="uls-field-group uls-column uls-field-type-submit uls-col-100 uls-form__buttons">
<button class="uls-button uls-size-sm" type="submit"><span class="uls-button-content-wrapper"> <span class="uls-button-text">Subscribe!</span> </span></button>
</div>
</div>
</form>
</div>
</div>
</div>
</div>
</div>
</section>
<section class="uls-section uls-top-section uls-element uls-element-c2bf484 uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="c2bf484" data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-c672425" data-e-type="column" data-uls-id="c672425" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-f3c30ff uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="f3c30ff" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">ON TIME, EVERY TIME</h2>
</div>
</div>
<div class="uls-element uls-element-7b20d56 uls-widget uls-widget-text-editor" data-e-type="widget" data-uls-id="7b20d56" data-uls-type="widget" data-uls-widget="text-editor.default">
<div class="uls-widget-container">
<p>With 150 years combined experience in the transportation &amp; logistics industry, we strive to deliver your shipments from Point A to Point B on-time and worry-free.</p>
</div>
</div>
<section class="uls-section uls-inner-section uls-element uls-element-5d5f687 uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="5d5f687" data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-100 uls-inner-column uls-element uls-element-7852950" data-e-type="column" data-uls-id="7852950" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-be48a7a uls-widget uls-widget-video" data-e-type="widget" data-uls-id="be48a7a" data-uls-settings='{"youtube_url":"https://youtu.be/z5gvjigdr6k","show_image_overlay":"yes","image_overlay":{"url":"/assets/images/Landing-what-makes-universal-different-video.png","id":398,"size":"","alt":"","source":"library"},"video_type":"youtube"}' data-uls-type="widget" data-uls-widget="video.default">
<div class="uls-widget-container">
<div class="uls-wrapper uls-open-inline">
<div class="uls-video"></div>
<div class="uls-custom-embed-image-overlay" style="background-image: url({{ asset('assets/images/Landing-what-makes-universal-different-video.png') }});"></div>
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
<section class="uls-section uls-top-section uls-element uls-element-532cb75 uls-section-boxed uls-section-height-default uls-section-height-default" data-e-type="section" data-uls-id="532cb75" data-uls-type="section">
<div class="uls-container uls-column-gap-default">
<div class="uls-column uls-col-100 uls-top-column uls-element uls-element-c0907c7" data-e-type="column" data-uls-id="c0907c7" data-uls-type="column">
<div class="uls-widget-wrap uls-element-populated">
<div class="uls-element uls-element-5edb2f1 uls-widget uls-widget-heading" data-e-type="widget" data-uls-id="5edb2f1" data-uls-type="widget" data-uls-widget="heading.default">
<div class="uls-widget-container">
<h2 class="uls-heading-title uls-size-default">OUR AFFILIATIONS</h2>
</div>
</div>
<div class="uls-element uls-element-b3292c2 uls-widget uls-widget-image-carousel" data-e-type="widget" data-uls-id="b3292c2" data-uls-settings='{"navigation":"none","slides_to_show_tablet":"3","slides_to_show_mobile":"2","image_spacing_custom":{"unit":"px","size":45,"sizes":[]},"autoplay":"yes","pause_on_hover":"yes","pause_on_interaction":"yes","autoplay_speed":5000,"infinite":"yes","speed":500,"image_spacing_custom_tablet":{"unit":"px","size":"","sizes":[]},"image_spacing_custom_mobile":{"unit":"px","size":"","sizes":[]}}' data-uls-type="widget" data-uls-widget="image-carousel.default">
<div class="uls-widget-container">
<div aria-label="Image Carousel" aria-roledescription="carousel" class="uls-image-carousel-wrapper swiper" dir="ltr" role="region">
<div aria-live="off" class="uls-image-carousel swiper-wrapper">
<div aria-label="1 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="#image_title" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/TIA.svg') }}"/>
</figure>
</div>
<div aria-label="2 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="smartway-transport-partnership-vector-logo" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/smartway-transport-partnership-vector-logo.png') }}"/>
</figure>
</div>
<div aria-label="3 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="NMSDC" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/NMSDC.jpeg') }}"/>
</figure>
</div>
<div aria-label="4 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="msstate_vertical_maroon_wwhitebanner_large" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/msstate_vertical_maroon_wwhitebanner_large.png') }}"/>
</figure>
</div>
<div aria-label="5 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="AAMA" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/AAMA.png') }}"/>
</figure>
</div>
<div aria-label="6 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="Mcleoud" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/Mcleoud.png') }}"/>
</figure>
</div>
<div aria-label="7 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="Descartes_Logo_CMYK" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/Descartes_Logo_CMYK.png') }}"/>
</figure>
</div>
<div aria-label="8 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="sb_dark_horizontal_rgb" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/sb_dark_horizontal_rgb.png') }}"/>
</figure>
</div>
<div aria-label="9 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="Trucker-Tools-logo-red-final-600W" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/Trucker-Tools-logo-red-final-600W.png') }}"/>
</figure>
</div>
<div aria-label="10 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="DAT Logo_DAT F_A_vertical_digital blue" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/DAT-Logo_DAT-F_A_vertical_digital-blue.png') }}"/>
</figure>
</div>
<div aria-label="11 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="EROAD_LogoWithWordmark_RGB" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/EROAD_LogoWithWordmark_RGB.png') }}"/>
</figure>
</div>
<div aria-label="12 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="Reliance partners" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/Reliance-partners.png') }}"/>
</figure>
</div>
<div aria-label="13 of 13" aria-roledescription="slide" class="swiper-slide" role="group">
<figure class="swiper-sliduls-inner">
<img alt="ecovadis" class="swiper-slide-image" decoding="async" src="{{ asset('assets/images/ecovadis.png') }}"/>
</figure>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
</div>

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
<p>©2025 Universal Logistics Services</p>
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
  <script defer src="{{ asset('js/pages/home.js') }}"></script>
@endpush
