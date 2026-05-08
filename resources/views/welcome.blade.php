@extends('layouts.app')

@section('content')
<div class="bg-brand-bg relative min-h-[90vh] flex items-center justify-center overflow-hidden">
    
    <!-- Immersive Animated Background -->
    <div class="absolute inset-x-0 w-full h-[1px] bg-gradient-to-r from-transparent via-brand-accent to-transparent top-0 opacity-30" data-aos="fade-in" data-aos-duration="2000"></div>
    <div class="absolute inset-0 opacity-[0.02] pointer-events-none" style="background-image: radial-gradient(#10B981 1px, transparent 1px); background-size: 50px 50px;"></div>

    <!-- Glowing Grid Nodes -->
    <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-brand-glow rounded-full mix-blend-screen filter blur-[200px] opacity-[0.1] animate-pulse-glow"></div>
    <div class="absolute bottom-1/4 right-1/4 w-[400px] h-[400px] bg-brand-accent rounded-full mix-blend-screen filter blur-[200px] opacity-[0.08] animate-pulse-fast"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full flex flex-col items-center">
        
        <!-- Interactive Header Segment -->
        <div class="text-center mb-16 pt-12" data-aos="fade-down" data-aos-duration="1500">
            <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-emerald-900 bg-opacity-30 mb-8 mt-12 border border-brand-accent border-opacity-30 shadow-[0_0_15px_rgba(16,185,129,0.3)] animate-bounce-slow">
                <span class="w-2 h-2 rounded-full bg-brand-accent mr-3 animate-ping"></span>
                <span class="text-brand-accent font-bold text-xs tracking-widest uppercase">System Operational</span>
            </div>
            <h1 class="text-5xl md:text-7xl font-black text-white mb-6 tracking-tight leading-tight">
                Global <span class="text-brand-accent">Logistics</span><br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-glow to-blue-500">Node Tracker</span>
            </h1>
            <p class="text-xl text-gray-400 font-medium max-w-2xl mx-auto tracking-wide" data-aos="fade-up" data-aos-delay="200">
                Input your highly-secured tracker identification key to parse live network movement across global dispatch nodes.
            </p>
        </div>

        <!-- SRS Aligned Tracking Interface -->
        <div class="w-full max-w-3xl" data-aos="zoom-in" data-aos-delay="400" data-aos-duration="1200">
            <div class="bg-brand-card rounded-[2.5rem] border border-gray-800 p-8 md:p-12 shadow-[0_30px_60px_rgba(0,0,0,0.5)] relative overflow-hidden group">
                
                <!-- Inner sweep gradient -->
                <div class="absolute inset-0 bg-gradient-to-tr from-brand-accent to-brand-glow opacity-0 group-hover:opacity-5 transition-opacity duration-1000"></div>

                <form action="/track" method="POST" class="relative z-10">
                    @csrf
                    <div class="flex flex-col md:flex-row gap-4">
                        <div class="flex-grow relative">
                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-brand-glow">
                                <svg class="w-8 h-8 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </span>
                            <input type="text" name="tracking_code" placeholder="ENTER TRK- ID..." 
                                   class="w-full bg-[#0a0f18] text-white font-mono text-xl tracking-widest border-2 border-gray-700 rounded-2xl py-6 pl-20 pr-6 focus:outline-none focus:border-brand-glow focus:shadow-[0_0_20px_rgba(6,182,212,0.3)] transition-all uppercase placeholder-gray-600" required>
                        </div>
                        <button type="submit" class="bg-brand-glow hover:bg-white text-brand-bg hover:text-black font-black uppercase tracking-widest px-12 py-6 rounded-2xl transition-all duration-300 btn-hover shadow-[0_0_20px_rgba(6,182,212,0.4)] flex items-center justify-center whitespace-nowrap">
                            Ping Server
                        </button>
                    </div>
                </form>

                <!-- Response UI -->
                @if(session('status'))
                    <div class="mt-8 pt-8 border-t border-gray-800" data-aos="fade-in">
                        @if(session('shipment'))
                            @php $shipment = session('shipment'); @endphp
                            <div class="bg-emerald-900 bg-opacity-20 border border-brand-accent rounded-2xl p-6 flex flex-col md:flex-row justify-between items-center text-left">
                                <div>
                                    <p class="text-brand-accent text-xs font-black tracking-widest uppercase mb-1">Status Returned</p>
                                    <h3 class="text-white text-3xl font-black font-mono tracking-widest">{{ $shipment->tracking_code }}</h3>
                                    <div class="flex space-x-4 mt-3 text-sm font-bold">
                                        <span class="text-gray-400">Weight: <span class="text-white">{{ $shipment->weight }} kg</span></span>
                                        <span class="text-gray-400">Current Phase: <span class="text-brand-glow">{{ $shipment->current_status }}</span></span>
                                    </div>
                                </div>
                                <div class="mt-6 md:mt-0 w-16 h-16 bg-brand-accent rounded-full flex items-center justify-center text-brand-bg shadow-[0_0_20px_rgba(16,185,129,0.5)]">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </div>
                        @else
                            <div class="bg-red-900 bg-opacity-20 border border-red-500 rounded-2xl p-6 flex items-center text-left">
                                <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center text-white shrink-0 shadow-[0_0_15px_rgba(239,68,68,0.5)] mr-4">
                                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </div>
                                <div>
                                    <p class="text-red-500 text-xs font-black tracking-widest uppercase mb-1">Warning: 404</p>
                                    <p class="text-gray-300 font-bold">{{ session('status') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>

            <div class="mt-8 flex justify-center space-x-6">
                <!-- Data Nodes replaced with Security Badges aligned with SRS -->
                <div class="flex items-center text-gray-400 text-sm font-bold bg-[#0a0f18] px-4 py-2 border border-gray-800 rounded-lg shadow-lg group hover:border-brand-accent transition-colors" data-aos="fade-up" data-aos-delay="600">
                    <svg class="w-5 h-5 mr-3 text-brand-accent group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    AES Encrypted Hub
                </div>
                <div class="flex items-center text-gray-400 text-sm font-bold bg-[#0a0f18] px-4 py-2 border border-gray-800 rounded-lg shadow-lg group hover:border-blue-500 transition-colors" data-aos="fade-up" data-aos-delay="700">
                    <svg class="w-5 h-5 mr-3 text-blue-500 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    Live SQL Sync
                </div>
            </div>
        </div>
    </div>
</div>

<!-- NEW SECTION: Network Operations Extension -->
<div class="bg-[#05080f] py-32 relative border-t border-gray-800 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="text-center mb-20" data-aos="fade-down">
            <h2 class="text-4xl md:text-5xl font-black text-white mb-4 tracking-tight">Active Node <span class="text-blue-500">Architecture</span></h2>
            <p class="text-gray-400 font-bold tracking-widest uppercase text-sm">How your secure transmission is physically routed</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
            <!-- Connecting Line -->
            <div class="hidden md:block absolute top-1/2 left-[10%] right-[10%] h-0.5 bg-gray-800 -translate-y-1/2 z-0">
                <div class="h-full bg-blue-500 animate-pulse" style="width: 100%;"></div>
            </div>

            <!-- Pipeline Step 1 -->
            <div class="bg-brand-card rounded-3xl p-10 border border-gray-800 relative z-10 text-center group hover:-translate-y-4 transition-transform duration-500 shadow-[0_15px_30px_rgba(0,0,0,0.5)]" data-aos="fade-right" data-aos-delay="100">
                <div class="w-20 h-20 mx-auto bg-[#0a0f18] rounded-2xl border-2 border-brand-accent flex items-center justify-center text-brand-accent mb-6 shadow-[0_0_20px_rgba(16,185,129,0.3)] group-hover:scale-110 transition-transform">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <h3 class="text-white text-xl font-black mb-3">1. SQL Intake</h3>
                <p class="text-gray-400 text-sm font-medium">Parcels are securely checked into the system via authenticated dispatch terminals.</p>
            </div>

            <!-- Pipeline Step 2 -->
             <div class="bg-brand-card rounded-3xl p-10 border border-gray-800 relative z-10 text-center group hover:-translate-y-4 transition-transform duration-500 shadow-[0_15px_30px_rgba(0,0,0,0.5)]" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 mx-auto bg-[#0a0f18] rounded-2xl border-2 border-blue-500 flex items-center justify-center text-blue-500 mb-6 shadow-[0_0_20px_rgba(59,130,246,0.3)] animate-pulse">
                    <svg class="w-10 h-10 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
                <h3 class="text-white text-xl font-black mb-3">2. Hub Transfer</h3>
                <p class="text-gray-400 text-sm font-medium">Automatic cost calculation applies weights before regional managers authorize the global route.</p>
            </div>

            <!-- Pipeline Step 3 -->
             <div class="bg-brand-card rounded-3xl p-10 border border-gray-800 relative z-10 text-center group hover:-translate-y-4 transition-transform duration-500 shadow-[0_15px_30px_rgba(0,0,0,0.5)]" data-aos="fade-left" data-aos-delay="300">
                <div class="w-20 h-20 mx-auto bg-[#0a0f18] rounded-2xl border-2 border-brand-glow flex items-center justify-center text-brand-glow mb-6 shadow-[0_0_20px_rgba(6,182,212,0.3)] group-hover:rotate-12 transition-transform">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                </div>
                <h3 class="text-white text-xl font-black mb-3">3. Final Delivery</h3>
                <p class="text-gray-400 text-sm font-medium">Secure local nodes execute the final-mile manifest pushing updates natively to the client.</p>
            </div>
        </div>

    </div>
</div>
@endsection
