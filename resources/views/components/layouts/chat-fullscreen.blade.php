@props(['title', 'siteName'])
<!DOCTYPE html>
<html lang="id" x-data x-init="$store.dashboardTheme.init()">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <x-ui.pwa-head />
    <title>{{ $title }} | {{ $siteName }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-dvh w-screen overflow-hidden bg-white font-sans text-cocoa-900 antialiased dark:bg-[#0f0f12] dark:text-zinc-100">
    {{ $slot }}
</body>
</html>
