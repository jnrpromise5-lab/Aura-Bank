<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch balance for real-time display
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Bank | Airtime & Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .bento-card { background: white; border: 1px solid #e2e8f0; border-radius: 24px; transition: all 0.3s ease; }
        .network-tile { cursor: pointer; border: 2px solid transparent; transition: all 0.2s; }
        .network-tile:hover { border-color: #4f46e5; background: #f5f3ff; }
        input:checked + .network-tile { border-color: #4f46e5; background: #f5f3ff; ring: 4px; ring-color: rgba(79, 70, 229, 0.1); }
        .input-field { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px; width: 100%; font-weight: 600; }
        .input-field:focus { border-color: #4f46e5; outline: none; background: white; }
    </style>
</head>
<body class="p-6 md:p-12">

    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-10 animate__animated animate__fadeIn">
            <div class="flex items-center gap-4">
                <a href="dashboard.php" class="p-2 hover:bg-gray-100 rounded-full transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Mobile Top-up</h1>
            </div>
            <div class="bg-indigo-50 px-4 py-2 rounded-2xl">
                <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Balance</p>
                <p class="text-lg font-bold text-indigo-700">$<?= number_format($user['balance'], 2) ?></p>
            </div>
        </div>

        <form action="purchase_process.php" method="POST">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Left: Network Selection -->
                <div class="md:col-span-1 space-y-4 animate__animated animate__fadeInLeft">
                    <h3 class="font-bold text-gray-800 ml-2">Select Provider</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <?php 
                        $networks = ['MTN', 'Airtel', 'Glo', '9Mobile'];
                        foreach($networks as $net): ?>
                        <label class="relative">
                            <input type="radio" name="provider" value="<?= $net ?>" class="hidden peer" required>
                            <div class="network-tile bento-card p-4 flex flex-col items-center justify-center peer-checked:border-indigo-600 peer-checked:bg-indigo-50">
                                <div class="w-10 h-10 bg-gray-100 rounded-full mb-2 flex items-center justify-center font-black text-gray-400"><?= substr($net, 0, 1) ?></div>
                                <span class="text-xs font-bold text-gray-700"><?= $net ?></span>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right: Form Details -->
                <div class="md:col-span-2 bento-card p-8 shadow-xl shadow-gray-200/50 animate__animated animate__fadeInRight">
                    <div class="space-y-6">
                        <div class="flex gap-4 p-1 bg-gray-100 rounded-xl mb-6">
                            <button type="button" class="flex-1 py-2 bg-white rounded-lg shadow-sm text-sm font-bold text-gray-900">Airtime</button>
                            <button type="button" class="flex-1 py-2 text-sm font-bold text-gray-400 hover:text-gray-600 transition">Data Bundle</button>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2 tracking-widest">Phone Number</label>
                            <input type="tel" name="phone" placeholder="0800 000 0000" required class="input-field">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2 tracking-widest">Purchase Amount ($)</label>
                            <input type="number" name="amount" placeholder="5.00" required class="input-field text-xl text-indigo-600">
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-lg shadow-indigo-200 flex items-center justify-center gap-2 mt-4">
                            Proceed to Pay
                        </button>
                    </div>
                </div>

            </div>
        </form>

        <p class="text-center text-gray-400 text-xs mt-12">Service provided by Aura Telecom Gateway &copy; 2026</p>
    </div>

</body>
</html>