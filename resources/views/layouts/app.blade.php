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
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,1,0" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">

    <div x-data="{ showSideBar: false }"
        class="flex flex-col min-h-screen bg-gray-100 bg-center bg-cover dark:bg-gray-900"
        style="font-family: 'Poppins', sans-serif; background-image: url('/images/barangay-background-blur.jpg');">
        <!-- Page Heading -->
        <header class="w-full h-16 shadow bg-primary dark:bg-gray-800">
            <div class="flex items-center justify-between py-2 pe-2 md:pe-3 ps-3">
                @if (Auth::user()->role === 'Captain')
                <x-application-logo-header :href="route('dashboard.captain')" />
                @elseif (Auth::user()->role === 'Staff')
                <x-application-logo-header :href="route('dashboard.staff')" />
                @else
                <x-application-logo-header :href="route('dashboard.resident')" />
                @endif
                <!-- In Mobile View show menu button in the header right side -->
                <button @click="showSideBar = true" class="block p-0 outline-primary btn btn-ghost md:hidden">
                    <span class="text-3xl font-thin text-gray-300 material-symbols-outlined">
                        menu
                    </span>
                </button>
                <!-- In Desktop View show user avatar in the header right side -->
                <x-user-avatar forMobile name="{{ Auth::user()->name }}"
                    imgSrc="{{ Auth::user()->image_path ? asset(Auth::user()->image_path) : 'https://i.postimg.cc/bvGNvfBZ/default-profile-avatar.jpg' }}" />
            </div>
        </header>

        <!-- Page Content -->
        <div class="flex flex-1 max-h-[calc(100vh-4rem)]">
            @include("layouts.side-bar")
            <main style="scrollbar-gutter: stable both-edges" {!! $attributes->merge(['class' => 'w-full p-2
                overflow-y-auto md:p-4']) !!}>
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Sweet Alert Script -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>