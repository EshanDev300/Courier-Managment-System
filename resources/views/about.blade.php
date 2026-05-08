@extends('layouts.app')

@section('content')
<!-- Hero About -->
<div class="relative pt-32 pb-24 lg:pt-48 lg:pb-32 overflow-hidden bg-brand-bg border-b border-gray-800">
    <div class="absolute inset-0 z-0 opacity-[0.05] pointer-events-none" style="background-image: linear-gradient(#3B82F6 1px, transparent 1px), linear-gradient(90deg, #3B82F6 1px, transparent 1px); background-size: 80px 80px;" data-aos="fade-in" data-aos-duration="3000"></div>
    
    <div class="relative z-10 max-w-7xl mx-auto px-4 text-center">
        <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-900 bg-opacity-30 mb-8 border border-blue-500 border-opacity-30 self-start group cursor-default shadow-lg" data-aos="zoom-in" data-aos-duration="1000">
            <span class="text-blue-400 font-bold text-xs tracking-widest uppercase items-center flex animate-pulse">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                System Intelligence
            </span>
        </div>
        <h1 class="text-5xl md:text-8xl font-black text-white mb-6 tracking-tighter" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
            Architectured <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-glow via-brand-accent to-blue-500" data-aos="fade-left" data-aos-duration="1500" data-aos-delay="600">For The Future</span>
        </h1>
        <p class="text-xl text-gray-400 max-w-3xl mx-auto font-light leading-relaxed" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="800">
            Eliminating standard third-party tools. We crafted a custom manual SQL migration schema natively wired into a multi-page Laravel logic gate. 
        </p>
    </div>
</div>

<!-- Stats / Vision -->
<div class="py-24 bg-[#080b13] relative z-20 shadow-2xl overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Animated Count Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center mb-32">
            <div class="bg-brand-card bg-opacity-50 p-8 rounded-3xl border border-gray-800 shadow-xl hover:border-brand-accent transition-colors group cursor-default" data-aos="flip-up" data-aos-delay="100">
                <p class="text-5xl font-black text-white mb-3 group-hover:scale-125 transition-transform origin-center duration-500">99<span class="text-brand-accent animate-pulse">%</span></p>
                <p class="text-gray-500 font-bold tracking-widest text-xs uppercase" data-aos="fade-up" data-aos-delay="500">Ping Rate</p>
            </div>
            <div class="bg-brand-card bg-opacity-50 p-8 rounded-3xl border border-gray-800 shadow-xl hover:border-brand-glow transition-colors group cursor-default" data-aos="flip-up" data-aos-delay="300">
                <p class="text-5xl font-black text-white mb-3 group-hover:scale-125 transition-transform origin-center duration-500">14<span class="text-brand-glow animate-pulse">k</span></p>
                <p class="text-gray-500 font-bold tracking-widest text-xs uppercase" data-aos="fade-up" data-aos-delay="600">Code Layers</p>
            </div>
            <div class="bg-brand-card bg-opacity-50 p-8 rounded-3xl border border-gray-800 shadow-xl hover:border-blue-500 transition-colors group cursor-default" data-aos="flip-up" data-aos-delay="500">
                <p class="text-5xl font-black text-white mb-3 group-hover:scale-125 transition-transform origin-center duration-500">X<span class="text-blue-500 animate-pulse">ML</span></p>
                <p class="text-gray-500 font-bold tracking-widest text-xs uppercase" data-aos="fade-up" data-aos-delay="700">Reports Gen</p>
            </div>
            <div class="bg-brand-card bg-opacity-50 p-8 rounded-3xl border border-gray-800 shadow-xl hover:border-brand-accent transition-colors group cursor-default" data-aos="flip-up" data-aos-delay="700">
                <p class="text-5xl font-black text-white mb-3 group-hover:scale-125 transition-transform origin-center duration-500">0<span class="text-brand-accent animate-pulse">ms</span></p>
                <p class="text-gray-500 font-bold tracking-widest text-xs uppercase" data-aos="fade-up" data-aos-delay="800">Image Latency</p>
            </div>
        </div>

        <!-- Vision Focus -->
        <div class="bg-brand-card border border-gray-800 rounded-[3rem] p-10 md:p-20 flex flex-col md:flex-row items-center gap-16 relative group shadow-[0_30px_60px_rgba(0,0,0,0.8)]" data-aos="zoom-in-up" data-aos-duration="1500">
            
            <div class="md:w-1/2 relative flex justify-center w-full" data-aos="fade-right" data-aos-delay="400">
                 <svg viewBox="0 0 512 512" fill="none" class="w-full h-auto text-white drop-shadow-2xl opacity-90 relative z-10 max-w-sm group-hover:-translate-y-8 group-hover:rotate-12 transition-transform duration-[2s] animate-float">
                    <rect x="156" y="156" width="200" height="200" rx="30" fill="#0B0F19" stroke="#10B981" stroke-width="8"/>
                    <rect x="196" y="196" width="120" height="120" rx="20" fill="#1E293B" stroke="#06B6D4" stroke-width="6"/>
                    <path d="M156 256H50M462 256H356M256 156V50M256 462V356M156 156L80 80M356 356L432 432M356 156L432 80M156 356L80 432" stroke="#10B981" stroke-width="8" stroke-linecap="round" class="animate-pulse"/>
                </svg>
            </div>
            
            <div class="md:w-1/2 relative z-10">
                <h3 class="text-brand-accent font-black tracking-widest text-xs mb-4 uppercase flex items-center" data-aos="fade-left" data-aos-delay="600">
                    <span class="w-8 h-1 bg-brand-accent inline-block mr-4 rounded-full"></span> The Core Mission
                </h3>
                <h2 class="text-4xl md:text-5xl font-black text-white mb-8 leading-tight tracking-tight" data-aos="fade-left" data-aos-delay="800">Backend Excellence.</h2>
                <div class="space-y-6">
                    <p class="text-lg text-gray-400 leading-relaxed font-light" data-aos="fade-left" data-aos-delay="1000">
                        This system replaces conventional external assets with native graphic encoding. Our custom database engine securely fragments.
                    </p>
                    <p class="text-lg text-gray-400 leading-relaxed font-light border-l-4 border-gray-800 pl-6 animate-pulse" data-aos="fade-left" data-aos-delay="1200">
                        <em class="text-gray-300">"We eliminated broken image dependencies by embedding mathematics straight into the markup. Welcome to Courier System."</em>
                    </p>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection
