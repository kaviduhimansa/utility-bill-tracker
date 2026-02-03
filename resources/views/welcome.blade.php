<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Utility Bill Tracker | Sri Lanka</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* 🌀 Custom Background Animation */
            @keyframes float {
                0% { transform: translate(0px, 0px) rotate(0deg); }
                33% { transform: translate(30px, -50px) rotate(5deg); }
                66% { transform: translate(-20px, 20px) rotate(-5deg); }
                100% { transform: translate(0px, 0px) rotate(0deg); }
            }
            .animate-float { animation: float 8s infinite ease-in-out; }

            /* ✨ Text Entrance Animations */
            @keyframes fadeInUp {
                from { opacity: 0; transform: translateY(30px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .reveal { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
            .delay-1 { animation-delay: 0.2s; }
            .delay-2 { animation-delay: 0.4s; }
            .delay-3 { animation-delay: 0.6s; }

            /* Scroll Reveal Helper */
            .scroll-reveal {
                opacity: 0;
                transform: translateY(20px);
                transition: all 0.8s ease-out;
            }
            .scroll-reveal.active {
                opacity: 1;
                transform: translateY(0);
            }
        </style>
    </head>
    <body class="antialiased bg-white text-gray-900 scroll-smooth">
        
        <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">
            
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-12 h-12 animate-pulse group-hover:scale-110 transition-transform">
                    <span class="font-black text-xl tracking-tighter uppercase">Utility<span class="text-blue-600">Track</span></span>
                </a>
            </div>
            
            <div class="hidden md:flex space-x-8 font-bold text-xs uppercase tracking-widest items-center">
                <a href="{{ url('/') }}" class="hover:text-blue-600 transition">Home</a>
                <a href="#features" class="hover:text-blue-600 transition">Features</a>
                <a href="#about" class="hover:text-blue-600 transition">About</a>
                
                @auth
                    <a href="{{ url('/dashboard') }}" class="text-blue-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Login</a>
                    
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center bg-blue-600 text-white px-6 py-2 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-200 h-10">
                        Join Now
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

        <header class="relative pt-20 pb-32 overflow-hidden">
            <div class="absolute top-20 left-10 w-64 h-64 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float"></div>
            <div class="absolute bottom-10 right-10 w-80 h-80 bg-purple-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-float" style="animation-delay: 2s;"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center">
                    <span class="reveal inline-block px-4 py-1.5 mb-6 text-xs font-black tracking-widest text-blue-600 uppercase bg-blue-50 rounded-full">
                        Next-Gen Bill Management ⚡
                    </span>
                    <h1 class="reveal delay-1 text-6xl font-black text-gray-900 tracking-tighter sm:text-7xl mb-8 uppercase leading-none">
                        Track your bills <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">automatically.</span>
                    </h1>
                    <p class="reveal delay-2 text-xl text-gray-500 mb-12 max-w-2xl mx-auto font-medium">
                        The all-in-one system for Electricity, Water, and Internet bill tracking. Designed for modern efficiency.
                    </p>
                    <div class="reveal delay-3 flex flex-col sm:flex-row justify-center gap-6">
                        <a href="{{ route('register') }}" class="px-10 py-5 bg-blue-600 text-white font-black rounded-2xl shadow-2xl hover:bg-blue-700 transition transform hover:-translate-y-2 uppercase tracking-widest text-sm">
                            Get Started Free
                        </a>
                        <a href="#features" class="px-10 py-5 bg-white text-gray-800 font-black rounded-2xl border-2 border-gray-100 hover:bg-gray-50 transition uppercase tracking-widest text-sm">
                            Learn More
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <section id="features" class="py-24 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <div class="scroll-reveal group p-10 bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:-translate-y-4">
                        <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center mb-8 text-2xl group-hover:bg-blue-600 group-hover:text-white transition-colors duration-500">📊</div>
                        <h3 class="text-xl font-black mb-4 uppercase tracking-tight">Real-time Analytics</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Visualize spending habits with interactive Chart.js graphs.</p>
                    </div>
                    <div class="scroll-reveal group p-10 bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:-translate-y-4">
                        <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mb-8 text-2xl group-hover:bg-green-600 group-hover:text-white transition-colors duration-500">📄</div>
                        <h3 class="text-xl font-black mb-4 uppercase tracking-tight">PDF Reports</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Generate professional monthly summaries using DOMPDF technology.</p>
                    </div>
                    <div class="scroll-reveal group p-10 bg-white rounded-[2.5rem] shadow-sm hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:-translate-y-4">
                        <div class="w-14 h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-8 text-2xl group-hover:bg-purple-600 group-hover:text-white transition-colors duration-500">🔒</div>
                        <h3 class="text-xl font-black mb-4 uppercase tracking-tight">Secure Access</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Role-based security ensuring your data remains isolated and safe.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="py-32 bg-white overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="scroll-reveal bg-gradient-to-br from-gray-900 to-blue-900 rounded-[3.5rem] p-12 lg:p-20 text-white relative">
                    <img src="{{ asset('images/logo.png') }}" class="absolute right-0 bottom-0 w-96 opacity-5 grayscale pointer-events-none">
                    
                    <div class="relative z-10 lg:grid lg:grid-cols-2 lg:gap-20 items-center">
                        <div>
                            <h2 class="text-4xl font-black mb-8 uppercase italic underline decoration-blue-500 tracking-tighter">
                                System Information
                            </h2>
                            <p class="text-lg opacity-80 leading-relaxed mb-10 font-medium">
                                Developed as an undergraduate internship project, this system provides a robust framework for managing utility expenses. 
                                By integrating Laravel 12 and MySQL, we empower users at BCI Campus to take control of their financial data with modern tools.
                            </p>
                            <div class="grid grid-cols-2 gap-4 text-center">
                                <div class="p-6 bg-white/5 backdrop-blur-xl rounded-3xl border border-white/10">
                                    <span class="block text-3xl font-black mb-1">BCI</span>
                                    <span class="text-[10px] uppercase font-bold tracking-widest opacity-50">Campus Partner</span>
                                </div>
                                <div class="p-6 bg-white/5 backdrop-blur-xl rounded-3xl border border-white/10">
                                    <span class="block text-3xl font-black mb-1">2026</span>
                                    <span class="text-[10px] uppercase font-bold tracking-widest opacity-50">Project Year</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-12 lg:mt-0 lg:pl-10 border-l border-white/10">
                            <p class="text-xs font-black uppercase tracking-[0.4em] mb-4 text-blue-400">Project Architect</p>
                            <h3 class="text-3xl font-black mb-2 uppercase tracking-tighter">Kavidu Himansa</h3>
                            <p class="text-gray-400 font-bold mb-8 italic">Internship Portfolio Project</p>
                            
                            <div class="flex items-center gap-3 bg-blue-600/20 px-6 py-4 rounded-2xl border border-blue-500/30">
                                <span class="relative flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                                </span>
                                <span class="text-sm font-bold uppercase tracking-widest text-blue-100">System Live & Verified</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer id="contact" class="py-20 bg-gray-50 border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 text-center">
                <p class="text-[10px] font-black uppercase tracking-[0.5em] text-gray-400 mb-8">Developed with Passion in Sri Lanka 🇱🇰</p>
                <div class="flex justify-center gap-12 mb-10 font-black text-xs uppercase tracking-widest text-gray-600">
                    <a href="mailto:support@utilitytrack.lk" class="hover:text-blue-600 transition">Email</a>
                    <a href="https://github.com/kavidubandara" class="hover:text-blue-600 transition">GitHub</a>
                    <a href="#" class="hover:text-blue-600 transition">LinkedIn</a>
                </div>
                <p class="text-gray-400 text-[10px] font-bold">
                    &copy; {{ date('Y') }} Utility Bill Tracking System. All Rights Reserved.
                </p>
            </div>
        </footer>

        <script>
            function reveal() {
                var reveals = document.querySelectorAll(".scroll-reveal");
                for (var i = 0; i < reveals.length; i++) {
                    var windowHeight = window.innerHeight;
                    var elementTop = reveals[i].getBoundingClientRect().top;
                    var elementVisible = 100;
                    if (elementTop < windowHeight - elementVisible) {
                        reveals[i].classList.add("active");
                    }
                }
            }
            window.addEventListener("scroll", reveal);
            // Run on load
            reveal();
        </script>
    </body>
</html> 

