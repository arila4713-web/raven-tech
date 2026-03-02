<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <title>Raven Tech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <title>{{  $title ?? 'argh' }}</title>
</head>

<body class="font-sans bg-gray-900 text-white">

    <!-- Navbar -->
    <nav class="bg-black text-white shadow-lg fixed w-full z-50">

        <div class="container mx-auto flex justify-between items-center px-10 py-8">

            <h1 class="text-3xl font-bold">Raven Tech</h1>

            <ul class="flex gap-10 text-lg font-semibold">

                <li><a href="#" class="hover:text-red-500">Home</a></li>

                <li><a href="/about" class="hover:text-red-500">About</a></li>

                <li><a href="#" class="hover:text-red-500">Services</a></li>

                <li><a href="#" class="hover:text-red-500">Contact</a></li>

            </ul>

        </div>

    </nav>

    <!-- Footer -->
    <footer class="bg-black text-white text-center p-8 text-lg">

        Raven Tech © 2026 All Rights Reserved

    </footer>

<main class="flex-1 p-6 ml-64">
           {{ $slot }}

</body>

</html>