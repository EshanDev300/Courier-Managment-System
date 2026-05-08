@extends('layouts.app')

@section('content')
<div class="bg-brand-bg min-h-[90vh] py-10 relative overflow-hidden" x-data="{ modalOpen: false, modalDeleteOpen: false, deleteId: null }">
    <!-- Matrix background grid -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: linear-gradient(#06B6D4 1px, transparent 1px), linear-gradient(90deg, #06B6D4 1px, transparent 1px); background-size: 60px 60px;"></div>
    
    <!-- Top glowing orb -->
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-brand-glow rounded-full mix-blend-screen filter blur-[200px] opacity-[0.15]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 border-b border-gray-800 pb-6" data-aos="fade-down" data-aos-duration="1200">
            <div>
                <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-cyan-900 bg-opacity-30 mb-4 border border-brand-glow border-opacity-30">
                    <span class="text-brand-glow font-bold text-xs tracking-widest uppercase flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Hub Manager View
                    </span>
                </div>
                <h1 class="text-4xl font-black text-white tracking-tight">Regional <span class="text-brand-glow">Logistics</span></h1>
            </div>
            <div class="mt-4 md:mt-0 text-right flex flex-col items-end">
                <div class="flex items-center space-x-3 mt-3">
                    <button @click="modalOpen = true" class="bg-brand-glow hover:bg-white hover:text-black border border-brand-glow text-brand-bg px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-[0_0_15px_rgba(6,182,212,0.6)] btn-hover animate-pulse flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                        Add Entry
                    </button>
                    <a href="{{ route('logout') }}" class="bg-gray-800 hover:bg-violet-600 border border-gray-700 hover:border-violet-500 text-gray-300 px-4 py-2.5 rounded-xl text-xs font-bold transition-colors">Terminate Session</a>
                </div>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-8 bg-brand-accent bg-opacity-20 border border-brand-accent text-brand-accent px-6 py-4 rounded-xl flex items-center font-bold" data-aos="zoom-in">
             <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
             {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-20">
            <!-- Global SQL Tracker Overview -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-brand-card p-6 rounded-[2rem] border border-gray-800 shadow-xl" data-aos="fade-right" data-aos-delay="100">
                    <h3 class="text-gray-500 text-xs font-bold tracking-widest uppercase mb-1">Total Manifests</h3>
                    <div class="flex items-end justify-between">
                         <p class="text-5xl font-black text-white">{{ count($shipments) }}</p>
                         <p class="text-brand-glow text-sm font-bold flex items-center pb-2"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg> SQL Sync</p>
                    </div>
                </div>
            </div>

             <!-- Open Shipments Table connected strictly to SQL -->
            <div class="lg:col-span-2 bg-[#0E1524] rounded-[2.5rem] border border-gray-800 shadow-[0_30px_60px_rgba(0,0,0,0.6)] p-8 relative overflow-hidden group" data-aos="fade-left" data-aos-duration="1200" data-aos-delay="200">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-brand-glow to-blue-600 scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-1000"></div>
                
                <div class="flex justify-between items-center mb-6">
                     <h3 class="text-white font-black text-xl flex items-center"><span class="w-3 h-3 bg-brand-glow rounded-full mr-3 animate-ping"></span> Live Database Routes</h3>
                     <span class="text-gray-500 font-mono text-xs">{{ date('Y-m-d H:i:s') }}</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-800">
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4 pl-2">ID</th>
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4">Weight (KG)</th>
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4">State</th>
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse($shipments as $s)
                            <tr class="border-b border-gray-800 hover:bg-gray-800 transition-colors cursor-pointer group/row" data-aos="fade-in" data-aos-delay="{{ $loop->index * 100 }}">
                                <td class="py-5 pl-2 font-mono text-white group-hover/row:text-brand-glow font-bold"><span class="text-brand-glow mr-1 opacity-50">#</span>{{ $s->tracking_code }}</td>
                                <td class="py-5 text-gray-300 font-mono">{{ $s->weight }}</td>
                                <td class="py-5"><span class="bg-cyan-900 bg-opacity-30 text-brand-glow px-3 py-1 rounded-full text-[10px] font-bold border border-brand-glow border-opacity-50 tracking-wider uppercase">{{ $s->current_status }}</span></td>
                                <td class="py-5 text-right flex items-center justify-end space-x-2">
                                    <form action="/shipment/{{ $s->id }}" method="POST" onsubmit="return confirm('Execute permanent DB Deletion?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-gray-800 hover:bg-violet-600 border border-gray-700 text-gray-400 hover:text-white rounded-lg p-2 transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-10 text-gray-500 font-bold">SQL DATABASE EMPTY. NO ROUTES FOUND.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- BRILLIANT ADD/REMOVE ANIMATED MODAL (PURE ALPINE JS / TAILWIND CSS) -->
    <div x-show="modalOpen" class="fixed inset-0 z-[200] flex items-center justify-center pointer-events-none" style="display: none;">
        <!-- Backdrop -->
        <div x-show="modalOpen" 
             x-transition:enter="transition ease-out duration-500"
             x-transition:enter-start="opacity-0 backdrop-blur-none"
             x-transition:enter-end="opacity-100 backdrop-blur-xl"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 backdrop-blur-xl"
             x-transition:leave-end="opacity-0 backdrop-blur-none"
             class="absolute inset-0 bg-black bg-opacity-70 pointer-events-auto"
             @click="modalOpen = false"></div>

        <!-- Modal Content -->
        <div x-show="modalOpen"
             x-transition:enter="transition ease-out duration-700"
             x-transition:enter-start="opacity-0 translate-y-24 scale-90 rotate-2"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100 rotate-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative bg-brand-card w-full max-w-lg rounded-[2.5rem] shadow-[0_0_100px_rgba(6,182,212,0.6)] p-10 border-2 border-brand-glow pointer-events-auto overflow-hidden">
             
             <div class="absolute -top-32 -left-32 w-64 h-64 bg-brand-glow rounded-full mix-blend-screen filter blur-[100px] opacity-30 animate-pulse"></div>

             <div class="flex justify-between items-center mb-8 relative z-10">
                 <h2 class="text-3xl font-black text-white tracking-tight">Sync New Route</h2>
                 <button @click="modalOpen = false" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center text-gray-400 hover:bg-red-500 hover:text-white transition-all transform hover:rotate-90">
                     <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                 </button>
             </div>

             <form action="/shipment/add" method="POST" class="space-y-6 relative z-10">
                 @csrf
                 <div>
                     <label class="block text-brand-glow text-xs font-black tracking-widest uppercase mb-2">Unique Tracker ID</label>
                     <input type="text" name="tracking_code" placeholder="TRK-{{ rand(1000,9999) }}" class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white font-mono focus:border-brand-glow outline-none transition-colors" required>
                 </div>
                 
                 <div>
                     <label class="block text-brand-glow text-xs font-black tracking-widest uppercase mb-2">Drop Destination</label>
                     <input type="text" name="destination" placeholder="London, EU Sector" class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white font-medium focus:border-brand-glow outline-none transition-colors" required>
                 </div>

                 <div>
                     <label class="block text-brand-glow text-xs font-black tracking-widest uppercase mb-2">Weight (KG)</label>
                     <input type="number" step="0.1" name="weight" placeholder="12.5" class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white font-mono focus:border-brand-glow outline-none transition-colors" required>
                 </div>

                 <button type="submit" class="w-full mt-4 bg-brand-glow text-brand-bg font-black uppercase tracking-widest py-4 rounded-xl shadow-[0_0_20px_rgba(6,182,212,0.6)] hover:bg-white hover:text-brand-bg transition-colors duration-300">Push to SQL Engine</button>
             </form>
        </div>
    </div>
</div>

@endsection
