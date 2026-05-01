<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Hanover Technology Institute</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=merriweather:400,700,900" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen font-sans bg-black">

    <section class="relative h-screen flex flex-col">

        <!-- Background + Overlay -->
        <div class="absolute inset-0 bg-cover bg-center"
             style="background-image:linear-gradient(rgba(0,0,0,0.25), rgba(0,0,0,0.25)),  url('{{ asset('images/Background-image.jpg') }}');">
        </div>

        <!-- NAVBAR -->
        <div class="relative z-10 flex items-center justify-between px-6 md:px-10 py-6 text-white">
            
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/app-logo.png') }}" class="h-10">
                    <span class="text-lg md:text-xl font-heading text-blue-500">
                        HANOVER
                    </span>
            </div>

            <div class="hidden md:flex items-center space-x-8 text-sm">
                <a href="#" class="hover:text-blue-400">Home</a>
                <a href="#" class="hover:text-blue-400">Features</a>
                <a href="#" class="hover:text-blue-400">About</a>
                <a href="#" class="hover:text-blue-400">Contact</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                        class="text-blue-600 font-semibold">
                            Admin Dashboard
                        </a>
                    @endif
                @endauth
            </div>

        </div>
        <!-- HERO CONTENT (CENTERED PROPERLY) -->
        <div class="relative z-10 flex flex-1 items-center justify-center text-center px-6">

            <div class="max-w-2xl text-white">

                <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-6">
                    Smart Academic Result System
                </h1>

                <p class="text-base md:text-lg text-gray-300 mb-8">
                    Manage, compute and publish student results with speed, accuracy and full control.
                </p>

                <!-- CTA BUTTONS -->
                <div class="flex flex-col md:flex-row gap-4 justify-center">

                    <a href="{{ route('login') }}"
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700">
                        Log in
                    </a>

                    <a href="{{ route('register') }}"
                       class="border border-white px-6 py-3 rounded-lg hover:bg-white hover:text-black">
                        Register
                    </a>

                </div>

            </div>

        </div>

        <!-- TRUST STRIP -->
        <div class="relative z-10 pb-8 px-6 md:px-10 text-center">
            <div class="flex flex-wrap justify-center gap-6 md:gap-10 text-white opacity-70 text-sm">
                <span>Trusted by Departments</span>
                <span>Secure System</span>
                <span>Fast Processing</span>
                <span>Accurate Results</span>
            </div>
        </div>

    </section>

</body>
</html>