<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Portofolio</title>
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

    @if (Auth::check() && Auth::user()->is_admin)
        <main class="w-full max-w-xl p-10 text-center shadow-md theme-card rounded-xl">
            <h1 class="theme-font-title blur-text">Panel Admin</h1>
            <p class="mb-4 theme-font-body">Selamat datang di panel admin.</p>
            <form method="POST" action="{{ route('admin.logout') }}" class="space-y-4">
                @csrf
                <button type="submit"
                    class="w-full px-4 py-2 text-white bg-red-500 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500">Keluar</button>
            </form>
        </main>
    @else
        <main class="w-full max-w-xl p-10 text-center shadow-md theme-card rounded-xl">
            <h1 class="theme-font-title blur-text">Login Admin</h1>
            @if ($errors->any())
                <div class="mb-4 text-red-500">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium theme-font-body">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium theme-font-body">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit"
                    class="w-full px-4 py-2 text-white bg-blue-500 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">Login</button>
            </form>
        </main>
    @endif
</body>

</html>
