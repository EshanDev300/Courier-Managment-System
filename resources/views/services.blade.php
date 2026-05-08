@extends('layouts.app')

@section('content')
<!-- Page Header -->
<div class="bg-brand-bg py-24 md:py-32 relative overflow-hidden border-b border-gray-800">
    <!-- Cyber decorative sphere -->
    <div class="absolute top-10 right-10 w-96 h-96 bg-brand-glow rounded-full mix-blend-screen filter blur-[150px] opacity-20 animate-pulse-glow" data-aos="zoom-in" data-aos-duration="3000"></div>

    <div class="max-w-7xl mx-auto px-4 text-center relative z-10">
        <h1 class="text-5xl md:text-6xl font-black text-transparent bg-clip-text bg-gradient-to-r from-brand-accent to-emerald-300 mb-6 drop-shadow-[0_0_10px_rgba(16,185,129,0.3)]" data-aos="fade-down" data-aos-duration="1200">Our Premium Services</h1>
        <p class="text-xl text-gray-400 max-w-2xl mx-auto font-light" data-aos="fade-up" data-aos-delay="400">Precision-tracked scalable routing solutions tailored natively inside Laravel.</p>
    </div>
</div>

<!-- Services Grid -->
<div class="py-24 bg-[#0a0d16] relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-32 relative z-10">
        
        <!-- Service 1 -->
        <div class="flex flex-col md:flex-row items-center gap-16 group">
            <div class="md:w-1/2 overflow-hidden rounded-[2.5rem] bg-brand-card border border-gray-800 shadow-[0_30px_60px_rgba(0,0,0,0.5)] w-full relative p-10 flex items-center justify-center transform group-hover:scale-[1.05] transition-transform duration-[1.5s]" data-aos="fade-right" data-aos-duration="1500">
                <div class="absolute inset-4 border border-gray-700 rounded-[1.5rem] border-dashed opacity-50 animate-pulse"></div>
                <svg viewBox="0 0 512 512" fill="none" class="w-full h-auto text-brand-accent drop-shadow-2xl relative z-10 animate-float">
                    <rect x="80" y="200" width="352" height="250" rx="20" fill="#1E293B" stroke="#10B981" stroke-width="8"/>
                    <rect x="200" y="80" width="112" height="150" rx="10" fill="#1E293B" stroke="#06B6D4" stroke-width="8"/>
                    <path d="M100 280h312M100 360h312" stroke="#10B981" stroke-width="4" stroke-dasharray="10 10"/>
                    <path d="M256 80L256 40C256 10 200 10 150 10C50 10 50 100 50 200L80 200" stroke="#06B6D4" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" class="animate-pulse"/>
                    <circle cx="256" cy="150" r="25" fill="#0B0F19" stroke="#06B6D4" stroke-width="6"/>
                    <circle cx="210" cy="240" r="5" fill="#10B981" class="animate-ping"/>
                </svg>
            </div>
            
            <div class="md:w-1/2" data-aos="fade-left" data-aos-duration="1500" data-aos-delay="200">
                <div class="inline-flex items-center justify-center w-14 h-14 bg-emerald-900 bg-opacity-30 border border-brand-accent text-brand-accent rounded-2xl mb-8 shadow-[0_0_20px_rgba(16,185,129,0.2)] animate-pulse" data-aos="flip-up" data-aos-delay="500">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h2 class="text-4xl font-black mb-6 text-white tracking-tight" data-aos="fade-up" data-aos-delay="600">Encrypted Warehousing</h2>
                <p class="text-lg text-gray-400 mb-10 leading-relaxed font-light" data-aos="fade-up" data-aos-delay="700">Custom database manual migrations ensure your inventory state never lapses. Monitor your pallets with localized precision.</p>
                <div class="space-y-4 mb-10" data-aos="fade-up" data-aos-delay="900">
                    <div class="flex items-center bg-brand-card px-5 py-4 rounded-xl border border-gray-800 font-medium transform hover:scale-105 transition-transform">
                        <svg class="w-6 h-6 text-brand-accent mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg> 
                        <span class="text-white">Strict Role-Based Server Firewalls</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Service 2 -->
        <div class="flex flex-col md:flex-row-reverse items-center gap-16 group">
             <div class="md:w-1/2 overflow-hidden rounded-[2.5rem] bg-brand-card border border-gray-800 shadow-[0_30px_60px_rgba(0,0,0,0.5)] w-full relative p-10 flex items-center justify-center transform group-hover:scale-[1.05] transition-transform duration-[1.5s]" data-aos="fade-left" data-aos-duration="1500" data-aos-offset="200">
                <svg viewBox="0 0 512 512" fill="none" class="w-full h-auto text-brand-glow drop-shadow-2xl relative z-10 animate-float" style="animation-delay: 1s">
                    <circle cx="256" cy="256" r="200" fill="#1E293B" stroke="#06B6D4" stroke-width="8"/>
                    <ellipse cx="256" cy="256" rx="100" ry="200" stroke="#06B6D4" stroke-width="4" stroke-dasharray="10 10"/>
                    <path d="M50 256c0-150 150-250 300-200" fill="none" stroke="#10B981" stroke-width="8" stroke-linecap="round" class="animate-pulse"/>
                     <polygon points="340,40 380,56 360,90" fill="#10B981" class="animate-pulse"/>
                </svg>
            </div>
            
            <div class="md:w-1/2" data-aos="fade-right" data-aos-duration="1500" data-aos-delay="200" data-aos-offset="200">
                 <div class="inline-flex items-center justify-center w-14 h-14 bg-cyan-900 bg-opacity-30 border border-brand-glow text-brand-glow rounded-2xl mb-8 shadow-[0_0_20px_rgba(6,182,212,0.2)] animate-pulse" data-aos="flip-up" data-aos-delay="400">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h2 class="text-4xl font-black mb-6 text-white tracking-tight" data-aos="fade-up" data-aos-delay="600">Worldwide Routing</h2>
                <p class="text-lg text-gray-400 mb-10 leading-relaxed font-light" data-aos="fade-up" data-aos-delay="800">Custom logic mapped directly in the Laravel Backend Controllers seamlessly bridges international customs requirements.</p>
            </div>
        </div>
        
    </div>
</div>
@endsection
