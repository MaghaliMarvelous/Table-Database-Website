<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <x-navbar />

    {{-- <header class="bg-white dark:bg-gray-800 shadow px-6 py-4">
        <h1 class="text-xl font-semibold">
            {{ $header ?? 'Dashboard' }}
        </h1>
    </header> --}}

    <main class="p-6">
        {{ $slot }}
    </main>

</body>
</html>
