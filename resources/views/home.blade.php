<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home | Portofolio</title>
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

    <main class="w-full max-w-xl p-10 text-center shadow-md theme-card rounded-xl">
        <h1 class="theme-font-title blur-text">Selamat datang di halaman Portofolio saya!</h1>
        <p class="theme-font-body">HI! Nama saya Muhammad Rafi Dzaki Afkar, saya biasa dipanggil Rafi.</p>
    </main>
</body>

</html>
