@extends('layouts.app')

@section('content')
<!-- Alpine.js bound layout for animated Modals -->
<div class="bg-brand-bg min-h-screen py-10 relative overflow-hidden" x-data="{ modalOpen: false }">
    <!-- Matrix background grid -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: radial-gradient(circle at center, #3B82F6 2px, transparent 2px); background-size: 80px 80px;"></div>
    
    <!-- Top glowing orb -->
    <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-blue-600 rounded-full mix-blend-screen filter blur-[200px] opacity-[0.08]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 border-b border-gray-800 pb-6" data-aos="fade-down" data-aos-duration="1200">
            <div>
                <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-blue-900 bg-opacity-30 mb-4 border border-blue-500 border-opacity-30 shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                    <span class="text-blue-500 font-bold text-xs tracking-widest uppercase flex items-center">
                        <svg class="w-4 h-4 mr-2 animate-spin-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        Operator / Dispatch
                    </span>
                </div>
                <h1 class="text-4xl font-black text-white tracking-tight">Active <span class="text-blue-500">Manifests</span></h1>
            </div>
            <div class="mt-4 md:mt-0 text-right">
                <p class="text-gray-400 text-sm font-bold uppercase tracking-widest">Shift: Morning</p>
                <div class="flex space-x-3 mt-3">
                    <button @click="modalOpen = true" class="bg-blue-600 hover:bg-white text-white hover:text-blue-600 border border-blue-400 font-black uppercase tracking-widest transition-all shadow-[0_0_15px_rgba(59,130,246,0.5)] transform hover:scale-105 px-5 py-2.5 rounded-xl text-xs flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg> Checkout Load
                    </button>
                    <a href="{{ route('logout') }}" class="bg-gray-800 hover:bg-gray-700 text-gray-300 px-4 py-2 rounded-xl text-xs font-bold transition-colors shadow-[0_0_15px_rgba(31,41,55,0.4)]">Sign Out</a>
                </div>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-8 bg-blue-900 bg-opacity-20 border border-blue-500 text-blue-500 px-6 py-4 rounded-xl flex items-center font-bold" data-aos="zoom-in">
             <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
             {{ session('success') }}
        </div>
        @endif

        <!-- Dispatch Interface (Dynamic CRUD) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Delivery Queue Tracker -->
            <div class="lg:col-span-2 bg-[#0E1524] rounded-[2.5rem] border border-gray-800 shadow-[0_30px_60px_rgba(0,0,0,0.6)] p-8 relative overflow-hidden group" data-aos="fade-left" data-aos-duration="1200">
                <div class="flex justify-between items-center mb-6">
                     <h3 class="text-white font-black text-xl flex items-center">Live Fleet Allocations</h3>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-800">
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4 pl-2">Sync ID</th>
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4">Weight</th>
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4">Status</th>
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse(($shipments ?? []) as $s)
                            <tr class="border-b border-gray-800 hover:bg-gray-800 transition-colors cursor-pointer group/row" data-aos="fade-in">
                                <td class="py-5 pl-2 font-mono text-white group-hover/row:text-blue-500 font-bold">{{ $s->tracking_code ?? 'ERR' }}</td>
                                <td class="py-5 text-gray-300 font-mono">{{ $s->weight ?? 0 }} kg</td>
                                <td class="py-5"><span class="bg-blue-900 bg-opacity-30 text-blue-500 px-3 py-1 rounded-full text-[10px] font-bold border border-blue-500 border-opacity-50 tracking-wider uppercase">{{ $s->current_status ?? 'UNKNOWN' }}</span></td>
                                <td class="py-5 text-right flex items-center justify-end space-x-2">
                                     <form action="/shipment/{{ $s->id ?? 0 }}" method="POST" onsubmit="return confirm('Clear Manifest Check?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-gray-800 hover:bg-blue-600 border border-gray-700 text-gray-400 hover:text-white rounded-lg p-2 transition-all">Clear</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center py-10 text-gray-500 font-bold">ALL DROPS COMPLETE.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Scanner Pane -->
            <div class="bg-brand-card rounded-[2.5rem] border border-gray-800 shadow-2xl p-8 flex flex-col items-center justify-center relative overflow-hidden group" data-aos="zoom-in" data-aos-duration="1200" data-aos-delay="300">
                <div class="absolute top-0 left-0 w-full h-1 bg-violet-500 opacity-50 shadow-[0_0_15px_rgba(139,92,246,1)] animate-pulse" style="animation: scan 2s linear infinite;"></div>
                <style>@keyframes scan { 0% { top: 10%; } 50% { top: 90%; } 100% { top: 10%; } }</style>
                <div class="w-32 h-32 border-4 border-dashed border-gray-600 rounded-2xl flex items-center justify-center mb-6 relative group-hover:border-blue-500 transition-colors duration-500">
                    <svg class="w-12 h-12 text-gray-500 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                </div>
                <h3 class="text-white font-black text-xl mb-2 text-center">Barcode Sync Ready</h3>
                <p class="text-gray-400 text-sm text-center mb-8">Secure Hardware Scan Active.</p>
                <button @click="modalOpen = true" class="w-full bg-gray-800 hover:bg-white hover:text-black border border-gray-700 text-gray-300 rounded-xl py-3 font-bold transition-all btn-hover shadow-lg">Manual Connect</button>
            </div>
        </div>
    </div>

    <!-- BRILLIANT ADD/REMOVE ANIMATED MODAL FOR STAFF (ALPINE JS) -->
    <div x-show="modalOpen" class="fixed inset-0 z-[200] flex items-center justify-center pointer-events-none" style="display: none;">
        <div x-show="modalOpen" 
             x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 backdrop-blur-none" x-transition:enter-end="opacity-100 backdrop-blur-xl" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 backdrop-blur-xl" x-transition:leave-end="opacity-0 backdrop-blur-none"
             class="absolute inset-0 bg-black bg-opacity-80 pointer-events-auto" @click="modalOpen = false"></div>

        <div x-show="modalOpen"
             x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 translate-y-24 scale-90 rotate-2" x-transition:enter-end="opacity-100 translate-y-0 scale-100 rotate-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
             class="relative bg-brand-card w-full max-w-lg rounded-[2.5rem] shadow-[0_0_100px_rgba(59,130,246,0.5)] p-10 border-2 border-blue-500 pointer-events-auto overflow-hidden">
             
             <div class="absolute -top-32 -left-32 w-64 h-64 bg-blue-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20 animate-pulse"></div>

             <div class="flex justify-between items-center mb-8 relative z-10">
                 <h2 class="text-3xl font-black text-white tracking-tight">Checkout Shift DB</h2>
                 <button @click="modalOpen = false" class="w-10 h-10 bg-gray-800 rounded-full flex items-center text-gray-400 hover:bg-white hover:text-black justify-center transition-all transform hover:rotate-90">X</button>
             </div>

             <form action="/shipment/add" method="POST" class="space-y-6 relative z-10">
                 @csrf
                 <div>
                     <label class="block text-blue-500 text-xs font-black tracking-widest uppercase mb-2">Target ID</label>
                     <input type="text" name="tracking_code" placeholder="TRK-{{ rand(5000,9999) }}" class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white font-mono focus:border-blue-500 outline-none transition-colors" required>
                 </div>
                 <div>
                     <label class="block text-blue-500 text-xs font-black tracking-widest uppercase mb-2">Weight Scale</label>
                     <input type="number" step="0.1" name="weight" placeholder="12.5" class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white focus:border-blue-500 outline-none transition-colors" required>
                 </div>
                 
                 <!-- Hidden input mapping the physical branch/destination standard -->
                 <input type="hidden" name="destination" value="System Dispatch Node (Staff Checkpoint)">

                 <button type="submit" class="w-full mt-4 bg-blue-600 text-white font-black uppercase tracking-widest py-4 rounded-xl shadow-[0_0_20px_rgba(59,130,246,0.6)] hover:bg-white hover:text-blue-600 transition-colors duration-300">Sync to DB Array</button>
             </form>
        </div>
    </div>
</div>
@endsection
