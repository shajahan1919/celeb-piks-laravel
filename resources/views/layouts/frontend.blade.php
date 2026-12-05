<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>
        @yield('title', 'CELEBPIKS')
    </title>

    <meta
        name="description"
        content="@yield('meta_description', 'CELEBPIKS - Celebrity News, Entertainment, Fashion and Trending Stories')"
    >

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no"
    >

    @hasSection('canonical')
        <link rel="canonical" href="@yield('canonical')">
    @endif

    <link
        rel="shortcut icon"
        type="image/x-icon"
        href="{{ asset('assets/media/favicon.svg') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('assets/css/fonts/icomoon.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('assets/css/vendor/slick/slick.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('assets/css/vendor/slick/slick-theme.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('assets/css/vendor/magnific-popup.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('assets/css/vendor/bootstrap.min.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('assets/css/app.css') }}"
    >

    <link rel="stylesheet" href="{{ asset('assets/css/celeb-patch.css') }}">
    @stack('styles')
</head>

<body class="mobilemenu-active">

<a
    href="#main-wrapper"
    id="backto-top"
    class="back-to-top"
    aria-label="Back To Top"
>
    <i class="regular-direction-up"></i>
</a>

<div id="main-wrapper" class="main-wrapper">

    @include('partials.frontend.header')

    @yield('content')

    @include('partials.frontend.footer')

</div>

@include('partials.frontend.search')

<script src="{{ asset('assets/js/vendor/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/js.cookie.js') }}"></script>
<script src="{{ asset('assets/js/vendor/jquery.style.switcher.js') }}"></script>

<script src="{{ asset('assets/js/vendor/resize-sensor.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/theia-sticky-sidebar.min.js') }}"></script>
<script src="{{ asset('assets/js/vendor/jquery.mb.YTPlayer.min.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/celeb-patch.js') }}"></script>


@stack('scripts')

</body>
</html>