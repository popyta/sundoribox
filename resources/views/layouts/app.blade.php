<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sundoribox</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
    [x-cloak] {
        display: none !important;
    }
    </style>
</head>

<body class="bg-gray-100 min-h-screen overflow-x-hidden">

    <div x-data="{ sidebarOpen: localStorage.getItem('sidebarStatus') === 'true', modalOpen: false, prod: {}, orderQty: 1 }"
        @toggle-sidebar.window="sidebarOpen = !sidebarOpen"
        @open-quick-view.window="modalOpen = true; prod = $event.detail; orderQty = 1"
        x-init="$watch('sidebarOpen', value => localStorage.setItem('sidebarStatus', value))"
        class="relative min-h-screen flex flex-col">

        {{-- Navbar Section --}}
        @include('layouts.navbar')

        <div class="flex flex-1 relative">
            {{-- Sidebar Section --}}
            @include('layouts.sidebar')

            <main :class="sidebarOpen ? 'md:ml-64' : 'ml-0'"
                class="flex-1 p-4 md:p-6 transition-all duration-300 ease-in-out">
                @yield('content')
            </main>
        </div>

        {{-- Mobile Overlay (মোবাইলে সাইডবার খুললে ব্যাকগ্রাউন্ড আবছা করার জন্য) --}}
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-cloak class="fixed inset-0 bg-black/30 z-30 md:hidden">
        </div>



    </div>
</body>

</html>