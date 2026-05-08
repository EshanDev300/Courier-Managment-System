@extends('layouts.app')

@section('content')
<div class="bg-brand-bg min-h-[90vh] py-10 relative overflow-hidden" x-data="{ modalOpen: false, modalShipmentOpen: false }">
    <!-- Matrix background grid -->
    <div class="absolute inset-0 opacity-[0.03] pointer-events-none" style="background-image: linear-gradient(#8B5CF6 1px, transparent 1px), linear-gradient(90deg, #8B5CF6 1px, transparent 1px); background-size: 60px 60px;"></div>
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-violet-600 rounded-full mix-blend-screen filter blur-[200px] opacity-[0.05] animate-pulse"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-end mb-12 border-b border-gray-800 pb-6" data-aos="fade-down" data-aos-duration="1200">
            <div>
                <div class="inline-flex items-center px-4 py-1.5 rounded-full bg-violet-900 bg-opacity-30 mb-4 border border-violet-500 border-opacity-30 animate-pulse">
                    <span class="w-2.5 h-2.5 rounded-full bg-violet-400 mr-2 shadow-[0_0_10px_rgba(139,92,246,0.8)]"></span>
                    <span class="text-violet-400 font-bold text-xs tracking-widest uppercase">Admin Override</span>
                </div>
                <h1 class="text-4xl font-black text-white tracking-tight">System Control <span class="text-violet-500">Node</span></h1>
            </div>
            <div class="mt-4 md:mt-0 text-right">
                <p class="text-gray-500 text-sm font-bold uppercase tracking-widest" id="clock">12:44:00 GMT</p>
                <div class="flex space-x-3 mt-3">
                    <button @click="modalOpen = true" class="bg-violet-600 hover:bg-white hover:text-violet-600 border border-violet-500 text-white px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-[0_0_15px_rgba(139,92,246,0.6)] btn-hover animate-pulse flex items-center">
                         + Register Staff
                    </button>
                    <button @click="modalShipmentOpen = true" class="bg-gray-800 hover:bg-white hover:text-black border border-gray-700 text-gray-300 px-5 py-2.5 rounded-xl text-xs font-black uppercase tracking-widest transition-all shadow-lg flex items-center">
                         + Sync Shipment
                    </button>
                    <a href="{{ route('logout') }}" class="bg-gray-700 hover:bg-violet-600 text-white px-4 py-2.5 rounded-xl text-xs font-bold transition-colors">Sign Out</a>
                </div>
            </div>
        </div>

        @if(session('success'))
        <div class="mb-8 bg-violet-900 bg-opacity-20 border border-violet-500 text-violet-400 px-6 py-4 rounded-xl flex items-center font-bold" data-aos="zoom-in">
             <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
             {{ session('success') }}
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
            <!-- Global KPIs -->
            <div class="bg-brand-card p-6 rounded-3xl border border-gray-800 shadow-xl group hover:-translate-y-2 transition-transform duration-500" data-aos="flip-up" data-aos-delay="100">
                <h3 class="text-gray-500 text-xs font-bold tracking-widest uppercase mb-1">Total Branches</h3>
                <p class="text-3xl font-black text-white group-hover:text-violet-500 transition-colors">{{ count($branches ?? []) }} Nodes</p>
            </div>
            <div class="bg-brand-card p-6 rounded-3xl border border-gray-800 shadow-xl group hover:-translate-y-2 transition-transform duration-500" data-aos="flip-up" data-aos-delay="200">
                <h3 class="text-gray-500 text-xs font-bold tracking-widest uppercase mb-1">Total System Users</h3>
                <p class="text-3xl font-black text-white group-hover:text-violet-500 transition-colors">{{ count($users ?? []) }}</p>
            </div>
            <div class="bg-brand-card p-6 rounded-3xl border border-gray-800 shadow-xl group hover:-translate-y-2 transition-transform duration-500" data-aos="flip-up" data-aos-delay="300">
                <h3 class="text-gray-500 text-xs font-bold tracking-widest uppercase mb-1">Active Shipments</h3>
                <p class="text-3xl font-black text-white group-hover:text-violet-500 transition-colors">{{ count($shipments ?? []) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-start">
            <!-- SQL Active User Table -->
            <div class="bg-[#0E1524] rounded-[2.5rem] border border-gray-800 shadow-2xl p-8 relative overflow-hidden group" data-aos="fade-right" data-aos-duration="1200">
                <div class="flex justify-between items-center mb-6">
                     <h3 class="text-white font-black text-xl flex items-center"><span class="w-3 h-3 bg-violet-500 rounded-full mr-3 animate-ping"></span> Global Identities</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-800">
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4 pl-2">System Email</th>
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4 text-right">Delete Authority</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse(($users ?? []) as $u)
                            <tr class="border-b border-gray-800 hover:bg-gray-800 transition-colors cursor-pointer group/row">
                                <td class="py-5 pl-2 font-mono text-white group-hover/row:text-violet-500 font-bold">{{ $u->email ?? 'N/A' }}</td>
                                <td class="py-5 text-right flex items-center justify-end">
                                    <form action="/admin/user/{{ $u->id ?? 0 }}" method="POST" onsubmit="return confirm('Wipe user?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-gray-800 hover:bg-violet-600 border border-gray-700 text-gray-400 hover:text-white rounded-lg p-2 transition-all">Remove Node</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="text-center py-10 text-gray-500 font-bold">SQL EMPTY.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Active Logistics Pipeline -->
            <div class="bg-[#0E1524] rounded-[2.5rem] border border-gray-800 shadow-2xl p-8 relative overflow-hidden group" data-aos="fade-left" data-aos-duration="1200">
                <div class="flex justify-between items-center mb-6">
                     <h3 class="text-white font-black text-xl flex items-center"><span class="w-3 h-3 bg-violet-500 rounded-full mr-3 animate-pulse"></span> Active Pipeline</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-800">
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4 pl-2">Tracker ID</th>
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4">Weight</th>
                                <th class="text-gray-500 font-bold text-[10px] uppercase tracking-widest pb-4 text-right">Admin Clear</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse(($shipments ?? []) as $s)
                            <tr class="border-b border-gray-800 hover:bg-gray-800 transition-colors cursor-pointer group/row">
                                <td class="py-5 pl-2 font-mono text-white group-hover/row:text-violet-500 font-bold">{{ $s->tracking_code ?? 'ERR' }}</td>
                                <td class="py-5 text-gray-300 font-mono">{{ $s->weight ?? 0 }} kg</td>
                                <td class="py-5 text-right flex items-center justify-end">
                                    <form action="/shipment/{{ $s->id ?? 0 }}" method="POST" onsubmit="return confirm('Delete shipment entry?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-gray-800 hover:bg-violet-600 border border-gray-700 text-gray-400 hover:text-white rounded-lg p-2 transition-all">Terminate Load</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-10 text-gray-500 font-bold">NO ACTIVE LOADS.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- REGISTER STAFF MODAL -->
    <div x-show="modalOpen" class="fixed inset-0 z-[200] flex items-center justify-center pointer-events-none" style="display: none;">
        <div class="absolute inset-0 bg-black bg-opacity-80 pointer-events-auto" @click="modalOpen = false"></div>
        <div class="relative bg-brand-card w-full max-w-lg rounded-[2.5rem] shadow-[0_0_100px_rgba(139,92,246,0.4)] p-10 border-2 border-violet-500 pointer-events-auto overflow-hidden">
             <!-- Modal background glow -->
             <div class="absolute -top-32 -left-32 w-64 h-64 bg-violet-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20"></div>

             <div class="flex justify-between items-center mb-8 relative z-10">
                 <h2 class="text-3xl font-black text-white tracking-tight">Register Node</h2>
                 <button @click="modalOpen = false" class="w-10 h-10 bg-gray-800 rounded-full flex items-center text-gray-400 hover:text-white justify-center transition-all transform hover:rotate-90">X</button>
             </div>
             <form action="/admin/user/add" method="POST" class="space-y-6 relative z-10">
                 @csrf
                 <div>
                     <label class="block text-violet-400 text-xs font-black tracking-widest uppercase mb-2">Auth Email</label>
                     <input type="email" name="email" class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white font-mono focus:border-violet-500 outline-none transition-colors" required>
                 </div>
                 <div>
                     <label class="block text-violet-400 text-xs font-black tracking-widest uppercase mb-2">Permissions</label>
                     <select name="role" class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white focus:border-violet-500 transition-colors outline-none font-bold">
                         <option value="staff">Staff</option>
                         <option value="manager">Manager</option>
                     </select>
                 </div>
                 <button type="submit" class="w-full mt-4 bg-violet-600 text-white font-black uppercase tracking-widest py-4 rounded-xl shadow-lg hover:bg-white hover:text-violet-600 transition-colors">Grant Access</button>
             </form>
        </div>
    </div>

    <!-- SYNC SHIPMENT MODAL -->
    <div x-show="modalShipmentOpen" class="fixed inset-0 z-[200] flex items-center justify-center pointer-events-none" style="display: none;">
        <div class="absolute inset-0 bg-black bg-opacity-80 pointer-events-auto" @click="modalShipmentOpen = false"></div>
        <div class="relative bg-brand-card w-full max-w-lg rounded-[2.5rem] shadow-[0_0_100px_rgba(139,92,246,0.4)] p-10 border-2 border-violet-500 pointer-events-auto overflow-hidden">
             <!-- Modal background glow -->
             <div class="absolute -top-32 -left-32 w-64 h-64 bg-indigo-600 rounded-full mix-blend-screen filter blur-[100px] opacity-20"></div>

             <div class="flex justify-between items-center mb-8 relative z-10">
                 <h2 class="text-3xl font-black text-white tracking-tight">Sync New Load</h2>
                 <button @click="modalShipmentOpen = false" class="w-10 h-10 bg-gray-800 rounded-full flex items-center text-gray-400 hover:text-white justify-center transition-all transform hover:rotate-90">X</button>
             </div>
             <form action="/shipment/add" method="POST" class="space-y-6 relative z-10">
                 @csrf
                 <div>
                     <label class="block text-violet-400 text-xs font-black tracking-widest uppercase mb-2">Tracking ID</label>
                     <input type="text" name="tracking_code" placeholder="TRK-{{ rand(1000,9999) }}" class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white font-mono focus:border-violet-500 outline-none transition-colors" required>
                 </div>
                 <div>
                     <label class="block text-violet-400 text-xs font-black tracking-widest uppercase mb-2">Destination</label>
                     <input type="text" name="destination" placeholder="Drop Location..." class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white focus:border-violet-500 outline-none transition-colors" required>
                 </div>
                 <div>
                     <label class="block text-violet-400 text-xs font-black tracking-widest uppercase mb-2">Weight (KG)</label>
                     <input type="number" step="0.1" name="weight" placeholder="10.0" class="w-full bg-[#0a0f18] border-2 border-gray-700 rounded-xl px-4 py-3 text-white focus:border-violet-500 outline-none transition-colors" required>
                 </div>
                 <button type="submit" class="w-full mt-4 bg-violet-600 text-white font-black uppercase tracking-widest py-4 rounded-xl shadow-lg hover:bg-white hover:text-violet-600 transition-colors">Authorize Entry</button>
             </form>
        </div>
    </div>
</div>
@endsection
