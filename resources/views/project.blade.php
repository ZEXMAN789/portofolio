<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project | Portofolio</title>
    @vite('resources/css/app.css')
</head>
<body class="flex flex-col items-center justify-center min-h-screen font-sans"
style="background-image: url('../images/blackhole.jpg'); background-size: cover; background-position: center;">

    <nav class="flex gap-4 mb-8 text-base font-medium">
        <a href="/home" class="center theme-navbar">Home</a>
        <a href="/about" class="center theme-navbar">About</a>
        <a href="/project" class="center theme-navbar">Project</a>
        <a href="/contact" class="center theme-navbar">Contact</a>
        <a href="/activity" class="center theme-navbar">Aktivitas</a>
    </nav>

     <div class="relative flex items-center w-full max-w-xl p-10 mb-6 rounded-lg theme-card">
            <img src="{{ asset('images/rafi.png') }}" alt="Project 1"
            class="flex-shrink-0 w-24 h-24 rounded-md">
        <div class="flex flex-col justify-center flex-grow ml-4">
            <h1 class="text-xl theme-font-title">Project</h1>
            <p class="-mt-2 text-sm theme-font-body">Berikut ini merupakan project-project saya dari SMK hingga
            sekarang, silahkan untuk melihat dan bersenang senang...</p>
            </p>
        </div>
    </div>

    <main class="w-full max-w-xl p-10 text-center shadow-md theme-card rounded-xl">
        <h1 class="theme-font-title">Project Saya</h1>
         <p class="theme-font-body">Ini adalah halaman Project dari website saya.</p>

    </main>

</body>
</html>
