<?php
session_start();
require 'db.php';
// Fetch current savings progress
// SELECT SUM(amount) FROM vault WHERE user_id = ?
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aura Bank | The Vault</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body class="p-6 bg-slate-50">
    <div class="max-w-xl mx-auto">
        <h1 class="text-3xl font-bold mb-8">The Vault</h1>
        
        <!-- Savings Progress Card -->
        <div class="bg-white p-8 rounded-[32px] border border-slate-200 shadow-sm animate__animated animate__fadeInUp">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest">New Car Goal</p>
                    <h2 class="text-4xl font-bold text-slate-900">$12,400.00</h2>
                </div>
                <span class="text-indigo-600 font-bold text-sm">62% Complete</span>
            </div>
            
            <!-- Progress Bar -->
            <div class="w-full h-4 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-indigo-600 rounded-full animate__animated animate__slideInLeft" style="width: 62%"></div>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-4">
                <button class="bg-indigo-600 text-white py-4 rounded-2xl font-bold hover:bg-indigo-700 transition">Save More</button>
                <button class="bg-slate-100 text-slate-600 py-4 rounded-2xl font-bold hover:bg-slate-200 transition">Adjust Goal</button>
            </div>
        </div>

        <!-- Security Badge -->
        <div class="mt-8 p-4 bg-indigo-50 rounded-2xl flex items-center gap-4 text-indigo-700 text-xs font-medium">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
            Vaulted funds are isolated from your primary balance and cannot be spent via your card.
        </div>
    </div>
</body>
</html>