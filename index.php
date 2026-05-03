<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Bank | The Future of Intelligent Banking</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; scroll-behavior: smooth; }
        .hero-gradient {
            background: radial-gradient(circle at 0% 0%, #4f46e5 0%, #ffffff 50%);
        }
        .nav-blur {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.7);
        }
        .bento-item { @apply bg-white border border-slate-100 p-8 rounded-[32px] transition-all duration-300 hover:shadow-xl hover:shadow-indigo-50; }
    </style>
</head>
<body class="bg-white text-slate-900">

    <!-- Navigation -->
    <nav class="fixed top-6 left-1/2 -translate-x-1/2 w-[90%] max-w-6xl nav-blur z-50 px-8 py-4 rounded-3xl flex justify-between items-center border border-white shadow-sm">
        <div class="text-2xl font-extrabold tracking-tighter text-indigo-600">Aura Bank</div>
        <div class="hidden md:flex gap-8 font-semibold text-sm text-slate-500">
            <a href="#features" class="hover:text-indigo-600 transition">Features</a>
            <a href="#" class="hover:text-indigo-600 transition">Security</a>
            <a href="#" class="hover:text-indigo-600 transition">Company</a>
        </div>
        <div class="flex gap-4">
            <a href="login.php" class="px-6 py-2.5 font-bold text-sm text-slate-700 hover:text-indigo-600 transition">Login</a>
            <a href="register.php" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition">Open Account</a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-40 pb-20 px-6 hero-gradient overflow-hidden">
        <div class="max-w-6xl mx-auto text-center relative z-10">
            <span class="bg-indigo-50 text-indigo-600 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-widest animate__animated animate__fadeInDown">
                Next-Gen Financial Operating System
            </span>
            <h1 class="text-6xl md:text-8xl font-extrabold mt-8 tracking-tighter animate__animated animate__fadeInUp">
                Banking for the <br><span class="text-indigo-600">Modern World.</span>
            </h1>
            <p class="mt-8 text-lg text-slate-500 max-w-2xl mx-auto leading-relaxed animate__animated animate__fadeInUp animate__delay-1s">
                Experience high-yield savings, borderless transfers, and intelligent wealth management in one beautiful interface. Built for builders, by builders.
            </p>
            <div class="mt-12 flex flex-col md:flex-row gap-4 justify-center animate__animated animate__fadeInUp animate__delay-2s">
                <button class="bg-slate-900 text-white px-10 py-5 rounded-2xl font-bold text-lg hover:bg-black transition shadow-2xl">Get Started Now</button>
                <button class="bg-white border border-slate-200 text-slate-700 px-10 py-5 rounded-2xl font-bold text-lg hover:bg-slate-50 transition">View Demo</button>
            </div>
        </div>
    </section>

    <!-- Features Bento Grid -->
    <section id="features" class="py-24 px-6 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 bento-item">
                <div class="w-12 h-12 bg-indigo-600 rounded-2xl mb-6 flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">Instant Settlements</h3>
                <p class="text-slate-500 leading-relaxed">Say goodbye to 3-day waiting periods. Aura settles transactions in milliseconds using our proprietary ledger technology.</p>
            </div>
            
            <div class="bento-item bg-slate-900 text-white border-none">
                <h3 class="text-2xl font-bold mb-4">Aura Shield</h3>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">Bank-grade 256-bit encryption and AI-driven fraud detection come standard with every account.</p>
                <div class="w-full h-24 bg-white/5 rounded-2xl border border-white/10 flex items-center justify-center italic text-white/20">
                    Encrypted Pipeline Active
                </div>
            </div>

            <div class="bento-item">
                <h3 class="text-xl font-bold mb-2">0.00% Fees</h3>
                <p class="text-slate-500 text-sm">No monthly maintenance, no hidden charges. We grow when you grow.</p>
            </div>

            <div class="md:col-span-2 bento-item flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold mb-2">Global Connectivity</h3>
                    <p class="text-slate-500 max-w-sm">Connect with local banks and international providers effortlessly.</p>
                </div>
                <div class="flex -space-x-4">
                    <div class="w-12 h-12 rounded-full bg-slate-200 border-4 border-white"></div>
                    <div class="w-12 h-12 rounded-full bg-indigo-200 border-4 border-white"></div>
                    <div class="w-12 h-12 rounded-full bg-slate-800 border-4 border-white"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-slate-100 py-12 px-6">
        <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-slate-400 text-sm font-medium">&copy; 2026 Aura Bank Institutional. All rights reserved.</p>
            <div class="flex gap-8 text-sm font-bold text-slate-500">
                <a href="#" class="hover:text-indigo-600">Privacy</a>
                <a href="#" class="hover:text-indigo-600">Terms</a>
                <a href="#" class="hover:text-indigo-600">Status</a>
            </div>
        </div>
    </footer>

</body>
</html>