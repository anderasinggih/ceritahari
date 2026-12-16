@props(['title', 'siteName'])
<!DOCTYPE html>
<html lang="id" class="landing-snap-html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-ui.pwa-head />
    <title>{{ $title }} | {{ $siteName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="ui-shell-public min-h-screen font-sans antialiased selection:bg-crimson-700 selection:text-white">
    {{ $slot }}
</body>
</html>
