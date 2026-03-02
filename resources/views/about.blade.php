<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <title>About - Raven Tech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('images/bleach.jpg') }}" type="image/x-icon">
</head>

<body class="font-sans bg-gray-900 text-white">

    <!-- Navbar -->
    <nav class="bg-black text-white shadow-lg fixed w-full z-50">

        <div class="container mx-auto flex justify-between items-center px-10 py-8">

            <h1 class="text-3xl font-bold">Raven Tech</h1>

            <ul class="flex gap-10 text-lg font-semibold">

                <li>
                    <a href="{{ url('/') }}" class="hover:text-red-500">Home</a>
                </li>

                <li>
                    <a href="{{ url('/about') }}" class="text-red-500">About</a>
                </li>

                <li>
                    <a href="{{ url('/service') }}" class="hover:text-red-500">Services</a>
                </li>

                <li>
                    <a href="{{ url('/contact') }}" class="hover:text-red-500">Contact</a>
                </li>

            </ul>

        </div>

    </nav>



    <!-- HERO -->
    <section class="relative h-[500px] flex items-center justify-center text-white text-center bg-cover bg-center pt-20"
        style="background-image: url('https://images.unsplash.com/photo-1518770660439-4636190af475');">


        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-75"></div>


        <!-- Content -->
        <div class="relative z-10 px-8 mt-19">

            <h2 class="text-5xl font-bold mb-6">
                About Raven Tech
            </h2>

            <p class="text-xl text-gray-300 max-w-2xl mx-auto mb-8">

                Raven Tech delivers secure and modern Web Development, Cyber Security, and UI/UX solutions for
                businesses around the world.
            </p>

            <a href="#vision">

                <button class="bg-red-600 px-8 py-3 text-base rounded-lg font-bold 
            hover:bg-red-700 hover:scale-110 hover:shadow-red-500/50 hover:shadow-lg 
            transition duration-300">

                    Learn More

                </button>

            </a>

        </div>

    </section>

    <!-- Vision -->
    <section id="vision" class="container mx-auto py-24 px-8">

        <div class="flex items-center gap-16">

            <div class="w-1/2">

                <img src="{{ asset('images/heker2.jpg') }}" class="w-full h-[370px] object-cover rounded-lg shadow-lg
                hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl
                transition duration-300 cursor-pointer">

            </div>

            <div class="w-1/2">

                <h2 class="text-4xl font-bold mb-6 text-white">
                    Our Vision
                </h2>

                <p class="text-white text-lg mb-4">

                    Our vision is to become a trusted and leading technology company
                    in the field of Web Development and Cyber Security.

                </p>

                <p class="text-gray-400 text-lg">

                    We are committed to delivering innovative, secure, and high-quality
                    digital solutions that help businesses grow and stay protected
                    in the modern digital world.

                </p>

            </div>

        </div>

    </section>



    <!-- Mission Zigzag -->
    <section class="container mx-auto px-8 pb-24 mt-20">
        <!-- Row 1: Mission -->
        <div class="flex flex-col md:flex-row-reverse gap-16 items-center">
            <!-- Image -->
            <div class="md:w-1/2">
                <img src="{{ asset('images/heker.jpg') }}" class="w-full h-[250px] md:h-[300px] lg:h-[370px] object-cover rounded-lg shadow-lg
                 hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl
                 transition duration-300 cursor-pointer">
            </div>

            <!-- Text -->
            <div class="md:w-1/2">
                <h3 class="text-4xl font-bold mb-6 text-white">Our Mission</h3>
                <p class="text-lg text-gray-300 mb-6">
                    Our mission is to provide secure, fast, and modern digital
                    solutions for companies around the world.
                </p>
                <p class="text-lg text-gray-300">
                    We combine technology, creativity, and security to deliver
                    the best results.
                </p>
            </div>
        </div>
    </section>


    <!-- Why Choose Us -->
    <section class="bg-gray-950 py-20">

        <h2 class="text-center text-4xl font-bold mb-16">
            Why Choose Us
        </h2>

        <div class="container mx-auto grid grid-cols-3 gap-10 px-8 text-center">


            <div class="p-8 border border-red-500 rounded-lg hover:bg-red-500 transition duration-300">

                <h3 class="text-2xl font-bold mb-4">
                    Professional
                </h3>

                <p>
                    Experienced and skilled team
                </p>

            </div>


            <div class="p-8 border border-red-500 rounded-lg hover:bg-red-500 transition duration-300">

                <h3 class="text-2xl font-bold mb-4">
                    Secure
                </h3>

                <p>
                    Security is our priority
                </p>

            </div>


            <div class="p-8 border border-red-500 rounded-lg hover:bg-red-500 transition duration-300">

                <h3 class="text-2xl font-bold mb-4">
                    Modern
                </h3>

                <p>
                    Latest technology solutions
                </p>

            </div>


        </div>

    </section>



    <!-- Footer -->
    <footer class="bg-black text-white text-center p-8">

        Raven Tech © 2026 All Rights Reserved

    </footer>



</body>

</html>