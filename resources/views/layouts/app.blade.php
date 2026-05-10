<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Emporio Architect')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2 ">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans text-primary antialiased bg-white">

    @include('partials.navbar')

    @yield('content')

    @include('partials.footer')

    @vite(['resources/js/app.js'])
</body>
</html>
