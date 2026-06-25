<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name','Delivery') }}</title>

    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/logofbwhite.png') }}">

    <style>
        body { background:#f7f9fc; }
        .card { box-shadow: 0 6px 18px rgba(0,0,0,0.06); }
        .auth-container { max-width:900px; margin-top:60px; }
    </style>

    @stack('head')
</head>
<body>
{{-- <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">{{ config('app.name','Delivery') }}</a>
    </div>
</nav> --}}

<main class="container auth-container">
    @yield('content')
</main>

<!-- Bootstrap 5 JS + Popper (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>
