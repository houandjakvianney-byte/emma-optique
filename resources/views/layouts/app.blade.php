
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F5F2EA">
    <meta name="description" content="@yield('description', 'OPTIQUE EMMANUEL : lunettes de vue, lunettes solaires et services optiques à Lomé.')">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" background-color="white" href="{{ asset('images/brand/favicon.png') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

    <title>@yield('title', 'OPTIQUE EMMANUEL — La vision et le style au mê')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="bg-white text-ink antialiased">
    @include('components.loader')
    @include('components.header')

    <main id="main-content">
        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')
</body>
</html>
