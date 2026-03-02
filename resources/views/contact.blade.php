<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <title>Contact - Raven Tech</title>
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
                <li><a href="{{ url('/contact') }}" class="text-red-500">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- HERO -->
    <section
        class="relative min-h-[500px] flex flex-col items-center justify-center text-white text-center bg-cover bg-center pt-20"
        style="background-image: url('https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=1950&q=804');">

        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-75"></div>

        <!-- Content -->
        <div class="relative z-10 px-8">
            <h2 class="text-5xl font-bold mb-6">Get In Touch</h2>
            <p class="text-xl text-gray-300 max-w-2xl mx-auto mb-8">
                Have a project or question? Reach out to us and let's discuss how we can help your business grow.
            </p>

            <!-- Scroll Button -->
            <a href="#contact-form">
                <button class="bg-red-600 px-6 py-3 rounded-lg font-bold text-lg 
            hover:bg-red-700 hover:scale-105 hover:shadow-red-500/50 hover:shadow-lg 
            transition duration-300">
                    Start Message
                </button>
            </a>
    </section>

    <!-- CONTACT FORM & INFO -->
    <section id="contact-form" class="container mx-auto py-24 px-8">
        <div class="grid md:grid-cols-2 gap-16">

            <!-- Contact Form -->
            @if(session('success'))
                <div id="successAlert" class="fixed top-28 right-8 
                                bg-emerald-500 text-white px-5 py-3 
                                rounded-lg shadow-xl text-sm font-semibold z-[999]
                                animate-bounce">
                    ✔ Message Sent!
                </div>

                <script>
                    setTimeout(() => {
                        document.getElementById('successAlert').remove();
                    }, 3000);
                </script>
            @endif
            <div class="bg-gray-800 p-10 rounded-lg shadow-lg">
                <h3 class="text-3xl font-bold mb-6 text-white">Contact Form</h3>

                <form action="{{ route('contact.store') }}" method="POST" class="flex flex-col gap-6">
                    @csrf
                    <input type="text" name="name" placeholder="Your Name"
                        class="p-4 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-red-500">
                    <input type="email" name="email" placeholder="Your Email"
                        class="p-4 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-red-500">
                    <textarea name="message" rows="5" placeholder="Your Message"
                        class="p-4 rounded-lg bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-red-500"></textarea>
                    <button type="submit"
                        class="bg-red-600 px-6 py-3 rounded-lg font-bold hover:bg-red-700 hover:scale-105 hover:shadow-lg transition duration-300">
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="flex flex-col justify-center gap-8">
                <div>
                    <h3 class="text-3xl font-bold mb-2 text-white">Contact Information</h3>
                    <p class="text-gray-300">Raven Tech Corporation</p>
                    <p class="text-gray-300">JL. Teritip Laut, Balikpapan City, Indonesia</p>
                </div>

                <div>
                    <h3 class="text-2xl font-bold mb-2 text-white">Email</h3>
                    <p class="text-gray-300">contact@raventech.com</p>
                </div>

                <div>
                    <h3 class="text-2xl font-bold mb-2 text-white">Phone</h3>
                    <p class="text-gray-300">+62 852 8009 1378</p>
                </div>

                <div>
                    <h3 class="text-2xl font-bold mb-2 text-white">Follow Us</h3>
                    <div class="flex gap-6 mt-2 items-center">

                        <!-- Instagram -->
                        <a href="https://instagram.com/threesatya._" target="_blank"
                            class="flex items-center gap-2 hover:text-pink-500 transition">

                            <!-- Instagram Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M7 2C4.24 2 2 4.24 2 7v10c0 
            2.76 2.24 5 5 5h10c2.76 0 5-2.24 
            5-5V7c0-2.76-2.24-5-5-5H7zm10 
            2c1.66 0 3 1.34 3 3v10c0 
            1.66-1.34 3-3 3H7c-1.66 
            0-3-1.34-3-3V7c0-1.66 
            1.34-3 3-3h10zm-5 
            3a5 5 0 100 10 5 5 0 
            000-10zm0 2a3 3 0 110 
            6 3 3 0 010-6zm4.5-2.75a1 
            1 0 100 2 1 1 0 000-2z" />
                            </svg>

                            Instagram
                        </a>

                        <a href="https://www.tiktok.com/@0nlyriel_" target="_blank"
                            class="group flex items-center gap-0.4 text-gray-300 hover:text-cyan-400 transition duration-300">

                            <svg viewBox="0 0 24 24" class="w-6 h-6 shrink-0 fill-current">
                                <path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z" />
                            </svg>

                            <span class="text-lg font-medium">TikTok</span>
                        </a>

                        <!-- YouTube -->
                        <a href="https://www.youtube.com/@arilaril8431" target="_blank"
                            class="flex items-center gap-2 hover:text-red-500 transition">

                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M23.5 6.2a3 
            3 0 00-2.1-2.1C19.5 
            3.5 12 3.5 12 
            3.5s-7.5 0-9.4.6A3 
            3 0 00.5 6.2 31 
            31 0 000 12a31 
            31 0 00.5 5.8 3 
            3 0 002.1 2.1C4.5 
            20.5 12 20.5 12 
            20.5s7.5 0 9.4-.6a3 
            3 0 002.1-2.1A31 
            31 0 0024 12a31 
            31 0 00-.5-5.8zM9.5 
            15.5v-7l6 3.5-6 3.5z" />
                            </svg>

                            YouTube
                        </a>

                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-black text-white text-center p-8">
        Raven Tech © 2026 All Rights Reserved
    </footer>

</body>

</html>