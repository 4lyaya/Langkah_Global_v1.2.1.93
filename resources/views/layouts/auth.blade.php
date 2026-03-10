<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Modern App')</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- SweetAlert CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite('resources/css/app.css', 'resources/js/app.js')
</head>

<body
    class="font-inter bg-gradient-to-br from-primary-50 to-primary-100 min-h-screen flex items-center justify-center p-5">
    <div class="w-full max-w-md">
        @yield('content')
    </div>

    <!-- SweetAlert Components -->
    @include('components.sweetalert.sweetalert')
    @include('components.sweetalert.sweetalert-functions')
    @include('components.sweetalert.sweetalert-impersonate')
    @include('components.sweetalert.sweetalert-impersonate-functions')
</body>

</html>
