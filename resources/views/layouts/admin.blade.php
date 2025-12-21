<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tailwind Safe Area for Mobile -->
    <style>
        body {
            padding-bottom: env(safe-area-inset-bottom);
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <aside class="w-64 bg-white shadow-lg hidden md:block">
            <div class="p-6 border-b">
                <h2 class="text-xl font-bold">Admin Panel</h2>
            </div>

            <nav class="mt-4">
                <a href="/admin" class="block px-6 py-3 hover:bg-gray-200">Dashboard</a>
                <a href="/admin/siswa" class="block px-6 py-3 hover:bg-gray-200">Kelola Siswa</a>
                <a href="{{ route('admin.history') }}" class="block px-6 py-3 hover:bg-gray-200">Riwayat Absensi</a>

                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button class="w-full text-left px-6 py-3 hover:bg-red-100 text-red-600">
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- MOBILE SIDEBAR BUTTON -->
        <div class="md:hidden p-4 fixed top-0 left-0 z-50">
            <button onclick="toggleSidebar()" class="bg-white shadow px-3 py-2 rounded">
                ☰
            </button>
        </div>

        <!-- MOBILE SIDEBAR POPUP -->
        <aside id="mobileSidebar"
            class="w-64 bg-white fixed top-0 left-0 h-full shadow-lg transform -translate-x-full transition md:hidden z-40">
            <div class="p-6 border-b flex justify-between">
                <h2 class="text-xl font-bold">Menu</h2>
                <button onclick="toggleSidebar()">✕</button>
            </div>

            <nav class="mt-4">
                <a href="/admin" class="block px-6 py-3 hover:bg-gray-200">Dashboard</a>
                <a href="/admin/siswa" class="block px-6 py-3 hover:bg-gray-200">Kelola Siswa</a>
                <a href="{{ route('admin.history') }}" class="block px-6 py-3 hover:bg-gray-200">Riwayat Absensi</a>

                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button class="w-full text-left px-6 py-3 hover:bg-red-100 text-red-600">
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- CONTENT -->
        <main class="flex-1 p-6 mt-12 md:mt-0">
            @yield('content')
        </main>

    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById("mobileSidebar");
            sidebar.classList.toggle("-translate-x-full");
        }
    </script>
    @yield('scripts')

</body>

</html>
