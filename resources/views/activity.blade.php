<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activities | Portfolio</title>
    @vite('resources/css/app.css')
</head>

<body class="flex flex-col items-center justify-center min-h-screen font-sans bg-center bg-cover"
    style="background-image: url('{{ asset('images/blackhole.jpg') }}')">

    <nav class="flex gap-4 mb-8 text-base font-medium">
        <a href="/home" class="theme-navbar">Home</a>
        <a href="/about" class="theme-navbar">About</a>
        <a href="/project" class="theme-navbar">Project</a>
        <a href="/contact" class="theme-navbar">Contact</a>
        <a href="/activity" class="center theme-navbar">Aktivitas</a>
    </nav>

    <main class="w-full max-w-4xl p-10 shadow-md theme-card rounded-xl">
        <h1 class="mb-6 text-2xl font-bold text-blue-100">Activities</h1>

        @if (session('success'))
            <div class="p-4 mb-4 text-white transition-opacity duration-700 bg-green-500 rounded" id="flash-message">
                {{ session('success') }}
            </div>
            <script>
                setTimeout(function() {
                    var message = document.getElementById('flash-message');
                    if (message) {
                        message.style.opacity = '0';
                        setTimeout(function() {
                            message.style.display = 'none';
                        }, 700);
                    }
                }, 3000); // 3 seconds
            </script>
        @endif

        <a href="{{ route('activity.create') }}"
            class="inline-block px-4 py-2 mb-4 text-white bg-blue-500 rounded hover:bg-blue-700">Create New Activity</a>

        <div class="overflow-x-auto">
            <table class="w-full bg-white rounded shadow table-auto">
                <thead>
                    <tr class="bg-gray-200 rounded-xl">
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Description</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($activities as $activity)
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $activity->nama_activity }}</td>
                            <td class="px-4 py-2">{{ $activity->deskripsi }}</td>
                            <td class="px-4 py-2">{{ $activity->tanggal }}</td>
                            <td class="px-4 py-2">{{ $activity->status ? 'Completed' : 'Pending' }}</td>
                            <td class="px-4 py-2">
                                <a href="{{ route('activity.edit', $activity->id) }}"
                                    class="text-blue-500 hover:underline">Edit</a>
                                <form action="{{ route('activity.destroy', $activity->id) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ml-2 text-red-500 hover:underline"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>
