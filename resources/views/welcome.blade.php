<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Ticket Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50">

    <nav class="flex items-center justify-between px-10 py-6 bg-white border-b border-slate-100">
        <div class="flex items-center space-x-2">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center">
                <span class="text-white font-bold text-xl">T</span>
            </div>
            <span class="text-xl font-bold text-slate-800 tracking-tight">Ticketing<span class="text-blue-600">App.</span></span>
        </div>
        <div class="hidden md:flex space-x-8 text-slate-600 font-medium">
            <a href="#" class="hover:text-blue-600 transition">Features</a>
            <a href="#" class="hover:text-blue-600 transition">Solutions</a>
            <a href="#" class="hover:text-blue-600 transition">Help Center</a>
        </div>
        <a href="{{ route('tickets.index') }}" class="px-5 py-2.5 bg-slate-100 text-slate-700 font-semibold rounded-lg hover:bg-slate-200 transition">
            Log In
        </a>
    </nav>

    <main class="relative overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full -z-10">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-blue-100 rounded-full blur-3xl opacity-50"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[30%] h-[30%] bg-indigo-100 rounded-full blur-3xl opacity-50"></div>
        </div>

        <div class="max-w-6xl mx-auto px-10 pt-24 pb-32 text-center">
            <div class="inline-flex items-center space-x-2 bg-blue-50 border border-blue-100 px-4 py-1.5 rounded-full mb-8">
                <span class="flex h-2 w-2 rounded-full bg-blue-600"></span>
                <span class="text-blue-700 text-sm font-semibold uppercase tracking-wider">New Update v2.0 Available</span>
            </div>
            
            <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 mb-6 leading-tight">
                Kelola Setiap Masalah <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">
                    Hanya Dalam Satu Panel.
                </span>
            </h1>
            
            <p class="text-lg text-slate-600 mb-10 max-w-2xl mx-auto leading-relaxed">
                Sistem manajemen tiket yang dirancang untuk mempercepat respon, meningkatkan efisiensi tim, 
                dan memastikan kepuasan klien tetap terjaga.
            </p>

            <div class="flex flex-col md:flex-row items-center justify-center space-y-4 md:space-y-0 md:space-x-4">
                <a href="{{ route('tickets.index') }}" class="group flex items-center space-x-3 bg-slate-900 text-white px-8 py-4 rounded-2xl hover:bg-blue-700 transition-all duration-300 shadow-xl shadow-blue-200 hover:shadow-blue-300 transform hover:-translate-y-1">
                    <span class="font-bold text-lg">Kelola Tiket Sekarang</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>

                <a href="#" class="px-8 py-4 text-slate-600 font-bold hover:text-slate-900 transition">
                    Lihat Dokumentasi &rarr;
                </a>
            </div>

            <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 border-t border-slate-200 pt-12 text-left">
                <div>
                    <p class="text-3xl font-bold text-slate-900">99.9%</p>
                    <p class="text-slate-500 text-sm">Server Uptime</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-900">24/7</p>
                    <p class="text-slate-500 text-sm">Real-time Support</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-900">10ms</p>
                    <p class="text-slate-500 text-sm">Response Time</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-slate-900">AES-256</p>
                    <p class="text-slate-500 text-sm">Secure Data</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white py-10 border-t border-slate-100">
        <div class="text-center text-slate-400 text-sm">
            &copy; 2026 TicketingApp. All rights reserved. Built with Laravel.
        </div>
    </footer>

</body>
</html>