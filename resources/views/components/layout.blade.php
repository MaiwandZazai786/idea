@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }}</title>
</head>

<body>
    <x-nav></x-nav>
    <main class="w-full px-4 sm:px-12 lg:px-50 max-w7xl mx-auto">
        {{ $slot }}
    </main>
</body>

</html>
