<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Browser tab icon -->
    <link rel="icon" href="/images/barangay-logo.png" type="image/x-icon">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="background-image: url('/images/barangay-background-blur.jpg');"
    class="min-h-screen px-2 antialiased text-gray-900 bg-center bg-cover font-poppins sm:grid sm:place-items-center sm:px-0">
    <!-- Form Card container -->
    <div class="flex flex-col pt-6 drop-shadow-2xl md:flex-row sm:min-h-96 sm:pt-0 md:bg-primary md:rounded-lg">
        <!-- Barangay Logo -->
        <div class="flex flex-col items-center self-center w-full p-6 gap-y-1 md:w-auto md:min-w-80">
            <x-application-logo class="w-32 h-32" />
            <span class="font-bold text-center text-white">STA ANA CBCRS</span>
        </div>

        <!-- Form -->
        <div
            class="w-full px-4 py-6 overflow-hidden bg-white rounded-lg md:rounded-s-none sm:w-96 sm:p-6 dark:bg-gray-800">
            {{ $slot }}
        </div>
    </div>
</body>

</html>
