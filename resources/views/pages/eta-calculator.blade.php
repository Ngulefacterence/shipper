@extends('layouts.app')

@section('title', 'Universal ETA Calculator - Universal Logistics Services')
@section('meta_description', 'Calculate estimated freight transit time and arrival with the Universal Logistics Services ETA Calculator.')
@section('body_class', 'page-eta-calculator')

@push('styles')
  <link href="{{ asset('css/pages/eta-calculator.css') }}" rel="stylesheet">
@endpush

@section('content')
<main class="page-main">
<section class="eta-banner">
<div class="container">
<img alt="Universal Logistics Services" class="eta-banner__logo" src="{{ asset('assets/images/eta-logo1.png') }}"/>
<h1>Universal ETA Calculator</h1>
<p>Estimate transit time, HOS rest breaks, and arrival time for solo or team freight.</p>
</div>
</section>
<section class="eta-workspace">
<div class="container eta-grid">
<form class="eta-card" id="eta-form" novalidate="">
<div class="eta-field">
<label for="eta-origin">Origin City / Address</label>
<input id="eta-origin" placeholder="e.g., Birmingham, AL" required="" type="text"/>
</div>
<div class="eta-field">
<label for="eta-destination">Destination City / Address</label>
<input id="eta-destination" placeholder="e.g., Detroit, MI" required="" type="text"/>
</div>
<div class="eta-row">
<div class="eta-field">
<label for="eta-miles">Estimated Distance (miles)</label>
<input id="eta-miles" min="1" placeholder="e.g., 735" required="" step="1" type="number"/>
</div>
<div class="eta-field">
<label for="eta-mph">Average Speed (MPH)</label>
<input id="eta-mph" max="80" min="20" required="" type="number" value="55"/>
</div>
</div>
<div class="eta-row">
<div class="eta-field">
<label for="eta-depart">Departure Date &amp; Time</label>
<input id="eta-depart" required="" type="datetime-local"/>
</div>
<div class="eta-field">
<label for="eta-service">Service Type</label>
<select id="eta-service">
<option value="solo">Solo Driver (11h drive / 10h rest)</option>
<option value="team">Team Service (Continuous Transit)</option>
</select>
</div>
</div>
<div class="eta-actions">
<button class="btn btn--orange" type="submit">Calculate ETA</button>
<button class="btn" id="eta-reset" type="button">Reset</button>
</div>
</form>
<div aria-live="polite" class="eta-results" id="eta-results">
<h2>Transit Summary</h2>
<div class="eta-results__empty" id="eta-empty">Enter origin, destination, distance, and departure time to calculate your estimated arrival.</div>
<dl class="eta-stats" hidden="" id="eta-stats">
<div>
<dt>Route</dt>
<dd id="res-route">—</dd>
</div>
<div>
<dt>Distance</dt>
<dd id="res-distance">—</dd>
</div>
<div>
<dt>Drive Time</dt>
<dd id="res-drive">—</dd>
</div>
<div>
<dt>HOS Rest Breaks</dt>
<dd id="res-rest">—</dd>
</div>
<div>
<dt>Total Transit Time</dt>
<dd id="res-total">—</dd>
</div>
<div>
<dt>Estimated Arrival (ETA)</dt>
<dd class="eta-highlight" id="res-eta">—</dd>
</div>
</dl>
</div>
</div>
</section>
</main>
@endsection

@push('scripts')
  <script defer src="{{ asset('js/pages/eta-calculator.js') }}"></script>
@endpush
