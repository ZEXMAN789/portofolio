<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | Portofolio</title>
    @vite('resources/css/app.css')
</head>
<body class="flex flex-col items-center justify-center min-h-screen font-sans"
style="background-image: url('../images/blackhole.jpg'); background-size: cover; background-position: center;">

    <nav class="flex gap-4 mb-8 text-base font-medium">
        <a href="/home" class="theme-navbar center">Home</a>
        <a href="/about" class="theme-navbar center">About</a>
        <a href="/project" class="center theme-navbar">Project</a>
        <a href="/contact" class="center theme-navbar">Contact</a>
        <a href="/activity" class="center theme-navbar">Aktivitas</a>
    </nav>

    <main class="w-full max-w-xl p-10 shadow-md theme-card rounded-xl">
        <h1 class="-mt-6 -ml-5 font-sans text-xl font-bold text-blue-100 drop-shadow-xl">Tentang Saya</h1>
        <p class="-ml-5 theme-font-body">Saya adalah programer pemula.
            Sebelum saya memperkenalkan diri lebih jauh, saya ingin mengucapkan terima kasih karena sudah berkunjung ke website portofolio saya.
            Semoga anda suka dengan website saya ini. Dari SMK Syubbanul Wathon Tegalrejo Magelang saya mengambil jurusan Multimedia,
            selama 3 tahun saya telah menguasai konsep desain seperti desain grafis, desain video, desain web, dan desain animasi. Lalu
            saya menginginkan keahlian saya sebagai seorang desainer ingin juga menggeluti desain di bidang pemrograman web. Maka dari itu
            saya membuat website portofolio ini sebagai salah satu tugas dari mata pelajaran Web Programming Framework. Dan masih banyak lagi
            keahlian-keahlian yang saya miliki, silahkan untuk melihat-lihat di halaman About dan Project. Sekian Terima kasih...</p>
        <image src="{{ asset('images/rafi.png') }}" alt="Foto Rafi" class="object-cover w-32 h-32 mx-auto mb-4 rounded-full">
    </main>
</body>
</html>
