<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased h-full bg-gray-50">

    <div class="min-h-screen flex flex-col justify-center items-center py-12 sm:px-6 lg:px-8 relative overflow-hidden bg-gradient-to-tr from-gray-100 via-gray-50 to-indigo-50/30">

        <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-200/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-emerald-100/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 mb-6 transition duration-300 transform hover:scale-105">
            <a href="/" class="flex flex-col items-center gap-2 group">
                <div class="p-3 bg-white rounded-2xl shadow-sm border border-gray-100 group-hover:shadow-md transition duration-150">
                    <x-application-logo class="w-12 h-12 fill-current text-indigo-600" />
                </div>
            </a>
        </div>

        <div class="w-full sm:max-w-xl relative z-10">
            {{ $slot }}
        </div>

    </div>
</body>

</html>