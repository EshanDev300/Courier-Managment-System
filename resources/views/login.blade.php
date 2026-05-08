@extends('layouts.app')

@section('content')
<!-- Alpine.js bound context for password toggle -->
<div x-data="{ showPass: false }" class="bg-brand-bg relative py-20 min-h-[85vh] flex items-center justify-center overflow-hidden">
    
    <!-- Deep Space Matrix grid -->
    <div class="absolute inset-0 opacity-[0.02] pointer-events-none" style="background-image: linear-gradient(#10B981 1px, transparent 1px), linear-gradient(90deg, #10B981 1px, transparent 1px); background-size: 40px 40px;"></div>
    
    <!-- Background glowing orbs -->
    <div class="absolute top-0 right-[10%] w-[500px] h-[500px] bg-brand-accent rounded-full mix-blend-screen filter blur-[200px] opacity-[0.05] animate-pulse"></div>
    <div class="absolute bottom-10 left-[10%] w-[400px] h-[400px] bg-brand-glow rounded-full mix-blend-screen filter blur-[200px] opacity-[0.08] animate-pulse-slow"></div>

    <div class="w-full max-w-lg relative z-10 px-4">
        
        <!-- Main Form Glass Container -->
        <div class="bg-[#111827] bg-opacity-80 backdrop-blur-2xl rounded-[2.5rem] border border-gray-800 shadow-[0_30px_60px_rgba(0,0,0,0.8)] p-10 md:p-14 relative group overflow-hidden" data-aos="zoom-in" data-aos-duration="1200">
            
            <!-- Animated Top Border Line -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-brand-accent to-transparent"></div>

            <div class="relative z-10">
                
                <!-- Official CMS Logo Marker -->
                <div class="flex justify-center mb-8" data-aos="fade-down" data-aos-delay="200">
                    <div class="h-24 w-auto flex items-center justify-center p-4 bg-[#0a0f18] rounded-[2rem] border-2 border-brand-accent shadow-[0_0_30px_rgba(16,185,129,0.3)] transition-transform hover:scale-110 duration-500">
                        <svg viewBox="0 0 250 150" class="h-16 w-auto" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M125 15L190 40Q190 100 125 130Q60 100 60 40L125 15Z" stroke="#3B82F6" stroke-width="8" fill="none" class="opacity-80"/>
                            <g opacity="0.5">
                                <circle cx="125" cy="65" r="40" stroke="#F97316" stroke-width="1.5"/>
                                <ellipse cx="125" cy="65" rx="15" ry="40" stroke="#F97316" stroke-width="1.5"/>
                                <path d="M85 65H165" stroke="#F97316" stroke-width="1.5"/>
                            </g>
                            <path d="M30 60H65M20 75H55M40 90H75" stroke="#F97316" stroke-width="3" stroke-linecap="round" class="animate-pulse"/>
                            <path d="M110 65L125 55L140 65L125 75L110 65Z" fill="#1E3A8A" stroke="#3B82F6" stroke-width="1"/>
                            <path d="M110 65V85L125 95V75L110 65Z" fill="#2563EB" stroke="#1E3A8A" stroke-width="1"/>
                            <path d="M140 65V85L125 95V75L140 65Z" fill="#3B82F6" stroke="#1E3A8A" stroke-width="1"/>
                            <path d="M135 75L210 75L195 65M210 75L195 85" stroke="#F97316" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                </div>

                <!-- Text Header -->
                <h2 class="text-4xl font-black text-white text-center mb-1 tracking-tight" data-aos="fade-up" data-aos-delay="300">Staff Control</h2>
                <p class="text-brand-accent text-center text-sm font-bold tracking-widest uppercase mb-10" data-aos="fade-up" data-aos-delay="400">Restricted Intranet Hub</p>

                <!-- Laravel Validation Errors -->
                @if($errors->any())
                <div class="mb-8 bg-red-900 bg-opacity-20 border border-red-500 rounded-2xl p-4 flex items-start animate-pulse shadow-[0_0_15px_rgba(239,68,68,0.3)]">
                    <svg class="w-6 h-6 text-red-500 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <p class="text-red-400 text-sm font-bold">{{ $errors->first() }}</p>
                </div>
                @endif

                <form method="POST" action="/login-post" class="space-y-6">
                    @csrf
                    
                    <!-- Clean Stacked Email Input -->
                    <div data-aos="fade-up" data-aos-delay="500">
                        <label class="block text-gray-400 text-xs font-black tracking-widest uppercase mb-2 ml-1">Secure Email ID</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-brand-accent group-focus-within:text-white transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg></span>
                            <input type="email" name="email" value="{{ old('email') }}" class="w-full bg-[#0a0f18] text-white font-mono text-lg tracking-wide border border-gray-700 rounded-2xl py-4 pl-12 pr-4 focus:outline-none focus:border-brand-accent focus:shadow-[0_0_15px_rgba(16,185,129,0.3)] transition-all placeholder-gray-600" placeholder="admin@courier.com" required autofocus>
                        </div>
                    </div>

                    <!-- Clean Stacked Password Input -->
                    <div data-aos="fade-up" data-aos-delay="600">
                        <label class="block text-gray-400 text-xs font-black tracking-widest uppercase mb-2 ml-1">Encrypted Password</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-brand-glow group-focus-within:text-white transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path></svg></span>
                            
                            <input :type="showPass ? 'text' : 'password'" name="password" class="w-full bg-[#0a0f18] text-white font-mono text-lg tracking-wide border border-gray-700 rounded-2xl py-4 pl-12 pr-12 focus:outline-none focus:border-brand-glow focus:shadow-[0_0_15px_rgba(6,182,212,0.3)] transition-all placeholder-gray-600" placeholder="••••••••" required>
                            
                            <!-- Perfect Centered Eye Toggle -->
                            <button type="button" @click="showPass = !showPass" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500 hover:text-white transition-colors focus:outline-none">
                                 <svg x-show="!showPass" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                 <svg x-show="showPass" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- ULTIMATE AUTHORIZE LOGIN BUTTON FIX -->
                    <div class="pt-6" data-aos="zoom-in" data-aos-delay="700">
                        <button type="submit" class="w-full bg-gradient-to-r from-brand-accent to-emerald-400 text-black font-black uppercase tracking-widest h-20 rounded-2xl transition-all duration-300 relative overflow-hidden group/btn border border-white border-opacity-20 hover:border-opacity-100 shadow-[0_0_40px_rgba(16,185,129,0.5)]">
                            <!-- High-Performance Shine -->
                            <span class="absolute top-0 left-0 w-full h-full bg-white opacity-20 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000 ease-in-out skew-x-12"></span>
                            
                            <div class="relative z-10 flex items-center justify-center space-x-3">
                                <span class="group-hover/btn:-translate-x-2 transition-transform duration-300">AUTHORIZE LOGIN</span>
                                <svg class="w-6 h-6 opacity-0 group-hover/btn:opacity-100 group-hover/btn:translate-x-2 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path></svg>
                            </div>
                        </button>
                    </div>

                </form>
            </div>
        </div>

        <p class="text-center mt-10 text-gray-600 text-xs font-bold uppercase tracking-widest" data-aos="fade-up" data-aos-delay="800">
            Unauthorized access highly restricted
        </p>
    </div>
</div>

<!-- Include Alpine -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
