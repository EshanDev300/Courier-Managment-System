<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courier System | High Fidelity Network</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    
    <!-- AOS Animation Library parameters tweaked for smoother execution -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'brand-bg': '#0B0F19', // Deep Midnight
                        'brand-accent': '#10B981', // Neon Emerald
                        'brand-glow': '#06B6D4', // Electric Cyan
                        'brand-card': '#1E293B', // Slate 800
                    },
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 4s ease-in-out infinite',
                        'pulse-glow': 'pulseGlow 2s ease-in-out infinite alternate',
                        'spin-slow': 'spin 12s linear infinite',
                        'bounce-slow': 'bounce 3s infinite',
                        'pulse-fast': 'pulse 1s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-15px)' },
                        },
                        pulseGlow: {
                            'from': { boxShadow: '0 0 10px -2px rgba(16, 185, 129, 0.4)', borderColor: 'rgba(16, 185, 129, 0.5)' },
                            'to': { boxShadow: '0 0 35px 8px rgba(16, 185, 129, 0.9)', borderColor: 'rgba(16, 185, 129, 1)' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #0B0F19; color: #F3F4F6; overflow-x: hidden; scroll-behavior: smooth; }
        .glass-nav { background: rgba(11, 15, 25, 0.85); backdrop-filter: blur(25px); -webkit-backdrop-filter: blur(25px); border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        .glass-panel { background: rgba(30, 41, 59, 0.6); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border: 1px solid rgba(255,255,255,0.05); }
        .btn-hover { transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .btn-hover:hover { transform: translateY(-3px) scale(1.03); box-shadow: 0 15px 35px -5px rgba(16, 185, 129, 0.8); }
        
        .nav-link { position: relative; color: #9CA3AF; transition: color 0.4s ease; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;}
        .nav-link:hover { color: #10B981; text-shadow: 0 0 10px rgba(16,185,129,0.5); }
        
        /* Active Tab Glowing styles below */
        .nav-link.active-tab {
            color: #10B981;
            text-shadow: 0 0 20px rgba(16, 185, 129, 0.9);
        }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 3px; bottom: -8px; left: 0; background-color: #10B981; transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1); box-shadow: 0 0 10px rgba(16,185,129,0.8); }
        .nav-link:hover::after, .nav-link.active-tab::after { width: 100%; }
        
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0B0F19; }
        ::-webkit-scrollbar-thumb { background: #1E293B; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #10B981; }
    </style>
</head>
<body class="antialiased selection:bg-brand-accent selection:text-white flex flex-col min-h-screen">

    <!-- Redesigned High-End Navbar with Actual Base Image AND Side Logo -->
    <nav class="glass-nav text-white p-3 sticky top-0 z-[100] transition-all duration-300 shadow-[0_10px_40px_rgba(0,0,0,0.5)]">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            
            <!-- Logo Section without background photo -->
            <a href="/" class="relative flex items-center h-[70px] overflow-hidden rounded-xl border-2 border-brand-accent shadow-[0_0_20px_rgba(16,185,129,0.5)] group block px-4" data-aos="fade-down" data-aos-duration="1200">
                <div class="absolute inset-0 bg-brand-bg opacity-80 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <div class="relative z-10 flex items-center space-x-4 w-full" data-aos="zoom-in" data-aos-delay="300">
                    <!-- OFFICIAL BRANDING LOGO (REPLICATED SVG FOR ZERO-LATENCY) -->
                    <div class="h-16 w-auto flex items-center group relative">
                        <svg viewBox="0 0 250 150" class="h-16 w-auto drop-shadow-[0_0_15px_rgba(16,185,129,0.3)] transition-all duration-500 group-hover:scale-110" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Blue Shield Base -->
                            <path d="M125 15L190 40Q190 100 125 130Q60 100 60 40L125 15Z" stroke="#3B82F6" stroke-width="8" fill="none" class="opacity-80"/>
                            <!-- Globe Matrix -->
                            <g opacity="0.5">
                                <circle cx="125" cy="65" r="40" stroke="#F97316" stroke-width="1.5"/>
                                <ellipse cx="125" cy="65" rx="15" ry="40" stroke="#F97316" stroke-width="1.5"/>
                                <path d="M85 65H165" stroke="#F97316" stroke-width="1.5"/>
                            </g>
                            <!-- Speed Lines -->
                            <path d="M30 60H65M20 75H55M40 90H75" stroke="#F97316" stroke-width="3" stroke-linecap="round" class="animate-pulse"/>
                            <!-- Package Core -->
                            <path d="M110 65L125 55L140 65L125 75L110 65Z" fill="#1E3A8A" stroke="#3B82F6" stroke-width="1"/>
                            <path d="M110 65V85L125 95V75L110 65Z" fill="#2563EB" stroke="#1E3A8A" stroke-width="1"/>
                            <path d="M140 65V85L125 95V75L140 65Z" fill="#3B82F6" stroke="#1E3A8A" stroke-width="1"/>
                            <!-- Action Arrow -->
                            <path d="M135 75L210 75L195 65M210 75L195 85" stroke="#F97316" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        
                        <div class="h-10 w-px bg-gray-800 mx-4 hidden md:block"></div>
                    </div>
                    
                    <h1 class="text-xl font-black tracking-tight leading-tight text-white drop-shadow-[0_5px_5px_rgba(0,0,0,0.5)] uppercase">
                        Courier<br>
                        <span class="text-brand-accent drop-shadow-[0_0_15px_rgba(16,185,129,0.7)] group-hover:text-white transition-colors">CMS System</span>
                    </h1>
                </div>
            </a>

            <!-- Navigation Links with Active Tab Logic -->
            <div class="space-x-8 hidden md:flex items-center">
                <a href="/" class="nav-link {{ Request::is('/') ? 'active-tab' : '' }}" data-aos="fade-down" data-aos-delay="100">Tracking</a>
                <a href="/about" class="nav-link {{ Request::is('about') ? 'active-tab' : '' }}" data-aos="fade-down" data-aos-delay="200">About Core</a>
                <a href="/services" class="nav-link {{ Request::is('services') ? 'active-tab' : '' }}" data-aos="fade-down" data-aos-delay="300">Logistics</a>
                <a href="/contact" class="nav-link {{ Request::is('contact') ? 'active-tab' : '' }}" data-aos="fade-down" data-aos-delay="400">Support</a>
                <a href="/login" class="group relative px-8 py-3 ml-6 rounded-full font-black tracking-widest uppercase overflow-hidden {{ Request::is('login') || Request::is('dashboard*') ? 'bg-brand-accent text-brand-bg shadow-[0_0_25px_rgba(16,185,129,0.8)] scale-105' : 'bg-transparent text-brand-accent border-2 border-brand-accent hover:text-brand-bg hover:shadow-[0_0_20px_rgba(16,185,129,0.5)]' }} transition-all duration-500 flex items-center" data-aos="zoom-in" data-aos-delay="500">
                    <span class="absolute inset-0 bg-brand-accent translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out z-0 {{ Request::is('login') || Request::is('dashboard*') ? 'translate-y-0' : '' }}"></span>
                    <span class="relative z-10 flex items-center">
                        <svg class="w-4 h-4 mr-2 {{ Request::is('login') || Request::is('dashboard*') ? 'animate-spin-slow' : 'group-hover:animate-spin-slow' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        Staff Portal
                    </span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content Injection -->
    <main class="flex-grow z-10 relative">
        @yield('content')
    </main>

    <!-- Redesigned Cyber Footer -->
    <footer class="bg-[#05080f] text-gray-400 pt-20 pb-10 border-t-2 border-brand-accent relative overflow-hidden z-20">
        <!-- Glowing orb -->
        <div class="absolute -bottom-32 left-1/2 -translate-x-1/2 w-full max-w-3xl h-64 bg-brand-accent rounded-full opacity-[0.15] blur-[150px] pointer-events-none animate-pulse-glow"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-12 mb-16">
                <!-- Brand Info -->
                <div class="col-span-1 md:col-span-2 pr-4" data-aos="fade-right" data-aos-duration="1200">
                    <h2 class="text-3xl font-black text-white mb-6 tracking-tight flex items-center">
                        <!-- OFFICAL CMS FOOTER LOGO -->
                        <div class="h-12 w-auto flex items-center group mr-6 flex-shrink-0">
                            <svg viewBox="0 0 250 150" class="h-12 w-auto drop-shadow-[0_0_15px_rgba(16,185,129,0.3)]" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M125 15L190 40Q190 100 125 130Q60 100 60 40L125 15Z" stroke="#3B82F6" stroke-width="8" fill="none" class="opacity-80"/>
                                <g opacity="0.5">
                                    <circle cx="125" cy="65" r="40" stroke="#F97316" stroke-width="1.5"/>
                                    <ellipse cx="125" cy="65" rx="15" ry="40" stroke="#F97316" stroke-width="1.5"/>
                                    <path d="M85 65H165" stroke="#F97316" stroke-width="1.5"/>
                                </g>
                                <path d="M110 65L125 55L140 65L125 75L110 65Z" fill="#1E3A8A" stroke="#3B82F6" stroke-width="1"/>
                                <path d="M110 65V85L125 95V75L110 65Z" fill="#2563EB" stroke="#1E3A8A" stroke-width="1"/>
                                <path d="M140 65V85L125 95V75L140 65Z" fill="#3B82F6" stroke="#1E3A8A" stroke-width="1"/>
                                <path d="M135 75L210 75L195 65M210 75L195 85" stroke="#F97316" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <span class="whitespace-nowrap">COURIER <span class="text-brand-accent">SYSTEM</span></span>
                    </h2>
                    <p class="text-sm text-gray-500 leading-relaxed mb-6 font-medium">
                        Bridging global distances natively on a hyper-fast, highly animated infrastructure.
                    </p>
                </div>

                <!-- Links Grid -->
                <div data-aos="fade-up" data-aos-duration="1200" data-aos-delay="100">
                    <h3 class="text-white font-black mb-5 tracking-widest uppercase text-xs animate-pulse">HQ Network</h3>
                    <ul class="space-y-4 text-sm font-bold">
                        <li><a href="/" class="hover:text-brand-accent transition-colors flex items-center group"><svg class="w-4 h-4 mr-3 text-brand-accent group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg> Live Tracking</a></li>
                        <li><a href="/login" class="hover:text-brand-accent transition-colors flex items-center group"><svg class="w-4 h-4 mr-3 text-brand-accent group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg> Secure Portal</a></li>
                    </ul>
                </div>

                <!-- Contact Grid -->
                <div data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                    <h3 class="text-white font-black mb-5 tracking-widest uppercase text-xs animate-pulse">Operations</h3>
                    <ul class="space-y-5 text-sm font-bold text-gray-300">
                        <li class="flex items-start">
                            <span class="text-brand-accent mt-0.5 mr-4"><svg class="w-5 h-5 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg></span>
                            Sector 7G, Cyber Logistics Hub, CL
                        </li>
                    </ul>
                </div>

                <!-- Functional Newsletter -->
                <div data-aos="fade-left" data-aos-duration="1200" data-aos-delay="300">
                    <h3 class="text-white font-black mb-5 tracking-widest uppercase text-xs animate-pulse">Priority Access</h3>
                    <form action="/subscribe" method="POST" class="flex relative group shadow-[0_5px_20px_rgba(0,0,0,0.5)]">
                        @csrf
                        <input type="email" name="email" placeholder="Email ping..." class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-l-xl px-4 py-3 focus:border-brand-accent outline-none text-white transition-colors text-sm font-bold" required>
                        <button type="submit" class="bg-brand-accent text-brand-bg px-5 py-3 rounded-r-xl font-black hover:bg-white hover:text-black hover:shadow-[0_0_20px_rgba(255,255,255,0.8)] transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </footer>

    <!-- Alpine.js (Global UI Logic) -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Initialize AOS Animations -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1200, 
            easing: 'ease-out-cubic',
            once: false,
            mirror: true,
            offset: 50,
            anchorPlacement: 'top-bottom',
        });
    </script>
</body>
</html>
