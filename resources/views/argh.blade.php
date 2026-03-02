<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <title>Raven Tech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('images/bleach.jpg') }}" type="image/x-icon">
</head>

<body class="font-sans bg-gray-900 text-white">

    <!-- Navbar -->
    <nav class="bg-black text-white shadow-lg fixed w-full z-50">

        <div class="container mx-auto flex justify-between items-center px-10 py-8">

            <h1 class="text-3xl font-bold">Raven Tech</h1>

            <ul class="flex gap-10 text-lg font-semibold">

                <li><a href="{{ url('/') }}" class="hover:text-red-500">Home</a></li>

                <li><a href="{{ url('/about') }}" class="hover:text-red-500">About</a></li>

                <li><a href="{{ url('/service') }}" class="hover:text-red-500">Services</a></li>

                <li><a href="{{ url('/contact') }}" class="hover:text-red-500">Contact</a></li>

            </ul>

        </div>

    </nav>



    <!-- HERO -->

    <section id="hero"
        class="relative min-h-screen flex items-center justify-center text-white text-center bg-cover bg-center"
        style="background-image: url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b');">


        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-75"></div>


        <!-- Content -->
        <div class="relative z-10 px-8">

            <h2 class="text-7xl font-bold mb-8">
                Build Your Future With Technology
            </h2>

            <p class="text-2xl mb-10 text-gray-300">
                Professional Web Development and Cyber Security Company
            </p>


            <a href="#about">

                <button class="bg-red-600 px-10 py-5 text-lg rounded-lg font-bold 
hover:bg-red-700 hover:scale-110 hover:shadow-red-500/50 hover:shadow-lg 
transition duration-300">

                    Get Started

                </button>

            </a>


        </div>

    </section>



    <!-- Zigzag 1 -->
    <section id="about" class="container mx-auto py-24 px-8">

        <div class="flex items-center gap-16">

            <div class="w-1/2">

                <img src="{{ asset('images/ariel 4.jpeg') }}" class="w-full h-[370px] object-cover rounded-lg shadow-lg 
hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl
transition duration-300 cursor-pointer">
            </div>

            <div class="w-1/2">

                <h2 class="text-4xl font-bold mb-6">
                    Web Development
                </h2>

                <p class="text-white text-lg">
                    We build fast, secure, and modern websites for your business with the latest technology.
                </p>

            </div>

        </div>

    </section>



    <!-- Zigzag 2 -->
    <section class="bg-gray-900 py-24 px-8">

        <div class="container mx-auto flex items-center gap-16">

            <div class="w-1/2">

                <h2 class="text-4xl font-bold mb-6">
                    Cyber Security
                </h2>

                <p class="text-white text-lg">
                    Protect your system and infrastructure from cyber attacks and hackers.
                </p>

            </div>

            <div class="w-1/2">

                <img src="{{ asset('images/ariel 5.jpeg') }}" class="w-full h-[350px] object-cover rounded-lg shadow-lg 
hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl
transition duration-300 cursor-pointer">

            </div>

        </div>

    </section>



    <!-- Zigzag 3 -->
    <section class="container mx-auto py-24 px-8">

        <div class="flex items-center gap-16">

            <div class="w-1/2">

                <img src="{{ asset('images/ariel 6.jpeg') }}" class="w-full h-[370px] object-cover rounded-lg shadow-lg 
hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl
transition duration-300 cursor-pointer">

            </div>

            <div class="w-1/2">

                <h2 class="text-4xl font-bold mb-6">
                    UI UX Design
                </h2>

                <p class="text-white text-lg">
                    Modern and clean design to improve user experience.
                </p>

            </div>

        </div>

    </section>



    <!-- Team -->
    <section class="bg-gray-900 py-24">

        <h2 class="text-center text-4xl font-bold mb-16">
            Our Team
        </h2>

        <div class="container mx-auto grid grid-cols-3 gap-10 px-8">

            <div class="rounded-lg p-6 text-center">

                <img src="{{ asset('images/ariel 1.jpeg') }}" class="mx-auto mb-4 rounded-lg w-72 h-72 object-cover
hover:scale-110 hover:shadow-red-500/50 hover:shadow-xl
transition duration-300 cursor-pointer">

                <h3 class="font-bold text-xl mt-6">
                    Web Developer
                </h3>

            </div>


            <div class="rounded-lg p-6 text-center">

                <img src="{{ asset('images/ariel 2.jpeg') }}" class="mx-auto mb-4 rounded-lg w-72 h-72 object-cover
hover:scale-110 hover:shadow-red-500/50 hover:shadow-xl
transition duration-300 cursor-pointer">
                <h3 class="font-bold text-xl mt-6">
                    Security Expert
                </h3>

            </div>


            <div class="rounded-lg p-6 text-center">

                <img src="{{ asset('images/ariel 3.jpeg') }}" class="mx-auto mb-4 rounded-lg w-72 h-72 object-cover
hover:scale-110 hover:shadow-red-500/50 hover:shadow-xl
transition duration-300 cursor-pointer">

                <h3 class="font-bold text-xl mt-6">
                    UI/UX Designer
                </h3>

            </div>

        </div>

    </section>



    <!-- Footer -->
    <footer class="bg-black text-white text-center p-8 text-lg">

        Raven Tech © 2026 All Rights Reserved

    </footer>



</body>

</html>