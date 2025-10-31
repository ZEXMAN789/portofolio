<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Portofolio</title>
    @vite('resources/css/app.css')
</head>

<body class="flex flex-col items-center justify-center min-h-screen font-sans bg-center bg-cover"
    style="background-image: url('{{ asset('images/blackhole.jpg') }}')">

    <nav class="flex gap-4 mb-8 text-base font-medium">
        <a href="/home" class="theme-navbar">Home</a>
        <a href="/about" class="theme-navbar">About</a>
        <a href="/project" class="theme-navbar">Project</a>
        <a href="/contact" class="theme-navbar">Contact</a>
        <a href="/activity" class="center theme-navbar">Activities</a>
    </nav>

    <main class="w-full max-w-xl p-10 shadow-md theme-card rounded-xl">
        <div class="flex items-center justify-between mb-4">
            <h1 class="theme-font-title blur-text">Selamat Datang di Dashboard Admin!</h1>
            <div class="relative inline-block">
                <button id="dropdownButton"
                    class="flex items-center px-3 py-2 space-x-2 bg-gray-700 rounded-full hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <img src="{{ asset('images/rafi.png') }}" alt="Admin Avatar" class="w-8 h-8 rounded-full">
                </button>
                <div id="dropdownMenu" class="absolute right-0 z-10 hidden w-48 mt-2 bg-gray-800 rounded-md shadow-lg">
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit"
                            class="block w-full px-4 py-2 text-sm text-left text-gray-300 hover:bg-gray-700 focus:outline-none">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
        <p class="theme-font-body">Ini adalah halaman utama untuk admin.</p>
    </main>
    <script>
        document.getElementById('dropdownButton').addEventListener('click', function() {
            const menu = document.getElementById('dropdownMenu');
            menu.classList.toggle('hidden');
        });
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const button = document.getElementById('dropdownButton');
            const menu = document.getElementById('dropdownMenu');
            if (!button.contains(event.target) && !menu.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
</body>

</html>
