<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-200 text-gray-900">

    <div class="flex flex-col min-h-dvh w-full max-w-xl mx-auto bg-white">

        <x-layouts.header />

        <main class="p-4 w-full flex-1">
            <x-layouts.alert />
            {{ $slot }}
        </main>

        <x-layouts.footer />

    </div>

</body>
</html>