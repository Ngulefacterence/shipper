<!DOCTYPE html>
<html dir="ltr" lang="en-US" prefix="og: https://ogp.me/ns#">
  <head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link href="http://gmpg.org/xfn/11" rel="profile">
    <title>@yield('title', 'Premier Transportation & Logistics Provider Since 1999')</title>
    <meta content="@yield('meta_description', 'Universal Logistics Service: Since 1999, your trusted transportation partner.')" name="description">
    <meta content="max-image-preview:large" name="robots">
    <link href="{{ asset('assets/images/logo.svg') }}" rel="icon" sizes="32x32">
    <link href="{{ asset('assets/images/logo.svg') }}" rel="icon" sizes="192x192">
    <link href="{{ asset('assets/images/logo.svg') }}" rel="apple-touch-icon">
    <link href="{{ asset('css/global.css') }}" rel="stylesheet">
    <link href="{{ asset('css/ufs-enhancements.css') }}" rel="stylesheet">
    @stack('styles')
  </head>
  <body class="@yield('body_class', 'uls-default')">
    <div class="hfeed site" id="page">
      @include('partials.header')

      @yield('content')

      @include('partials.footer')
    </div>
    <script defer src="{{ asset('js/global.js') }}"></script>
    <script defer src="{{ asset('js/ufs-enhancements.js') }}"></script>
    @stack('scripts')
  </body>
</html>
