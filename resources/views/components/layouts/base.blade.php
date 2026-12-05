@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#DCECF7" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#09111B" media="(prefers-color-scheme: dark)">
    <title>{{ $title ? $title.' · ' : '' }}Sukasari 1 Management</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-wikrama.png') }}">

    <script>
        (function () {
            try {
                var t = localStorage.getItem('theme');
                if (t === 'dark' || (!t && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#EEF4F9] text-slate-800 antialiased dark:bg-[#09111B] dark:text-slate-100">
    {{ $slot }}
    @stack('scripts')
</body>
</html>
