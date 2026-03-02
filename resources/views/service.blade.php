<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <title>Services - Raven Tech</title>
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
                <li><a href="{{ url('/services') }}" class="text-red-500">Services</a></li>
                <li><a href="{{ url('/contact') }}" class="hover:text-red-500">Contact</a></li>

            </ul>

        </div>

    </nav>



    <!-- HERO -->
    <section class="relative h-[500px] flex items-center justify-center text-white text-center bg-cover bg-center pt-20"
        style="background-image: url('https://images.unsplash.com/photo-1515879218367-8466d910aaa4');">
        <div class="absolute inset-0 bg-black bg-opacity-75"></div>

        <div class="relative z-10 mt-22 px-8">

            <h2 class="text-5xl font-bold mb-6">
                Our Services
            </h2>

            <p class="text-xl text-gray-300 max-w-2xl mx-auto mb-8">
                Secure, scalable, and modern IT solutions engineered for performance.
            </p>

            <a href="#services">
                <button class="bg-red-600 px-8 py-3 rounded-lg font-bold 
            hover:bg-red-700 hover:scale-110 hover:shadow-red-500/50 hover:shadow-lg 
            transition duration-300">
                    Explore Services
                </button>
            </a>

        </div>

    </section>



    <!-- SERVICES GRID -->
    <section id="services" class="container mx-auto py-24 px-8">

        <h2 class="text-4xl font-bold text-center mb-16">
            Core Expertise
        </h2>

        <div class="grid grid-cols-3 gap-10">

            <!-- Web Development -->
            <div class="bg-black p-8 rounded-lg shadow-lg text-center
        hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl transition duration-300">

                <h3 class="text-2xl font-bold mb-4 text-red-500">
                    Web Application Development
                </h3>

                <p class="text-gray-300">
                    High-performance web applications built with modern frameworks,
                    optimized for scalability, speed, and security.
                </p>

            </div>

            <!-- Cyber Security -->
            <div class="bg-black p-8 rounded-lg shadow-lg text-center
        hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl transition duration-300">

                <h3 class="text-2xl font-bold mb-4 text-red-500">
                    Cyber Security & Risk Management
                </h3>

                <p class="text-gray-300">
                    Advanced security auditing, penetration testing,
                    and infrastructure hardening to protect digital assets.
                </p>

            </div>

            <!-- UI UX -->
            <div class="bg-black p-8 rounded-lg shadow-lg text-center
        hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl transition duration-300">

                <h3 class="text-2xl font-bold mb-4 text-red-500">
                    UI / UX Engineering
                </h3>

                <p class="text-gray-300">
                    User-centered design systems crafted for clarity,
                    usability, and conversion optimization.
                </p>

            </div>

        </div>

    </section>



    <!-- ENTERPRISE ZIGZAG 1 -->
    <section class="bg-gray-900 py-24 px-8">

        <div class="container mx-auto flex items-center gap-16">

            <!-- IMAGE -->
            <div class="w-1/2">
                <img src="{{ asset('images/code2.png') }}" class="w-full h-[380px] object-cover rounded-lg shadow-lg
                hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl
                transition duration-300">
            </div>

            <!-- TEXT -->
            <div class="w-1/2">

                <h2 class="text-4xl font-bold mb-6">
                    Enterprise Infrastructure & Architecture
                </h2>

                <p class="text-gray-300 text-lg mb-4">
                    Raven Tech designs scalable and resilient IT ecosystems
                    engineered for enterprise performance and long-term sustainability.
                </p>

                <p class="text-gray-400 text-lg mb-4">
                    From secure cloud environments to optimized server clusters,
                    we implement structured architectures that prioritize uptime,
                    data integrity, and system reliability.
                </p>

                <p class="text-gray-500 text-lg">
                    Our solutions ensure your infrastructure remains efficient,
                    adaptable, and future-ready in an evolving digital landscape.
                </p>

            </div>

        </div>

    </section>

    <!-- ENTERPRISE ZIGZAG 2 -->
    <section class="bg-gray-900 py-24 px-8">

        <div class="container mx-auto flex items-center gap-16">

            <!-- TEXT -->
            <div class="w-1/2">

                <h2 class="text-4xl font-bold mb-6">
                    Advanced Software Engineering
                </h2>

                <p class="text-gray-300 text-lg mb-4">
                    We build modular and high-performance software systems
                    tailored to complex operational requirements.
                </p>

                <p class="text-gray-400 text-lg mb-4">
                    Through structured backend architecture, API-first development,
                    and secure coding standards, we deliver scalable digital platforms.
                </p>

                <p class="text-gray-500 text-lg">
                    Every application is engineered with performance optimization,
                    maintainability, and long-term business growth in mind.
                </p>

            </div>

            <!-- IMAGE -->
            <div class="w-1/2">
                <img src="{{ asset('images/kali.jpg') }}" class="w-full h-[380px] object-cover rounded-lg shadow-lg
                hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl
                transition duration-300">
            </div>

        </div>

    </section>

    <!-- DIGITAL TRANSFORMATION -->
    <section class="bg-gray-900 pt-12 pb-16 px-8">

        <div class="container mx-auto flex items-center gap-16">

            <!-- IMAGE (PINDAH KE KIRI) -->
            <div class="w-1/2">

                <img src="{{ asset('images/code.jpg') }}" class="w-full h-[380px] object-cover rounded-lg shadow-lg
                hover:scale-105 hover:shadow-red-500/40 hover:shadow-xl
                transition duration-300">

            </div>

            <!-- TEXT -->
            <div class="w-1/2">

                <h2 class="text-4xl font-bold mb-6">
                    Digital Transformation & System Integration
                </h2>

                <p class="text-gray-300 text-lg mb-4">
                    We help organizations modernize legacy systems and integrate
                    digital technologies into every layer of their operations.
                </p>

                <p class="text-gray-400 text-lg mb-4">
                    Through structured system migration, API integrations,
                    and workflow automation, we create connected digital ecosystems
                    that improve productivity and operational visibility.
                </p>

                <p class="text-gray-500 text-lg mb-4">
                    Our approach ensures seamless data synchronization,
                    optimized process management, and scalable architecture
                    that adapts to evolving business demands.
                </p>

                <p class="text-gray-600 text-lg">
                    Raven Tech enables businesses to move beyond traditional
                    infrastructures and embrace intelligent, data-driven innovation.
                </p>

            </div>

        </div>

    </section>

    <!-- TECHNOLOGY STACK -->
    <section class="pt-24 pb-24 px-8 bg-gray-900">

        <h2 class="text-4xl font-bold text-center mb-16">
            Technology Stack
        </h2>

        <div class="container mx-auto grid grid-cols-4 gap-10 text-center">

            <div class="bg-black p-6 rounded-lg hover:shadow-red-500/40 hover:shadow-xl transition duration-300">
                <h3 class="text-xl font-bold text-red-500">Laravel</h3>
            </div>

            <div class="bg-black p-6 rounded-lg hover:shadow-red-500/40 hover:shadow-xl transition duration-300">
                <h3 class="text-xl font-bold text-red-500">React</h3>
            </div>

            <div class="bg-black p-6 rounded-lg hover:shadow-red-500/40 hover:shadow-xl transition duration-300">
                <h3 class="text-xl font-bold text-red-500">Docker</h3>
            </div>

            <div class="bg-black p-6 rounded-lg hover:shadow-red-500/40 hover:shadow-xl transition duration-300">
                <h3 class="text-xl font-bold text-red-500">AWS Cloud</h3>
            </div>

        </div>

    </section>





    <!-- CALL TO ACTION -->
    <section class="bg-gray-950  py-24 text-center">

        <h2 class="text-4xl font-bold mb-6">
            Ready To Transform Your Infrastructure?
        </h2>

        <p class="text-gray-400 mb-8">
            Let Raven Tech engineer secure and scalable systems for your business.
        </p>

        <a href="/contact" class="bg-red-600 px-8 py-4 rounded-lg font-bold
    hover:bg-red-700 hover:scale-110 hover:shadow-red-500/50 hover:shadow-lg
    transition duration-300">
            Contact Our Team
        </a>

    </section>



    <!-- Footer -->
    <footer class="bg-black text-white text-center p-8 text-lg">

        Raven Tech © 2026 All Rights Reserved

    </footer>



</body>

</html>