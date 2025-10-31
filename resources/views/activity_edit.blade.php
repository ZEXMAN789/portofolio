<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Activity | Portfolio</title>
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
        <h1 class="mb-6 text-2xl font-bold text-blue-100">Edit Activity</h1>

        <form action="{{ route('activity.update', $activity->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="nama_activity" class="block text-blue-100">Activity Name</label>
                <input type="text" id="nama_activity" name="nama_activity" value="{{ $activity->nama_activity }}"
                    class="w-full px-3 py-2 border rounded" required>
                @error('nama_activity')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="deskripsi" class="block text-blue-100">Description</label>
                <textarea id="deskripsi" name="deskripsi" class="w-full px-3 py-2 border rounded" required>{{ $activity->deskripsi }}</textarea>
                @error('deskripsi')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="tanggal" class="block text-blue-100">Date</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ $activity->tanggal }}"
                    class="w-full px-3 py-2 border rounded" required>
                @error('tanggal')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-4">
                <label for="status" class="block text-blue-100">Status</label>
                <input type="checkbox" id="status" name="status" {{ $activity->status ? 'checked' : '' }}
                    class="ml-2">
                <span class="text-blue-100">Completed</span>
                @error('status')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-700">Update
                Activity</button>
            <a href="{{ route('activity') }}"
                class="px-4 py-2 ml-4 text-white bg-gray-500 rounded hover:bg-gray-700">Cancel</a>
        </form>
    </main>
</body>

</html>
