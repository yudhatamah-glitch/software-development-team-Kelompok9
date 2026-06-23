<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Indekos</title>
    

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS Admin -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <!-- AlpineJS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-100">

<div x-data="{ open: true }" class="relative">

    <!-- Tombol Hamburger -->
    <button
        @click="open = !open"
        class="fixed top-4 left-4 z-50 bg-blue-600 text-white px-3 py-2 rounded-lg shadow-lg hover:bg-blue-700"
    >
        ☰
    </button>

    <!-- Sidebar -->
    <div
    x-show="open"
    x-transition
    
    class="fixed top-0 left-0 w-64 h-screen bg-gradient-to-b from-blue-600 to-indigo-700 text-white p-5 z-40 pointer-events-auto"
    >

        <h1 class="text-2xl font-bold mb-10 mt-10">
            🏠 Indekos App
        </h1>

        <ul class="space-y-3">

            <li>
                <a href="/admin"
                    class="block p-3 rounded-xl transition
                    {{ request()->is('admin') ? 'bg-white text-blue-700 font-semibold shadow-md' : 'hover:bg-white/20' }}">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="/admin/barang"
                    class="block p-3 rounded-xl transition
                    {{ request()->is('admin/barang') ? 'bg-white text-blue-700 font-semibold shadow-md' : 'hover:bg-white/20' }}">
                    Barang
                </a>
            </li>

            <li>
                <a href="/admin/kamar" 
                    class="block p-3 rounded-xl transition
                    {{ request()->is('admin/kamar') ? 'bg-white text-blue-700 font-semibold shadow-md' : 'hover:bg-white/20' }}">
                    Kamar
                </a>
            </li>

            <li>
                <a href="/admin/penghuni"
                    class="block p-3 rounded-xl transition
                    {{ request()->is('admin/penghuni') ? 'bg-white text-blue-700 font-semibold shadow-md' : 'hover:bg-white/20' }}">
                    Penghuni
                </a>
            </li>

            <li>
                <a href="/admin/pembayaran"
                    class="block p-3 rounded-xl transition
                    {{ request()->is('admin/pembayaran') ? 'bg-white text-blue-700 font-semibold shadow-md' : 'hover:bg-white/20' }}">
                    Pembayaran
                </a>
            </li>

           <li>
                <a href="/"
                    class="block p-3 rounded-lg hover:bg-red-500 transition">
                    Logout
                </a>
            </li>

        </ul>

    </div>

    <!-- Content -->
    <div
        class="p-6 min-h-screen relative z-10 transition-all duration-300"
        :class="open ? 'ml-64' : 'ml-0'"
    >

        @yield('content')

    </div>

</div>

</body>
</html>