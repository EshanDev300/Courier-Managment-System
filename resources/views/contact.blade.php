@extends('layouts.app')

@section('content')
<div class="bg-[#090c13] py-24 min-h-[85vh] flex items-center relative border-b border-gray-800 overflow-hidden">
    <div class="absolute inset-x-0 w-full h-[1px] bg-gradient-to-r from-transparent via-brand-accent to-transparent bottom-0 opacity-30" data-aos="fade-in" data-aos-duration="2000"></div>

    <!-- Background Matrix glow -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-brand-glow rounded-full mix-blend-screen filter blur-[200px] opacity-[0.05] animate-pulse-glow"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full z-10 relative">
        <div class="text-center mb-20">
            <h1 class="text-5xl md:text-6xl font-black text-white mb-6 tracking-tight" data-aos="zoom-out-down" data-aos-duration="1500">Initialize Transmission</h1>
            <p class="text-xl text-gray-400 font-light" data-aos="fade-up" data-aos-delay="400">Ping our highly-secured manual database dispatch network.</p>
        </div>

        <div class="flex flex-col lg:flex-row gap-16 justify-center">
            
            <!-- Floating Contact Form -->
            <div class="lg:w-1/2 w-full shadow-[0_30px_60px_rgba(0,0,0,0.6)] rounded-[2.5rem] bg-brand-card p-2 relative group overflow-hidden border border-gray-800" data-aos="fade-right" data-aos-duration="1200" data-aos-delay="200">
                <!-- Magic Border Glow -->
                <div class="absolute -inset-1 bg-gradient-to-r from-brand-accent via-brand-glow to-blue-600 rounded-[2.5rem] blur opacity-20 group-hover:opacity-40 transition duration-1000 group-hover:duration-200 animate-pulse"></div>
                
                <div class="bg-brand-bg rounded-[2rem] p-10 relative h-full">
                    <form action="/track" method="POST" class="space-y-8">
                        @csrf
                        <div class="grid grid-cols-2 gap-8">
                            <div class="relative group/input" data-aos="fade-in" data-aos-delay="400">
                                <input type="text" id="fname" class="peer w-full px-0 py-3 border-b-2 border-gray-700 bg-transparent text-white placeholder-transparent focus:outline-none focus:border-brand-accent transition-colors font-medium text-lg" placeholder="First Name">
                                <label for="fname" class="absolute left-0 -top-3.5 text-brand-accent text-sm transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-500 peer-placeholder-shown:top-3.5 peer-focus:-top-3.5 peer-focus:text-brand-accent peer-focus:text-sm font-bold tracking-wide">FIRST NAME</label>
                            </div>
                            <div class="relative group/input" data-aos="fade-in" data-aos-delay="600">
                                <input type="text" id="lname" class="peer w-full px-0 py-3 border-b-2 border-gray-700 bg-transparent text-white placeholder-transparent focus:outline-none focus:border-brand-glow transition-colors font-medium text-lg" placeholder="Last Name">
                                <label for="lname" class="absolute left-0 -top-3.5 text-brand-glow text-sm transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-500 peer-placeholder-shown:top-3.5 peer-focus:-top-3.5 peer-focus:text-brand-glow peer-focus:text-sm font-bold tracking-wide">LAST NAME</label>
                            </div>
                        </div>

                        <div class="relative group/input" data-aos="fade-in" data-aos-delay="800">
                            <input type="email" id="email" class="peer w-full px-0 py-3 border-b-2 border-gray-700 bg-transparent text-white placeholder-transparent focus:outline-none focus:border-blue-500 transition-colors font-medium text-lg" placeholder="Email Address">
                            <label for="email" class="absolute left-0 -top-3.5 text-blue-500 text-sm transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-500 peer-placeholder-shown:top-3.5 peer-focus:-top-3.5 peer-focus:text-blue-500 peer-focus:text-sm font-bold tracking-wide">SECURE EMAIL</label>
                        </div>
                        
                        <div class="relative pt-6 group/input" data-aos="fade-in" data-aos-delay="1000">
                            <textarea id="msg" rows="3" class="peer w-full px-0 py-3 border-b-2 border-gray-700 bg-transparent text-white placeholder-transparent focus:outline-none focus:border-gray-300 transition-colors resize-none font-medium text-lg" placeholder="Message"></textarea>
                            <label for="msg" class="absolute left-0 -top-2 text-gray-300 text-sm transition-all peer-placeholder-shown:text-base peer-placeholder-shown:text-gray-500 peer-placeholder-shown:top-6 peer-focus:-top-2 peer-focus:text-gray-300 peer-focus:text-sm font-bold tracking-wide">TRANSMISSION LOG</label>
                        </div>

                        <button type="button" class="w-full bg-transparent border-2 border-brand-accent text-brand-accent hover:bg-brand-accent hover:text-brand-bg font-black tracking-widest py-5 rounded-2xl transition-all duration-300 relative overflow-hidden btn-hover flex items-center justify-center shadow-[0_0_15px_rgba(16,185,129,0.3)] animate-pulse" data-aos="zoom-in" data-aos-delay="1200">
                            <span>EXECUTE TRANSMIT</span>
                            <svg class="w-5 h-5 ml-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Visual Graphic / Info -->
             <div class="lg:w-1/3 w-full flex flex-col justify-center" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="400">
                <div class="relative overflow-hidden group">
                    <h3 class="text-3xl font-black text-white mb-10 border-l-4 border-brand-glow pl-6 tracking-tight" data-aos="fade-left" data-aos-delay="600">System Access</h3>
                    
                    <div class="space-y-8">
                        <!-- Direct Line -->
                        <div class="flex items-center space-x-6 p-4 rounded-2xl hover:bg-gray-800 hover:bg-opacity-50 transition-colors border border-transparent hover:border-gray-800" data-aos="slide-left" data-aos-delay="800">
                            <div class="w-14 h-14 bg-brand-bg border border-brand-accent rounded-2xl flex items-center justify-center text-brand-accent shadow-[0_0_15px_rgba(16,185,129,0.2)] animate-spin-slow">
                                <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mb-1">Emergency Ping</p>
                                <p class="text-xl font-medium text-white tracking-wide">1-800-SYSTEM</p>
                            </div>
                        </div>

                         <!-- Network Mail -->
                         <div class="flex items-center space-x-6 p-4 rounded-2xl hover:bg-gray-800 hover:bg-opacity-50 transition-colors border border-transparent hover:border-gray-800" data-aos="slide-left" data-aos-delay="1000">
                            <div class="w-14 h-14 bg-brand-bg border border-brand-glow rounded-2xl flex items-center justify-center text-brand-glow shadow-[0_0_15px_rgba(6,182,212,0.2)] animate-spin-slow" style="animation-direction: reverse;">
                                <svg class="w-6 h-6 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mb-1">Encrypted Mail</p>
                                <p class="text-xl font-medium text-white tracking-wide">ping@courier.dev</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
