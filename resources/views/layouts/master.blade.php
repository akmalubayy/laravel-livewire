<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- Primary Meta Tags -->
<title>@yield('title')</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="title" content="Volt - Free Bootstrap 5 Dashboard">

<!-- Favicon -->
<link rel="apple-touch-icon" sizes="120x120" href="{{ asset('assets/img/favicon/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/favicon/favicon-32x32.png') }}">
{{-- <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img/favicon/favicon-16x16.png') }}"> --}}
<link rel="manifest" href="{{ asset('assets/img/favicon/site.webmanifest') }}">
<link rel="mask-icon" href="{{ asset('assets/img/favicon/safari-pinned-tab.svg') }}" color="#ffffff">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="theme-color" content="#ffffff">
<meta name="csrf-token" content="{{ csrf_token() }}">


@stack('prepend-style')
<style>
.sidebar .nav-link .sidebar-icon {
    color: #ffffff !important;
}

@media only screen and (max-width: 600px) {
    .sidebar .nav-link .sidebar-icon .box .logo-sidebar {
        max-width: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
}
}
</style>
@include('includes.style')

@stack('addon-style')

</head>

<body>

    {{-- toggle --}}
@include('includes.sidebar')

<main class="content">

@include('includes.navbar')

@yield('content')

@include('includes.footer')

</main>

@stack('prepend-script')

@include('includes.script')

@stack('addon-script')

</body>

</html>
