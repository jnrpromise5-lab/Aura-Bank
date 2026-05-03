<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch current user balance
$stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Bank | Transfer Funds</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .bento-card { background: white; border: 1px solid #e2e8f0; border-radius: 24px; }
        .input-field { background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; width: 100%; transition: all 0.3s; font-weight: 500; }
        .input-field:focus { border-color: #4f46e5; outline: none; background: white; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
    </style>
</head>
<body class="p-6 md:p-12">

    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-10 animate__animated animate__fadeIn">
            <div class="flex items-center gap-4">
                <a href="dashboard.php" class="p-2 hover:bg-gray-100 rounded-full transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Transfer</h1>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold text-gray-400 uppercase">Available Balance</p>
                <p class="text-xl font-bold text-indigo-600">$<?= number_format($user['balance'], 2) ?></p>
            </div>
        </div>

        <!-- Transfer Form -->
        <div class="bento-card p-8 shadow-xl shadow-gray-200/50 animate__animated animate__fadeInUp">
            <form action="transfer_process.php" method="POST" class="space-y-6">
                
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 tracking-widest">Recipient Account</label>
                    <input type="text" name="recipient_account" placeholder="Enter 10-digit account number" required class="input-field text-lg tracking-widest">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 tracking-widest">Amount ($)</label>
                    <input type="number" name="amount" step="0.01" placeholder="0.00" required class="input-field text-2xl text-indigo-600 font-bold">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-2 tracking-widest">Description (Optional)</label>
                    <input type="text" name="description" placeholder="What's this for?" class="input-field">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-gray-900 text-white py-5 rounded-2xl font-bold text-lg hover:bg-black transition shadow-lg shadow-gray-300 flex items-center justify-center gap-2">
                        <span>Send Money</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" /></svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Security Note -->
        <div class="mt-8 flex items-start gap-3 p-4 bg-indigo-50 rounded-2xl text-indigo-700 animate__animated animate__fadeIn animate__delay-1s">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
            <p class="text-xs leading-relaxed">
                <strong>Aura Shield:</strong> All transfers are encrypted. Ensure the recipient's account details are correct before proceeding.
            </p>
        </div>
    </div>

</body>
</html>