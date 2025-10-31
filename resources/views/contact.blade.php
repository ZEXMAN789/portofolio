<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | Portofolio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col items-center justify-center min-h-screen font-sans"
style="background-image: url('../images/blackhole.jpg'); background-size: cover; background-position: center;">
<div    class="flex flex-col items-center justify-center w-full min-h-screen bg-center bg-cover">

    <nav class="flex flex-wrap justify-center gap-4 mb-8 text-base font-medium">

        <a href="/home" class="theme-navbar">Home</a>
        <a href="/about" class="theme-navbar">About</a>
        <a href="/project" class="theme-navbar">Project</a>
        <a href="/contact" class="theme-navbar">Contact</a>
        <a href="/activity" class="center theme-navbar">Aktivitas</a>

    </nav>
    <main class="w-full max-w-xl p-10 text-center shadow-md theme-card rounded-xl">
        <h1 class="theme-font-title text-shadow-xl">Kirimi saya pesan!</h1>
        <p class="theme-font-body text-shadow-xl">Ini adalah halaman Contact dari website saya.</p>

        <form
        method="POST"
        action="{{ route('contact.send') }}"
        class="space-y-4">

            @csrf

            <input
            type="text"
            name="name"
            placeholder="Nama"
            class="w-full px-3 py-2 border rounded bg-white/5 text-lime-50 border-indigo-200/40" required>

            <input
            type="email"
            name="email"
            placeholder="Email"
            class="w-full px-3 py-2 border rounded bg-white/5 text-lime-50 border-indigo-200/40" required>

            <textarea
            name="message"
            placeholder="Pesan"
            class="w-full px-3 py-2 border rounded bg-white/5 text-lime-50 border-indigo-200/40" required></textarea>

        <div class="relative inline-block">
        <button type="submit"
            class="px-4 py-2 text-white bg-green-600 rounded">Kirim ke WhatsApp
    <span class="absolute flex w-3 h-3 -top-1 -right-1">
    <span class="absolute inline-flex w-full h-full bg-red-400 rounded-full opacity-75 animate-ping"></span>
    <span class="relative inline-flex w-3 h-3 bg-red-500 rounded-full size-3"></span>
        </span>
        </button>
        </div>

        </form>
        @if ($errors->any())
            <div class="mt-4 text-red-500">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        @if (session('success'))
            <div class="mt-4 text-green-600">{{ session('success') }}</div>
        @endif
    </main>
    </div>
</body>
</html>
