<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
// Fetch tickets for this user
$stmt = $pdo->prepare("SELECT * FROM support_tickets WHERE user_id = ? ORDER BY created_at DESC");
// Note: You'll need to create the 'support_tickets' table in MySQL first.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aura Bank | Support Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        .bento-card { background: white; border: 1px solid #e2e8f0; border-radius: 24px; transition: all 0.3s ease; }
        .support-icon { @apply w-12 h-12 rounded-2xl flex items-center justify-center mb-4 transition-all; }
        .status-badge { @apply px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter; }
    </style>
</head>
<body class="p-6 md:p-12">

    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-12 animate__animated animate__fadeIn">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Support Center</h1>
                <p class="text-gray-500">How can we help you today, <?= explode(' ', $_SESSION['user_name'])[0] ?>?</p>
            </div>
            <a href="dashboard.php" class="bg-gray-100 p-3 rounded-2xl hover:bg-gray-200 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </a>
        </div>

        <!-- Quick Help Bento -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bento-card p-8 hover:shadow-xl hover:shadow-indigo-100 cursor-pointer animate__animated animate__zoomIn">
                <div class="support-icon bg-indigo-50 text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h3 class="font-bold text-gray-900">Transaction Issue</h3>
                <p class="text-sm text-gray-500 mt-2">Report a failed transfer or unrecognized charge.</p>
            </div>

            <div class="bento-card p-8 hover:shadow-xl hover:shadow-blue-100 cursor-pointer animate__animated animate__zoomIn animate__delay-1s">
                <div class="support-icon bg-blue-50 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
                </div>
                <h3 class="font-bold text-gray-900">Card Services</h3>
                <p class="text-sm text-gray-500 mt-2">Request a new card or block a stolen one instantly.</p>
            </div>

            <div class="bento-card p-8 hover:shadow-xl hover:shadow-purple-100 cursor-pointer animate__animated animate__zoomIn animate__delay-2s">
                <div class="support-icon bg-purple-50 text-purple-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                </div>
                <h3 class="font-bold text-gray-900">Live Chat</h3>
                <p class="text-sm text-gray-500 mt-2">Speak with our agents for immediate assistance.</p>
            </div>
        </div>

        <!-- Create Ticket Form -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            <div class="lg:col-span-2 bento-card p-8 animate__animated animate__fadeInUp">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Open a Ticket</h2>
                <form action="submit_ticket.php" method="POST" class="space-y-4">
                    <select name="category" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm font-medium focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option>General Inquiry</option>
                        <option>Payment Issue</option>
                        <option>Account Security</option>
                        <option>Bug Report</option>
                    </select>
                    <textarea name="message" placeholder="Describe your issue in detail..." rows="5" class="w-full bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm focus:ring-2 focus:ring-indigo-500 outline-none"></textarea>
                    <button class="w-full bg-gray-900 text-white py-4 rounded-xl font-bold hover:bg-black transition">Submit Ticket</button>
                </form>
            </div>

            <!-- Recent Tickets -->
            <div class="lg:col-span-3 bento-card p-8 animate__animated animate__fadeInUp animate__delay-1s">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Your Tickets</h2>
                <div class="space-y-4">
                    <!-- Placeholder Ticket (Loop through DB in production) -->
                    <div class="flex items-center justify-between p-4 border border-gray-100 rounded-2xl hover:bg-gray-50 transition cursor-pointer">
                        <div class="flex items-center gap-4">
                            <div class="w-2 h-2 bg-yellow-400 rounded-full"></div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Delayed Bank Transfer</p>
                                <p class="text-[10px] text-gray-400 font-medium italic">Opened 2 hours ago</p>
                            </div>
                        </div>
                        <span class="status-badge bg-yellow-50 text-yellow-600">Pending</span>
                    </div>
                    
                    <div class="flex items-center justify-between p-4 border border-gray-100 rounded-2xl hover:bg-gray-50 transition cursor-pointer">
                        <div class="flex items-center gap-4">
                            <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                            <div>
                                <p class="text-sm font-bold text-gray-800">Address Update Request</p>
                                <p class="text-[10px] text-gray-400 font-medium italic">Yesterday at 4:12 PM</p>
                            </div>
                        </div>
                        <span class="status-badge bg-green-50 text-green-600">Resolved</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>