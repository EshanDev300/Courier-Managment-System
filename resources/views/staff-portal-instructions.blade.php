@extends('layouts.app')

@section('content')
<div class="bg-brand-bg py-24 min-h-[80vh] flex items-center relative overflow-hidden">
    
    <!-- Cyberpunk grid overlay -->
    <div class="absolute inset-0 z-0 opacity-[0.05] pointer-events-none" style="background-image: linear-gradient(#10B981 1px, transparent 1px), linear-gradient(90deg, #10B981 1px, transparent 1px); background-size: 50px 50px;"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 w-full relative z-10 animate-zoom-in">
        
        <!-- Instruction Terminal Card -->
        <div class="bg-brand-card rounded-3xl shadow-2xl overflow-hidden border border-gray-700">
            <!-- Terminal Header -->
            <div class="bg-gray-900 px-6 py-4 flex items-center border-b border-gray-800">
                <div class="flex space-x-2 mr-4">
                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                    <div class="w-3 h-3 bg-yellow-500 rounded-full"></div>
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                </div>
                <h2 class="text-gray-400 text-sm font-mono uppercase tracking-widest flex items-center">
                    <svg class="w-4 h-4 mr-2 text-brand-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Database Initialization Protocol
                </h2>
            </div>
            
            <!-- Terminal Body -->
            <div class="p-8 md:p-12">
                <h1 class="text-3xl font-black text-white mb-6">Staff Portal Access Disabled.</h1>
                <p class="text-gray-400 mb-8 leading-relaxed">
                    The requirement specifies a <strong class="text-brand-accent">Manual Database Setup</strong>. Consequently, the Staff Panel cannot query user roles without your local MySQL server running natively on your hardware.
                </p>

                <div class="space-y-6">
                    <!-- Step 1 -->
                    <div class="bg-gray-800 bg-opacity-50 p-6 rounded-2xl border border-gray-700 relative group overflow-hidden">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-brand-glow transform scale-y-0 group-hover:scale-y-100 transition-transform origin-bottom duration-300"></div>
                        <h3 class="text-xl font-bold text-white mb-2 flex items-center">
                            <span class="bg-brand-glow text-brand-bg w-6 h-6 rounded-full inline-flex items-center justify-center text-xs mr-3">1</span>
                            Start XAMPP / WAMP
                        </h3>
                        <p class="text-gray-400 text-sm ml-9">Open your local web-server interface and click <strong class="text-white">Start</strong> on the MySQL module. (<code class="text-brand-glow bg-gray-900 px-1 rounded">127.0.0.1:3306</code>)</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="bg-gray-800 bg-opacity-50 p-6 rounded-2xl border border-gray-700 relative group overflow-hidden">
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-brand-accent transform scale-y-0 group-hover:scale-y-100 transition-transform origin-bottom duration-300"></div>
                        <h3 class="text-xl font-bold text-white mb-2 flex items-center">
                            <span class="bg-brand-accent text-brand-bg w-6 h-6 rounded-full inline-flex items-center justify-center text-xs mr-3">2</span>
                            Execute Migrations
                        </h3>
                        <p class="text-gray-400 text-sm ml-9 mb-3">Open your terminal matching this project's directory and run the database creation matrix:</p>
                        <div class="ml-9 bg-gray-900 p-4 rounded-xl border border-gray-800 font-mono text-xs text-brand-accent overflow-x-auto shadow-inner">
                            > php -r "$pdo = new PDO('mysql:host=127.0.0.1', 'root', ''); $pdo->exec('CREATE DATABASE IF NOT EXISTS courier_db');"<br>
                            > php artisan migrate
                        </div>
                    </div>
                </div>

                <div class="mt-10 text-center">
                    <a href="/" class="inline-block border-2 border-gray-600 text-gray-300 px-8 py-3 rounded-xl font-bold hover:bg-white hover:text-black transition-all hover:border-white shadow-lg btn-hover">
                        Return to Tracker
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
